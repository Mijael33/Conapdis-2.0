<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Modulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;

class EmailLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = EmailLog::query()
            ->select('email_logs.*')
            ->leftJoin('fos_user as u', 'email_logs.user_id', '=', 'u.id')
            ->leftJoin('empresas as b', 'u.empresa_id', '=', 'b.id')
            ->with(['user:id,first_name,last_name,email,modulo_id,empresa_id,username', 'modulo:id,name']);

        // Build a base filter for counts (no status filter yet)
        $countBase = EmailLog::query()
            ->select('email_logs.*')
            ->leftJoin('fos_user as u', 'email_logs.user_id', '=', 'u.id')
            ->leftJoin('empresas as b', 'u.empresa_id', '=', 'b.id');

        $applyBaseFilters = function ($builder) use ($request) {
            if ($request->filled('modulo_id')) {
                $builder->where('email_logs.modulo_id', (int) $request->modulo_id);
            }
            if ($request->filled('from')) {
                $builder->whereDate('email_logs.created_at', '>=', $request->date('from'));
            }
            if ($request->filled('to')) {
                $builder->whereDate('email_logs.created_at', '<=', $request->date('to'));
            }

            if ($request->filled('q')) {
                $q = trim((string) $request->input('q'));
                if ($q !== '') {
                    $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
                    $builder->where(function ($w) use ($like) {
                        $w->where('email_logs.id', 'like', $like)
                            ->orWhere('email_logs.subject', 'like', $like)
                            ->orWhere('email_logs.status', 'like', $like)
                            ->orWhere('email_logs.transport', 'like', $like)
                            ->orWhere('email_logs.message_id', 'like', $like)
                            // to/cc/bcc se guardan como JSON, buscamos por substring
                            ->orWhere('email_logs.to', 'like', $like)
                            ->orWhere('email_logs.cc', 'like', $like)
                            ->orWhere('email_logs.bcc', 'like', $like)
                            // datos del usuario
                            ->orWhere('u.email', 'like', $like)
                            ->orWhere('u.username', 'like', $like)
                            ->orWhere('u.first_name', 'like', $like)
                            ->orWhere('u.last_name', 'like', $like)
                            // datos de empresa
                            ->orWhere('b.rif', 'like', $like)
                            ->orWhere('b.nombre', 'like', $like);
                    });
                }
            }

            return $builder;
        };

        $applyBaseFilters($query);
        $applyBaseFilters($countBase);

        // Apply status filter (for list only)
        if ($request->filled('status')) {
            $query->where('email_logs.status', $request->string('status'));
        }

        $logs = $query->latest('id')->paginate(25)->appends($request->query());
        $counts = [
            'sending' => (clone $countBase)->where('email_logs.status', 'sending')->count(),
            'sent'    => (clone $countBase)->where('email_logs.status', 'sent')->count(),
            'failed'  => (clone $countBase)->where('email_logs.status', 'failed')->count(),
        ];
        $modulos = Modulo::orderBy('name')->get(['id','name']);

        return view('admin.email-logs.index', compact('logs', 'modulos', 'counts'));
    }

    public function show(EmailLog $emailLog)
    {
        $emailLog->load(['user', 'modulo']);
        return view('admin.email-logs.show', compact('emailLog'));
    }

    public function html(EmailLog $emailLog)
    {
        if (!$emailLog->html_path) {
            abort(404);
        }
        $path = storage_path('app/' . $emailLog->html_path);
        if (!is_file($path)) {
            abort(404);
        }
        return Response::file($path, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function resend(Request $request, EmailLog $emailLog)
    {
        // Permitir reenvío preferentemente cuando haya fallado
        // (si se desea, se puede permitir también para enviados)
        // Aquí no restringimos, pero mostramos la acción en la vista sólo cuando failed

        $request->validate([
            'to' => ['nullable', 'string'],
            'subject' => ['nullable', 'string', 'max:500'],
            'reset_password' => ['nullable', 'boolean'],
        ]);

        // Destinatarios: si el usuario no envía override, usamos los originales
        $recipients = [];
        if ($request->filled('to')) {
            $parts = preg_split('/[\s,;]+/', (string) $request->input('to'), -1, PREG_SPLIT_NO_EMPTY);
            $recipients = array_values(array_unique(array_filter($parts)));
        } else {
            $orig = is_array($emailLog->to) ? $emailLog->to : json_decode((string) $emailLog->to, true);
            $recipients = is_array($orig) ? $orig : [];
        }

        if (empty($recipients)) {
            return back()->with('error', 'No hay destinatarios válidos para reenviar.');
        }

        $subject = $request->filled('subject') ? (string) $request->input('subject') : ((string) ($emailLog->subject ?? ''));
        if ($subject === '') { $subject = 'Sin asunto'; }

        if ($request->boolean('reset_password')) {
            // Buscar la empresa usando el email ORIGINAL del log (no el override)
            $origTo = is_array($emailLog->to) ? $emailLog->to : json_decode((string) $emailLog->to, true);
            $originalEmail = is_array($origTo) && !empty($origTo) ? $origTo[0] : null;

            if (!$originalEmail) {
                return back()->with('error', 'El registro de correo no tiene destinatario original para buscar la empresa.');
            }

            $busine = null;
            $user = DB::table('fos_user')
                ->whereRaw('LOWER(email) = ?', [strtolower($originalEmail)])
                ->whereNotNull('empresa_id')
                ->first();

            if (!$user) {
                $busine = \App\Models\Busine::where('correo_electronico', $originalEmail)
                    ->orWhere('correo_electronico_responsable_aplicacion', $originalEmail)
                    ->orWhere('correo_electronico_representante_legal', $originalEmail)
                    ->first();

                if ($busine) {
                    $user = DB::table('fos_user')->where('empresa_id', $busine->id)->first();
                }
            }

            if (!$user) {
                return back()->with('error', 'No se encontró un usuario de empresa asociado al correo original ' . $originalEmail . '. Verifique que la empresa esté registrada.');
            }

            $busine = $busine ?? \App\Models\Busine::find($user->empresa_id);
            if (!$busine) {
                return back()->with('error', 'No se encontró la empresa asociada al usuario.');
            }

            $newPassword = (string) random_int(100000, 999999);
            DB::table('fos_user')
                ->where('id', $user->id)
                ->update(['password' => Hash::make($newPassword)]);

            $resendUsername = $user->username ?? ($busine->username ?? null);
            $recipientName = $busine->nombre ?? $originalEmail;
            $loginUrl = rtrim(config('app.vue_frontend_url', 'http://localhost:8080'), '/') . '/login';

            // Enviar a TODOS los destinatarios (override + originales)
            try {
                Mail::send('emails.users.credentials', [
                    'name' => $recipientName,
                    'username' => $resendUsername,
                    'email' => $originalEmail,
                    'password' => $newPassword,
                    'loginUrl' => $loginUrl,
                ], function ($message) use ($recipients, $recipientName, $subject) {
                    $message->to($recipients)->subject($subject ?: 'Reenvío de credenciales');
                });
            } catch (\Throwable $e) {
                return back()->with('error', 'Error al reenviar con reset: ' . $e->getMessage());
            }

            return redirect()
                ->route('admin.email-logs.show', $emailLog)
                ->with('status', 'Reenvío con reset de clave enviado a: ' . implode(', ', $recipients) . '. Verifica el nuevo registro en el Historial.')
                ->with('resend_username', $resendUsername)
                ->with('resend_password', $newPassword);
        }

        $html = null;
        if ($emailLog->html_path) {
            $file = storage_path('app/' . $emailLog->html_path);
            if (is_file($file)) {
                $html = @file_get_contents($file) ?: null;
            }
        }

        try {
            if ($html) {
                Mail::html($html, function ($message) use ($recipients, $subject, $emailLog) {
                    $message->to($recipients)->subject($subject);
                    // Header para rastrear reenvíos (Symfony Mailer o SwiftMailer)
                    try {
                        if (method_exists($message, 'getSymfonyMessage')) {
                            $symfony = $message->getSymfonyMessage();
                            $symfony->getHeaders()->addTextHeader('X-Email-Resend-Of', (string) $emailLog->message_uuid);
                        } elseif (method_exists($message, 'getSwiftMessage')) {
                            $swift = $message->getSwiftMessage();
                            $swift->getHeaders()->addTextHeader('X-Email-Resend-Of', (string) $emailLog->message_uuid);
                        }
                    } catch (\Throwable $e) {}
                });
            } else {
                // Fallback texto plano si no hay snapshot HTML
                $body = "Reenvío de correo sin snapshot HTML disponible.\n\nAsunto original: " . ($emailLog->subject ?? 'N/A');
                Mail::raw($body, function ($message) use ($recipients, $subject, $emailLog) {
                    $message->to($recipients)->subject($subject ?: ('Reenvío: ' . ($emailLog->subject ?? '')));
                    try {
                        if (method_exists($message, 'getSymfonyMessage')) {
                            $symfony = $message->getSymfonyMessage();
                            $symfony->getHeaders()->addTextHeader('X-Email-Resend-Of', (string) $emailLog->message_uuid);
                        } elseif (method_exists($message, 'getSwiftMessage')) {
                            $swift = $message->getSwiftMessage();
                            $swift->getHeaders()->addTextHeader('X-Email-Resend-Of', (string) $emailLog->message_uuid);
                        }
                    } catch (\Throwable $e) {}
                });
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al reenviar: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.email-logs.show', $emailLog)
            ->with('status', 'Reenvío iniciado. Verifica el nuevo registro en el Historial.');
    }
}
