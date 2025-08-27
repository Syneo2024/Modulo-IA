<?php

namespace Aip\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Aip\Models\Company;
use Aip\Models\Branch;
use Aip\Models\Collaborator;
use Aip\Models\Module;
use Aip\Models\Indicator;
use Aip\Models\IndicatorSetting;
use Aip\Models\MeasurementRange;
use Aip\Models\Incident;

class AipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate tables to start fresh
        $tables = [
            'companies', 'branches', 'collaborators', 'modules', 'indicators',
            'indicator_settings', 'measurement_ranges', 'incidents'
        ];
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        // 1. Create Organizational Structure
        $company = Company::create(['name' => 'Empresa Ejemplo']);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Sucursal Centro']);

        // 2. Create Collaborators
        $juanPerez = Collaborator::create(['branch_id' => $branch->id, 'full_name' => 'Juan Pérez', 'cuil' => '20-11111111-1']);
        $lauraGomez = Collaborator::create(['branch_id' => $branch->id, 'full_name' => 'Laura Gómez', 'cuil' => '27-22222222-2']);
        $carlosRios = Collaborator::create(['branch_id' => $branch->id, 'full_name' => 'Carlos Ríos', 'cuil' => '20-33333333-3']);
        $martaSolis = Collaborator::create(['branch_id' => $branch->id, 'full_name' => 'Marta Solís', 'cuil' => '27-44444444-4']);
        $pedroLuna = Collaborator::create(['branch_id' => $branch->id, 'full_name' => 'Pedro Luna', 'cuil' => '20-55555555-5']);

        // 3. Create Modules
        $modComercial = Module::create(['name' => 'PROCESOS COMERCIALES']);
        $modServicio = Module::create(['name' => 'SERVICIO AL CLIENTE']);
        $modEfectivo = Module::create(['name' => 'MANEJO DE EFECTIVO']);
        $modOperativo = Module::create(['name' => 'PROCESOS OPERATIVOS']);

        // 4. Create Indicators
        // Comercial
        $indMesaSucia = Indicator::create(['module_id' => $modComercial->id, 'indicator_code' => 'COM-MESA-SUCIA', 'name' => 'Orden y Limpieza de las Mesas y Sillas']);
        $indUsoCelular = Indicator::create(['module_id' => $modComercial->id, 'indicator_code' => 'COM-CELULAR', 'name' => 'Uso Indebido del Celular']);
        $indUniforme = Indicator::create(['module_id' => $modComercial->id, 'indicator_code' => 'COM-UNIFORME', 'name' => 'Uniforme Incompleto']);
        // Servicio
        $indSinCajero = Indicator::create(['module_id' => $modServicio->id, 'indicator_code' => 'SVC-SIN-CAJERO', 'name' => 'Sin Presencia del Cajero en el POS']);
        $indEsperaCaja = Indicator::create(['module_id' => $modServicio->id, 'indicator_code' => 'SVC-ESPERA-CAJA', 'name' => 'Exceso de Tiempo en Espera para ser Atendido']);
        $indHigienizado = Indicator::create(['module_id' => $modServicio->id, 'indicator_code' => 'SVC-HIGIENE', 'name' => 'Higienizado de Manos']);
        // Efectivo
        $indNoAutorizado = Indicator::create(['module_id' => $modEfectivo->id, 'indicator_code' => 'EFE-NO-AUTORIZADO', 'name' => 'Presencia de Colaborador no Autorizado en la Caja']);
        $indSinComanda = Indicator::create(['module_id' => $modEfectivo->id, 'indicator_code' => 'EFE-SIN-COMANDA', 'name' => 'Cobranza sin Emitir Comanda']);
        $indBuzon = Indicator::create(['module_id' => $modEfectivo->id, 'indicator_code' => 'EFE-BUZON', 'name' => 'Tiempo Excedido en Depósito en Buzón']);

        // 5. Create Settings & Ranges
        // Mesa Sucia
        $settingMesa = IndicatorSetting::create(['branch_id' => $branch->id, 'indicator_id' => $indMesaSucia->id, 'score_points' => 30]);
        MeasurementRange::create(['indicator_setting_id' => $settingMesa->id, 'threshold_value' => 0.10, 'penalty_percentage' => 0]);
        MeasurementRange::create(['indicator_setting_id' => $settingMesa->id, 'threshold_value' => 0.25, 'penalty_percentage' => 50]);
        MeasurementRange::create(['indicator_setting_id' => $settingMesa->id, 'threshold_value' => 1, 'penalty_percentage' => 100]); // Max threshold
        // Uso Celular
        $settingCelular = IndicatorSetting::create(['branch_id' => $branch->id, 'indicator_id' => $indUsoCelular->id, 'score_points' => 20]);
        MeasurementRange::create(['indicator_setting_id' => $settingCelular->id, 'threshold_value' => 0, 'penalty_percentage' => 0]);
        MeasurementRange::create(['indicator_setting_id' => $settingCelular->id, 'threshold_value' => 2, 'penalty_percentage' => 50]);
        MeasurementRange::create(['indicator_setting_id' => $settingCelular->id, 'threshold_value' => 99, 'penalty_percentage' => 100]);
        // Uniforme
        $settingUniforme = IndicatorSetting::create(['branch_id' => $branch->id, 'indicator_id' => $indUniforme->id, 'score_points' => 15]);
        MeasurementRange::create(['indicator_setting_id' => $settingUniforme->id, 'threshold_value' => 0, 'penalty_percentage' => 0]);
        MeasurementRange::create(['indicator_setting_id' => $settingUniforme->id, 'threshold_value' => 99, 'penalty_percentage' => 100]);
        // Sin Cajero
        $settingSinCajero = IndicatorSetting::create(['branch_id' => $branch->id, 'indicator_id' => $indSinCajero->id, 'score_points' => 40]);
        MeasurementRange::create(['indicator_setting_id' => $settingSinCajero->id, 'threshold_value' => 0, 'penalty_percentage' => 0]);
        MeasurementRange::create(['indicator_setting_id' => $settingSinCajero->id, 'threshold_value' => 0.05, 'penalty_percentage' => 50]);
        MeasurementRange::create(['indicator_setting_id' => $settingSinCajero->id, 'threshold_value' => 1, 'penalty_percentage' => 100]);

        // 6. Create Sample Incidents based on documentation
        // Juan Perez usando celular 1 vez
        Incident::create([
            'branch_id' => $branch->id,
            'indicator_code' => $indUsoCelular->indicator_code,
            'collaborator_id' => $juanPerez->id,
            'event_timestamp' => now(),
            'media_url' => 'https://example.com/evidence/celular.jpg'
        ]);
        // Laura Gomez sin gorro 1 vez
        Incident::create([
            'branch_id' => $branch->id,
            'indicator_code' => $indUniforme->indicator_code,
            'collaborator_id' => $lauraGomez->id,
            'event_timestamp' => now(),
            'media_url' => 'https://example.com/evidence/uniforme.jpg'
        ]);
        // Carlos Rios ausente en caja 4 veces
        for ($i = 0; $i < 4; $i++) {
            Incident::create([
                'branch_id' => $branch->id,
                'indicator_code' => $indSinCajero->indicator_code,
                'collaborator_id' => $carlosRios->id,
                'event_timestamp' => now()->subMinutes($i * 10),
            ]);
        }
        // Pedro Luna (no autorizado) en caja 1 vez
        Incident::create([
            'branch_id' => $branch->id,
            'indicator_code' => $indNoAutorizado->indicator_code,
            'collaborator_id' => $pedroLuna->id,
            'event_timestamp' => now(),
        ]);
        // 12 notificaciones de mesas sucias (evento de equipo, sin colaborador)
        for ($i = 0; $i < 12; $i++) {
            Incident::create([
                'branch_id' => $branch->id,
                'indicator_code' => $indMesaSucia->indicator_code,
                'collaborator_id' => null,
                'event_timestamp' => now()->subHours($i),
            ]);
        }


        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
