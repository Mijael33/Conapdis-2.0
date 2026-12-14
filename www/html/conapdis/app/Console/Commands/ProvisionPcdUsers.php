<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Services\PcdUserProvisioner;

class ProvisionPcdUsers extends Command
{
    protected $signature = 'pcd:provision-users'
        . ' {--send-emails=1}'
        . ' {--only-missing=1}'
        . ' {--sleep-ms=0}'
        . ' {--limit=0}'
        . ' {--auto-batch=0}'
        . ' {--batch-size=50}'
        . ' {--batch-sleep-ms=0}'
        . ' {--max-emails=0}'
        . ' {--resume-key=}'
    ;
    protected $description = 'Crea usuarios para PCD certificados y opcionalmente envía credenciales';

    public function handle(PcdUserProvisioner $provisioner)
    {
        $sendEmails = (bool) (int) $this->option('send-emails');
        $onlyMissing = (bool) (int) $this->option('only-missing');
        $sleepMs = max(0, (int) $this->option('sleep-ms'));
        $limit = max(0, (int) $this->option('limit'));
        $autoBatch = (bool) (int) $this->option('auto-batch');
        $batchSize = max(1, (int) $this->option('batch-size'));
        $batchSleepMs = max(0, (int) $this->option('batch-sleep-ms'));
        $maxEmails = max(0, (int) $this->option('max-emails'));
        $resumeKey = trim((string) $this->option('resume-key'));

        $startAfterId = 0;
        if ($resumeKey !== '') {
            $startAfterId = (int) (Cache::get($resumeKey, 0));
            if ($startAfterId > 0) {
                $this->info("Reanudando desde persona_id > {$startAfterId} (clave: {$resumeKey})");
            }
        }

        // Base query de personas con certificado
        $base = DB::table('personas_certificadas as pc')
            ->join('personas_discapacidades as pd', 'pc.personas_discapacidad_id', '=', 'pd.id')
            ->select('pd.id as persona_id', 'pd.cedula')
            ->orderBy('pd.id');

        $processed = 0; $created = 0; $skipped = 0; $emailsSent = 0;
        $cursor = $startAfterId;
        $globalStop = false;

        $runLoop = function() use (&$cursor, $batchSize, $base, $provisioner, $sendEmails, $sleepMs, $limit, &$processed, &$created, &$skipped, &$emailsSent, $onlyMissing, $maxEmails, &$globalStop) {
            $query = clone $base;
            if ($cursor > 0) { $query->where('pd.id', '>', $cursor); }
            if ($limit > 0) { $query->limit(min($batchSize, max(1, $limit - $processed))); }
            else { $query->limit($batchSize); }
            $personas = $query->distinct()->get();
            if ($personas->isEmpty()) { return false; }

            foreach ($personas as $row) {
                if ($limit > 0 && $processed >= $limit) { $globalStop = true; break; }
                try {
                    $result = $provisioner->provisionForPersonaId((int) $row->persona_id, $sendEmails);
                    $processed++;
                    if ($result['created']) { $created++; }
                    else { $skipped++; }
                    $this->line(sprintf('- %s: %s', $row->cedula, $result['created'] ? 'CREADO' : 'EXISTE'));
                    if ($sendEmails && $result['created']) {
                        $emailsSent++;
                        if ($sleepMs > 0) { usleep($sleepMs * 1000); }
                        if ($maxEmails > 0 && $emailsSent >= $maxEmails) { $globalStop = true; }
                    }
                } catch (\Throwable $e) {
                    $this->error(sprintf('Error con persona %s: %s', $row->cedula, $e->getMessage()));
                }
                $cursor = (int) $row->persona_id;
                if ($globalStop) { break; }
            }

            return true;
        };

        // Ejecutar una o múltiples tandas
        $more = $runLoop();
        while ($more && !$globalStop && $autoBatch) {
            if ($batchSleepMs > 0) { usleep($batchSleepMs * 1000); }
            $more = $runLoop();
        }

        // Guardar cursor si aplica
        if ($resumeKey !== '') {
            Cache::put($resumeKey, $cursor, now()->addDays(7));
            $this->info("Cursor guardado ({$resumeKey}) = {$cursor}");
        }

        $this->info("Procesados: {$processed} | Creados: {$created} | Existentes: {$skipped} | Emails enviados: {$emailsSent}");
        return Command::SUCCESS;
    }
}
