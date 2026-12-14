<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Period;
use App\Models\Jornada;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckPeriods extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'periods:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica periodos activos y expira los que tengan fecha_fin <= hoy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando verificación de periodos: '.now());

        $today = Carbon::today();

        // Obtener todos los periodos y jornadas activos
        $activePeriods = Period::where('status', 1)->get();
        $activeJornadas = Jornada::where('status', 1)->get();

        if ($activePeriods->isEmpty() && $activeJornadas->isEmpty()) {
            $this->info('No hay periodos ni jornadas activos.');
            return 0;
        }

        DB::beginTransaction();
        try {
            $updatedPeriods = 0;
            $updatedJornadas = 0;

            // Procesar periodos
            foreach ($activePeriods as $period) {
                // Si no tiene fecha_fin, saltarlo (o decidir otra política)
                if (empty($period->fecha_fin)) {
                    continue;
                }

                $fechaFin = Carbon::parse($period->fecha_fin)->endOfDay();

                // Si la fecha fin es estrictamente menor a hoy, expirar
                if ($fechaFin->lessThan($today)) {
                    $period->status = 2; // inactivo
                    $period->updated_by = $period->updated_by ?? null;
                    $period->save();
                    $this->info("Periodo id={$period->id} expirado (fecha_fin={$period->fecha_fin}).");
                    $updatedPeriods++;
                }
            }

            // Procesar jornadas
            foreach ($activeJornadas as $jornada) {
                // Campo en el modelo Jornada es 'fecha_fin' según App\Models\Jornada
                if (empty($jornada->fecha_fin)) {
                    continue;
                }

                $fechaFinJ = Carbon::parse($jornada->fecha_fin)->endOfDay();
                if ($fechaFinJ->lessThan($today)) {
                    $jornada->status = 2; // inactivo
                    $jornada->updated_by = $jornada->updated_by ?? null;
                    $jornada->save();
                    $this->info("Jornada id={$jornada->id} expirada (fecha_fin={$jornada->fecha_fin}).");
                    $updatedJornadas++;
                }
            }

            DB::commit();

            $this->info("Verificación completada. Periodos expirados: {$updatedPeriods}. Jornadas expiradas: {$updatedJornadas}.");
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error al verificar periodos/jornadas: '.$e->getMessage());
            return 1;
        }
    }
}

