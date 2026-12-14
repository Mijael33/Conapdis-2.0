<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RunArtisanCommand implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $runId;
    public string $signature;
    public array $options;
    public $userId;
    // Para apps multi-tenant que esperan tenantId en el payload del job
    public $tenantId;

    public function __construct(string $runId, string $signature, array $options = [], $userId = null, $tenantId = null)
    {
        $this->runId = $runId;
        $this->signature = $signature;
        $this->options = $options;
        $this->userId = $userId;
        $this->tenantId = $tenantId;
    }

    public function handle(): void
    {
        $disk = Storage::disk('local');
        $dir = 'command-ui';
        if (!$disk->exists($dir)) {
            $disk->makeDirectory($dir);
        }
        $path = $dir . '/' . $this->runId . '.log';

        $start = now()->toDateTimeString();
        $disk->put($path, "[{$start}] Iniciando comando: {$this->signature} " . json_encode($this->options) . "\n");

        try {
            // Inicializar contexto de tenant si viene en el payload (para libs que esperan tenantId)
            if (!empty($this->tenantId)) {
                // Ejemplos de integración (descomentar según tu paquete de tenancy):
                // 1) stancl/tenancy v3
                // tenant()->initialize($this->tenantId);
                // 2) hyn/multi-tenant (deprecated)
                // app(\Hyn\Tenancy\Environment::class)->tenant($this->tenantId);
                // 3) contexto propio
                // Tenancy::use($this->tenantId);
            }
            Artisan::call($this->signature, $this->options);
            $output = Artisan::output();
            $end = now()->toDateTimeString();
            $disk->append($path, "[{$end}] Finalizado.\n\nSalida:\n" . $output);
        } catch (\Throwable $e) {
            $end = now()->toDateTimeString();
            $disk->append($path, "[{$end}] ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            Log::error('RunArtisanCommand error', ['signature' => $this->signature, 'err' => $e->getMessage()]);
            // No relanzamos para no reintentar infinitamente, ajusta según necesidad
        }
    }
}
