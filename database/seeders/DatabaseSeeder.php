<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Models\Shift;
use App\Models\Tramo;
use App\Models\User;
use App\Services\ShiftCalculationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private ShiftCalculationService $calculator;

    public function __construct()
    {
        $this->calculator = new ShiftCalculationService();
    }

    public function run(): void
    {
        // Users
        User::create([
            'name'         => 'Administrador',
            'username'     => 'admin',
            'password'     => Hash::make('admin123'),
            'role'         => 'admin',
            'email'        => 'admin@turnosf112.app',
            'is_protected' => true,
        ]);
        User::create(['name'=>'Operador 1','username'=>'oper1','password'=>Hash::make('oper1234'),'role'=>'operator','email'=>'oper1@turnosf112.app']);
        User::create(['name'=>'Roberto Médico','username'=>'roberto','password'=>Hash::make('roberto123'),'role'=>'doctor','email'=>'roberto@turnosf112.app']);
        User::create(['name'=>'Diana Enfermera','username'=>'diana','password'=>Hash::make('diana123'),'role'=>'due','email'=>'diana@turnosf112.app']);
        User::create(['name'=>'Carlos TES','username'=>'carlos','password'=>Hash::make('carlos123'),'role'=>'tes','email'=>'carlos@turnosf112.app']);

        // Tramos
        $tramosData = [
            ['code'=>'M',   'label'=>'Mañana'],
            ['code'=>'T',   'label'=>'Tarde'],
            ['code'=>'N',   'label'=>'Noche'],
            ['code'=>'MT',  'label'=>'Mañana-Tarde'],
            ['code'=>'TN',  'label'=>'Tarde-Noche'],
            ['code'=>'MTN', 'label'=>'Mañana-Tarde-Noche'],
            ['code'=>'MD',  'label'=>'Mañana-Día'],
        ];
        foreach ($tramosData as $t) Tramo::create($t);

        // Locations
        $locationNames = [
            'VALENCIA','TERUEL','BETERA','TORRENT','SAGUNTO','LLIRIA','PATERNA',
            'AMPOSTA','CASTELLON','TARRAGONA','CHOVAR','MONCADA','BARRACAS','LA ELIANA','MUSEROS',
        ];
        foreach ($locationNames as $name) Location::create(['name' => $name]);

        // Services
        $serviceNames = [
            'TOROS','TOROS CEREZOS','ROIG ENDESA BASKET','RESIDENCIA EL PINAR','CROQUETA FEST',
            'FITKIDS','FERIA GASTRONOMICA','TRAIL','CARRERA POPULAR','EVENTO DEPORTIVO',
        ];
        foreach ($serviceNames as $name) Service::create(['name' => $name]);

        // Vehicles
        $vehicles = [
            ['101','#ef4444'],['102','#3b82f6'],['103','#22c55e'],['104','#f59e0b'],
            ['105','#8b5cf6'],['106','#06b6d4'],['107','#f97316'],['108','#ec4899'],['109','#14b8a6'],
            ['ASERVAL','#6b7280'],['AUTONOMAS','#84cc16'],['CSA','#a78bfa'],['BASE','#64748b'],['CAMILLERO','#fb923c'],
        ];
        foreach ($vehicles as [$name, $color]) {
            Resource::create(['type'=>'vehicle','name'=>$name,'color_hex'=>$color]);
        }

        // TES
        $tesNames = [
            ['DANIEL GUILLEN','#dc2626'],['ALEJANDRO DURAN','#2563eb'],['COSMIN','#16a34a'],
            ['MIQUEL','#d97706'],['ELISABET','#7c3aed'],
        ];
        foreach ($tesNames as [$name, $color]) {
            Resource::create(['type'=>'tes','name'=>$name,'color_hex'=>$color]);
        }

        // DUE
        $dueNames = [
            ['ISABEL SAN FELIX','#be185d'],['LIDIA','#0891b2'],['AINOA','#65a30d'],
            ['PILAR RAMON','#7c3aed'],['ALFONSO','#d97706'],
        ];
        foreach ($dueNames as [$name, $color]) {
            Resource::create(['type'=>'due','name'=>$name,'color_hex'=>$color]);
        }

        // Doctors
        $doctorNames = [
            ['ROBERTO','#1d4ed8'],['IVETTE','#be185d'],['BRIAN ANGELO','#15803d'],['MAURIZIO','#92400e'],
        ];
        foreach ($doctorNames as [$name, $color]) {
            Resource::create(['type'=>'doctor','name'=>$name,'color_hex'=>$color]);
        }

        // Seed demo shifts
        $this->seedShifts();
    }

    private function seedShifts(): void
    {
        $locations = Location::pluck('id','name');
        $services  = Service::pluck('id','name');
        $tramos    = Tramo::pluck('id','code');
        $vehicles  = Resource::ofType('vehicle')->pluck('id','name');
        $tes       = Resource::ofType('tes')->pluck('id','name');
        $due       = Resource::ofType('due')->pluck('id','name');
        $doctors   = Resource::ofType('doctor')->pluck('id','name');

        $shifts = [
            // Torrent - Croqueta Fest
            ['2026-05-30','TORRENT','CROQUETA FEST','T','12:00','00:00','108','ALEJANDRO DURAN',null,'ROBERTO','Fx320'],
            ['2026-05-30','TORRENT','CROQUETA FEST','T','12:00','00:00','101',null,'LIDIA',null,'Fx321'],
            ['2026-05-31','TORRENT','CROQUETA FEST','T','12:00','22:00','109','COSMIN',null,'ROBERTO','Fx322'],
            // Valencia - Basket
            ['2026-05-07','VALENCIA','ROIG ENDESA BASKET','T','17:00','21:00','ASERVAL',null,'ISABEL SAN FELIX','BRIAN ANGELO','Fx226'],
            ['2026-05-10','VALENCIA','ROIG ENDESA BASKET','T','17:30','21:10','ASERVAL',null,'AINOA','MAURIZIO','Fx226'],
            ['2026-05-17','VALENCIA','ROIG ENDESA BASKET','T','15:30','19:20','ASERVAL',null,'ISABEL SAN FELIX','BRIAN ANGELO','Fx238'],
            // Teruel - Residencia
            ['2026-05-11','TERUEL','RESIDENCIA EL PINAR','M','10:00','11:00','109','COSMIN',null,null,'FX243'],
            ['2026-05-11','TERUEL','RESIDENCIA EL PINAR','T','18:00','19:00','109','COSMIN',null,null,'FX243'],
            ['2026-05-12','TERUEL','RESIDENCIA EL PINAR','M','10:00','11:00','109','COSMIN',null,null,'FX243'],
            ['2026-05-12','TERUEL','RESIDENCIA EL PINAR','T','18:00','19:00','109','COSMIN',null,null,'FX243'],
            // Betera - Toros
            ['2026-05-29','BETERA','TOROS','T','19:00','22:00','104','ALEJANDRO DURAN','ISABEL SAN FELIX',null,null],
            ['2026-05-29','BETERA','TOROS','N','23:59','02:00','104','ALEJANDRO DURAN','ISABEL SAN FELIX',null,null],
            ['2026-05-30','BETERA','TOROS','T','19:00','22:00','101','COSMIN','LIDIA','IVETTE',null],
            // Sagunto - Playas
            ['2026-06-01','SAGUNTO','FERIA GASTRONOMICA','MT','09:30','20:00','ASERVAL',null,null,'BRIAN ANGELO',null],
            ['2026-06-02','SAGUNTO','FERIA GASTRONOMICA','MT','09:30','20:00','ASERVAL',null,null,'BRIAN ANGELO',null],
            ['2026-06-03','SAGUNTO','FERIA GASTRONOMICA','MT','09:30','20:00','ASERVAL',null,null,'BRIAN ANGELO',null],
            // La Eliana - Fitkids
            ['2026-05-03','LA ELIANA','FITKIDS','MT','08:00','22:00','109','MIQUEL','LIDIA',null,'FX206'],
            ['2026-06-06','LA ELIANA','FITKIDS','MT','08:00','22:00','101','ALEJANDRO DURAN','LIDIA',null,'FX206'],
            // Museros
            ['2026-05-09','MUSEROS','TOROS','T','18:00','22:00','102','MIQUEL','PILAR RAMON','IVETTE','Fx221'],
            ['2026-05-09','MUSEROS','TOROS','N','23:59','04:00','102','MIQUEL','PILAR RAMON','IVETTE','Fx221'],
            // Chovar
            ['2026-05-01','CHOVAR','TOROS','T','17:00',null,'103','COSMIN','ISABEL SAN FELIX','ROBERTO','FX205'],
            ['2026-05-01','CHOVAR','TOROS','N','23:30',null,'103','COSMIN','ISABEL SAN FELIX','ROBERTO','FX205'],
            // Carrera popular
            ['2026-05-10','VALENCIA','CARRERA POPULAR','M','08:00','10:15','AUTONOMAS',null,'ALFONSO',null,'Fx227'],
            ['2026-05-24','MONCADA','CARRERA POPULAR','M','08:00','13:30','101','DANIEL GUILLEN',null,null,'FX178'],
            // Amposta
            ['2026-05-16','AMPOSTA','FERIA GASTRONOMICA',null,'10:00','21:00','102','ALEJANDRO DURAN',null,null,'FX230'],
            ['2026-05-17','AMPOSTA','FERIA GASTRONOMICA',null,'10:00','21:00','102','ALEJANDRO DURAN',null,null,'FX230'],
            // Evento deportivo
            ['2026-05-15','VALENCIA','EVENTO DEPORTIVO','T','16:00','21:00','ASERVAL',null,'AINOA',null,'Fx236'],
            ['2026-05-16','VALENCIA','EVENTO DEPORTIVO','MT','09:30','21:00','ASERVAL',null,'LIDIA',null,'Fx236'],
            // Barracas Toros
            ['2026-05-02','BARRACAS','TOROS','T','16:00','21:00','101','COSMIN','ISABEL SAN FELIX','ROBERTO','FX213'],
            ['2026-05-02','BARRACAS','TOROS','N','23:00','00:00','102','MIQUEL','ISABEL SAN FELIX','ROBERTO','FX213'],
        ];

        foreach ($shifts as $row) {
            [$date, $locName, $svcName, $tramoCode, $start, $end, $vehName, $tesName, $dueName, $docName, $billed] = $row;

            $calc = $this->calculator->calculate($start ?? '', $end ?? '');

            Shift::create([
                'date'          => $date,
                'location_id'   => $locations[$locName]   ?? null,
                'service_id'    => $services[$svcName]    ?? null,
                'tramo_id'      => $tramoCode ? ($tramos[$tramoCode] ?? null) : null,
                'start_time'    => $start ? $start.':00' : null,
                'end_time'      => $end   ? $end.':00'   : null,
                'total_minutes' => $calc['total_minutes'],
                'extra_minutes' => $calc['extra_minutes'],
                'vehicle_id'    => $vehName  ? ($vehicles[$vehName]  ?? null) : null,
                'vehicle_raw'   => ($vehName && !$vehicles->has($vehName))  ? $vehName  : null,
                'tes_id'        => $tesName  ? ($tes[$tesName]        ?? null) : null,
                'tes_raw'       => ($tesName && !$tes->has($tesName))        ? $tesName  : null,
                'due_id'        => $dueName  ? ($due[$dueName]        ?? null) : null,
                'due_raw'       => ($dueName && !$due->has($dueName))        ? $dueName  : null,
                'doctor_id'     => $docName  ? ($doctors[$docName]    ?? null) : null,
                'doctor_raw'    => ($docName && !$doctors->has($docName))    ? $docName  : null,
                'billed'        => $billed,
            ]);
        }
    }
}
