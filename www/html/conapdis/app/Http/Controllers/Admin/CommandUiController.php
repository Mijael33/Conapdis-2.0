<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Jobs\RunArtisanCommand;

class CommandUiController extends Controller
{
    public function index()
    {
        // Opcional: proteger por permiso
        // abort_if(Gate::denies('user_access'), 403);

        $commands = config('command_ui.commands', []);
        return view('admin.commands.index', compact('commands'));
    }

    public function run(Request $request, string $key)
    {
        // abort_if(Gate::denies('user_access'), 403);
        $cmd = collect(config('command_ui.commands', []))->firstWhere('key', $key);
        if (!$cmd) {
            return back()->with('error', 'Comando no permitido.');
        }

        $signature = $cmd['signature'];
        // Permitir override de opciones vía formulario
        $options = array_merge($cmd['default_options'] ?? [], $request->input('options', []));
        // Opcional: parseo de texto libre key=value por línea
        $optionsText = trim((string) $request->input('options_text', ''));
        if ($optionsText !== '') {
            $parsed = $this->parseOptionsText($optionsText);
            $options = array_merge($options, $parsed);
        }

        $runId = (string) Str::uuid();
        // Capturar tenantId si existe en la sesión/contexto. Si NO existe, ejecutamos en 'sync' para evitar middleware de tenancy del queue.
        $tenantId = session('tenant_id') ?? (request()->header('X-Tenant-Id') ?: null);
        if ($tenantId) {
            RunArtisanCommand::dispatch($runId, $signature, $options, auth()->id(), $tenantId);
        } else {
            // Ejecutar sin colas para evitar errores de tenancy
            RunArtisanCommand::dispatchSync($runId, $signature, $options, auth()->id(), null);
        }

        // Guardar último run en sesión para facilitar acceso al log
        session(['last_run_id' => $runId, 'last_run_key' => $key, 'last_run_signature' => $signature]);

        return back()->with('status', "Ejecutando {$signature}. ID de ejecución: {$runId}");
    }

    public function runAll()
    {
        // abort_if(Gate::denies('user_access'), 403);
        $commands = config('command_ui.commands', []);
        $ids = [];
        foreach ($commands as $cmd) {
            $runId = (string) Str::uuid();
            $ids[] = $runId;
            $tenantId = session('tenant_id') ?? (request()->header('X-Tenant-Id') ?: null);
            if ($tenantId) {
                RunArtisanCommand::dispatch($runId, $cmd['signature'], $cmd['default_options'] ?? [], auth()->id(), $tenantId);
            } else {
                RunArtisanCommand::dispatchSync($runId, $cmd['signature'], $cmd['default_options'] ?? [], auth()->id(), null);
            }
        }
        return back()->with('status', 'Se dispararon todos los comandos. IDs: ' . implode(', ', $ids));
    }

    public function log(string $runId)
    {
        $path = 'command-ui/' . $runId . '.log';
        if (!Storage::disk('local')->exists($path)) {
            return response('Log no encontrado.', 404);
        }
        $content = Storage::disk('local')->get($path);
        return response()->view('admin.commands.log', ['runId' => $runId, 'content' => $content]);
    }

    public function logs(Request $request)
    {
        $key = $request->query('key');
        $limit = (int) $request->query('limit', 50);
        $items = $this->collectLogs($key, $limit);
        $commands = config('command_ui.commands', []);
        return view('admin.commands.logs', compact('items', 'commands', 'key', 'limit'));
    }

    private function collectLogs(?string $keyFilter = null, int $limit = 50): array
    {
        $disk = Storage::disk('local');
        $dir = 'command-ui';
        if (!$disk->exists($dir)) { return []; }
        $files = collect($disk->files($dir))
            ->filter(fn($f) => str_ends_with($f, '.log'))
            ->map(function ($path) use ($disk) {
                $runId = basename($path, '.log');
                $mtime = $disk->lastModified($path);
                $firstLine = '';
                $content = $disk->get($path);
                if ($content !== '') { $firstLine = strtok($content, "\n"); }
                // Extraer firma
                $signature = null;
                if (preg_match('/Iniciando comando:\\s([^\\s]+)\\s/', (string)$firstLine, $m)) {
                    $signature = $m[1];
                }
                return [
                    'runId' => $runId,
                    'path' => $path,
                    'mtime' => $mtime,
                    'firstLine' => $firstLine,
                    'signature' => $signature,
                ];
            })
            ->sortByDesc('mtime')
            ->values();

        // Mapear firma a key/label
        $bySig = [];
        $cfg = config('command_ui.commands', []);
        foreach ($cfg as $c) { $bySig[$c['signature']] = ['key' => $c['key'], 'label' => $c['label'] ?? $c['key']]; }

        $items = [];
        foreach ($files as $f) {
            $key = $bySig[$f['signature']]['key'] ?? null;
            $label = $bySig[$f['signature']]['label'] ?? ($f['signature'] ?? 'desconocido');
            if ($keyFilter && $key !== $keyFilter) { continue; }
            $items[] = [
                'runId' => $f['runId'],
                'signature' => $f['signature'],
                'key' => $key,
                'label' => $label,
                'time' => date('Y-m-d H:i:s', $f['mtime']),
            ];
            if (count($items) >= $limit) { break; }
        }
        return $items;
    }

    private function parseOptionsText(string $text): array
    {
        $out = [];
        $lines = preg_split('/\r?\n/', $text);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) { continue; }
            // aceptar formatos: key=value o --key=value
            if (strpos($line, '=') !== false) {
                [$k, $v] = explode('=', $line, 2);
                $k = ltrim(trim($k), '-');
                $v = trim($v);
                if ($k !== '') { $out['--'.$k] = $v; }
            } else {
                // flags sin valor: --flag ó flag
                $k = ltrim($line, '-');
                if ($k !== '') { $out['--'.$k] = true; }
            }
        }
        return $out;
    }
}
