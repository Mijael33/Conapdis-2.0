<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PcdUserProvisioner
{
    /**
     * Create a fos_user for the given personas_discapacidades.id if missing.
     * - Username: cedula
     * - Email: correo_electronico (if present)
     * - Role: ROLE_PCD (serialized) if roles column exists
     * - Link by persona_discapacidad_id/personas_discapacidad_id if column exists
     * Returns an array: ['created' => bool, 'user' => User, 'plain_password' => string|null]
     */
    public function provisionForPersonaId(int $personaId, bool $sendEmail = true): array
    {
        // Fetch persona basic info
        $persona = DB::table('personas_discapacidades')
            ->select('id', 'cedula', 'nombres', 'apellidos', 'correo_electronico', 'tipos_cedula_id')
            ->where('id', $personaId)
            ->first();

        if (!$persona) {
            throw new \InvalidArgumentException('Persona no encontrada: ' . $personaId);
        }

        // Username preferido: email; si no existe, usar cédula
        $email = isset($persona->correo_electronico) ? strtolower(trim((string) $persona->correo_electronico)) : '';

        // Idempotente: buscar por email/username(email) y si no, por cédula/username(cédula)
        $existing = null;
        if (!empty($email)) {
            $existing = User::where('email', $email)
                ->orWhere('email_canonical', $email)
                ->orWhere('username', $email)
                ->orWhere('username_canonical', $email)
                ->first();
        }
        if (!$existing) {
            $existing = User::where('cedula', $persona->cedula)
                ->orWhere('username', (string) $persona->cedula)
                ->first();
        }

        if ($existing) {
            // Asegurar vínculos (persona, tipo documento, rol_id si falta)
            $pcdRoleId = $this->getPcdRoleId();
            $this->ensureLinkage($existing, (int) $persona->id, $persona->tipos_cedula_id ?? null, $pcdRoleId);
            return ['created' => false, 'user' => $existing, 'plain_password' => null];
        }

        $plainPassword = Str::random(10);
        $user = new User();
        // Username/email
        $preferredUsername = !empty($email) ? $email : (string) $persona->cedula;
        $user->username = $preferredUsername;
        $user->username_canonical = strtolower($preferredUsername);
        $user->first_name = $persona->nombres ?? '';
        $user->last_name = $persona->apellidos ?? '';
        $user->email = !empty($email) ? $email : null;
        $user->email_canonical = !empty($email) ? $email : null;
        $user->enabled = 1;
        $user->cedula = (string) $persona->cedula;
        if (Schema::hasColumn('fos_user', 'persona_discapacidad_id')) {
            $user->persona_discapacidad_id = $persona->id;
        } elseif (Schema::hasColumn('fos_user', 'personas_discapacidad_id')) {
            $user->personas_discapacidad_id = $persona->id;
        }
        if (Schema::hasColumn('fos_user', 'type_document') && isset($persona->tipos_cedula_id)) {
            $user->type_document = $persona->tipos_cedula_id;
        }
        $user->password = $plainPassword; // will be hashed by mutator
        // Rol: buscar id del rol PCD y asignar role_id si la columna existe
        $pcdRoleId = $this->getPcdRoleId();
        if ($pcdRoleId) {
            if (Schema::hasColumn('fos_user', 'role_id')) {
                $user->role_id = $pcdRoleId;
            } elseif (Schema::hasColumn('fos_user', 'role')) {
                // Por compatibilidad si la columna se llama 'role'
                $user->role = $pcdRoleId;
            } elseif (Schema::hasColumn('fos_user', 'roles')) {
                // Último recurso: almacenar serializado el ID (no recomendado si existe role_id)
                $user->roles = serialize([$pcdRoleId]);
            }
        } else {
            Log::warning('No se encontró rol PCD en la tabla roles (name/slug/title = pcd).');
        }
        $user->save();

        if ($sendEmail && !empty($persona->correo_electronico)) {
            $frontendUrl = rtrim(config('app.frontend_url', url('/')), '/');
            try {
                $usernameForEmail = !empty($email) ? $email : (string) $persona->cedula;
                Mail::send('emails.credenciales_pcd', [
                    'nombres' => $persona->nombres,
                    'apellidos' => $persona->apellidos,
                    'username' => $usernameForEmail,
                    'password' => $plainPassword,
                    'frontendUrl' => $frontendUrl,
                ], function ($message) use ($persona) {
                    $message->to($persona->correo_electronico)
                        ->subject('Credenciales de acceso - CONAPDIS');
                });
            } catch (\Exception $e) {
                Log::warning('Fallo al enviar correo de credenciales: ' . $e->getMessage());
            }
        }

        return ['created' => true, 'user' => $user, 'plain_password' => $plainPassword];
    }

    private function ensureLinkage(User $user, int $personaId, $tipoCedulaId = null, $pcdRoleId = null): void
    {
        $dirty = false;
        if (Schema::hasColumn('fos_user', 'persona_discapacidad_id') && empty($user->persona_discapacidad_id)) {
            $user->persona_discapacidad_id = $personaId; $dirty = true;
        } elseif (Schema::hasColumn('fos_user', 'personas_discapacidad_id') && empty($user->personas_discapacidad_id)) {
            $user->personas_discapacidad_id = $personaId; $dirty = true;
        }
        if (Schema::hasColumn('fos_user', 'type_document') && isset($tipoCedulaId) && empty($user->type_document)) {
            $user->type_document = $tipoCedulaId; $dirty = true;
        }
        if ($pcdRoleId) {
            if (Schema::hasColumn('fos_user', 'role_id') && empty($user->role_id)) {
                $user->role_id = $pcdRoleId; $dirty = true;
            } elseif (Schema::hasColumn('fos_user', 'role') && empty($user->role)) {
                $user->role = $pcdRoleId; $dirty = true;
            }
        }
        if ($dirty) {
            $user->save();
        }
    }

    private function getPcdRoleId(): ?int
    {
        // Intentar por slug, luego name, luego title
        $roleId = Role::where('slug', 'pcd')->value('id');
        if (!$roleId) { $roleId = Role::where('name', 'pcd')->value('id'); }
        if (!$roleId) { $roleId = Role::where('title', 'pcd')->value('id'); }
        return $roleId ? (int) $roleId : null;
    }
}
