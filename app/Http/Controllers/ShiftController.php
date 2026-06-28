<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreShiftRequest;
use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Models\Shift;
use App\Models\Tramo;
use App\Services\DashboardAnalyticsService;
use App\Services\ShiftCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ShiftController extends Controller
{
    public function __construct(
        private ShiftCalculationService $calculator,
        private DashboardAnalyticsService $analytics,
    ) {}

    public function create(): Response
    {
        return Inertia::render('Shifts/New', [
            'locations' => Location::active()->orderBy('name')->get(['id','name']),
            'services'  => Service::active()->orderBy('name')->get(['id','name']),
            'tramos'    => Tramo::orderBy('id')->get(['id','code','label']),
            'resources' => [
                'vehicles' => Resource::active()->ofType('vehicle')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'tes'      => Resource::active()->ofType('tes')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'due'      => Resource::active()->ofType('due')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'doctors'  => Resource::active()->ofType('doctor')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
            ],
        ]);
    }

    public function store(StoreShiftRequest $request)
    {
        $data      = $request->validated();
        $calc      = $this->calculator->calculate($data['start_time'] ?? '', $data['end_time'] ?? '');
        $groupId   = $data['recurring'] ? Str::uuid()->toString() : null;

        $dates = $this->buildDates($data);

        foreach ($dates as $date) {
            Shift::create([
                'date'           => $date,
                'location_id'    => $data['location_id'],
                'service_id'     => $data['service_id'],
                'tramo_id'       => $data['tramo_id'] ?? null,
                'departure_time' => $data['departure_time'] ?? null,
                'start_time'     => $data['start_time'] ?? null,
                'end_time'       => $data['end_time'] ?? null,
                'total_minutes'  => $calc['total_minutes'],
                'extra_minutes'  => $calc['extra_minutes'],
                'vehicle_id'     => $data['vehicle_id'] ?? null,
                'tes_id'         => $data['tes_id'] ?? null,
                'due_id'         => $data['due_id'] ?? null,
                'doctor_id'      => $data['doctor_id'] ?? null,
                'billed'         => $data['billed'] ?? null,
                'repeat_group_id'=> $groupId,
            ]);
        }

        $this->analytics->clearCache();

        return redirect()->route('shifts.database')
            ->with('success', count($dates) . ' registro(s) guardado(s) correctamente.');
    }

    public function index(Request $request): Response
    {
        $filters = array_filter($request->only([
            'date_from','date_to','doctor_id','location_id',
            'vehicle_id','tes_id','due_id','service_id',
        ]));

        $query = Shift::with(['location','service','tramo','vehicle','tes','due','doctor'])
            ->orderBy('date','desc')
            ->orderBy('start_time','asc');

        if (!empty($filters['date_from'])) $query->where('date','>=',$filters['date_from']);
        if (!empty($filters['date_to']))   $query->where('date','<=',$filters['date_to']);
        if (!empty($filters['location_id'])) $query->where('location_id',$filters['location_id']);
        if (!empty($filters['service_id']))  $query->where('service_id',$filters['service_id']);
        if (!empty($filters['vehicle_id']))  $query->where('vehicle_id',$filters['vehicle_id']);
        if (!empty($filters['tes_id']))      $query->where('tes_id',$filters['tes_id']);
        if (!empty($filters['due_id']))      $query->where('due_id',$filters['due_id']);
        if (!empty($filters['doctor_id']))   $query->where('doctor_id',$filters['doctor_id']);

        $total        = (clone $query)->count();
        $totalMinutes = (clone $query)->sum('total_minutes');
        $extraMinutes = (clone $query)->sum('extra_minutes');
        $pending      = (clone $query)->whereNull('billed')->count();
        $shifts       = $query->paginate(100)->through(fn($s) => $this->serializeShift($s));

        return Inertia::render('Shifts/Database', [
            'shifts'        => $shifts,
            'stats'         => [
                'total'        => $total,
                'pending'      => $pending,
                'totalMinutes' => $totalMinutes,
                'extraMinutes' => $extraMinutes,
            ],
            'filters'       => $filters,
            'filterOptions' => [
                'doctors'   => Resource::active()->ofType('doctor')->get(['id','name']),
                'locations' => Location::active()->get(['id','name']),
                'vehicles'  => Resource::active()->ofType('vehicle')->get(['id','name']),
                'tes'       => Resource::active()->ofType('tes')->get(['id','name']),
                'due'       => Resource::active()->ofType('due')->get(['id','name']),
                'services'  => Service::active()->get(['id','name']),
            ],
        ]);
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'billed' => ['nullable','string','max:200'],
        ]);
        $shift->update($data);
        return back()->with('success', 'Registro actualizado.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        $this->analytics->clearCache();
        return back()->with('success', 'Registro eliminado.');
    }

    public function export(Request $request)
    {
        $filters = array_filter($request->only([
            'date_from','date_to','doctor_id','location_id',
            'vehicle_id','tes_id','due_id','service_id',
        ]));

        $query = Shift::with(['location','service','tramo','vehicle','tes','due','doctor'])
            ->orderBy('date')->orderBy('start_time');

        if (!empty($filters['date_from'])) $query->where('date','>=',$filters['date_from']);
        if (!empty($filters['date_to']))   $query->where('date','<=',$filters['date_to']);

        $shifts  = $query->get();
        $headers = 'Fecha;Lugar;Servicio;Tramo;H.Salida;H.Inicio;H.Fin;Tiempo;H.Extra;Vehículo;TES;DUE;Médico;Facturado';

        $rows = $shifts->map(fn($s) => implode(';', [
            $s->date->format('d/m/Y'),
            $s->location?->name ?? '',
            $s->service?->name  ?? '',
            $s->tramo?->code    ?? '',
            $s->departure_time  ?? '',
            $s->start_time      ?? '',
            $s->end_time        ?? '',
            $s->total_formatted,
            $s->extra_formatted,
            $s->vehicle?->name  ?? $s->vehicle_raw ?? '',
            $s->tes?->name      ?? $s->tes_raw     ?? '',
            $s->due?->name      ?? $s->due_raw     ?? '',
            $s->doctor?->name   ?? $s->doctor_raw  ?? '',
            $s->billed          ?? '',
        ]))->implode("\n");

        $csv = $headers . "\n" . $rows;

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="turnos_export.csv"',
        ]);
    }

    private function serializeShift(Shift $s): array
    {
        return [
            'id'              => $s->id,
            'date'            => $s->date->format('Y-m-d'),
            'day_name'        => $s->day_name,
            'location'        => $s->location ? ['id'=>$s->location->id,'name'=>$s->location->name] : null,
            'service'         => $s->service  ? ['id'=>$s->service->id, 'name'=>$s->service->name]  : null,
            'tramo'           => $s->tramo    ? ['id'=>$s->tramo->id,'code'=>$s->tramo->code,'label'=>$s->tramo->label] : null,
            'departure_time'  => $s->departure_time,
            'start_time'      => $s->start_time,
            'end_time'        => $s->end_time,
            'total_minutes'   => $s->total_minutes,
            'extra_minutes'   => $s->extra_minutes,
            'total_formatted' => $s->total_formatted,
            'extra_formatted' => $s->extra_formatted,
            'vehicle'         => $s->vehicle  ? $this->serRes($s->vehicle,  'vehicle') : null,
            'vehicle_raw'     => $s->vehicle_raw,
            'tes'             => $s->tes      ? $this->serRes($s->tes,      'tes')     : null,
            'tes_raw'         => $s->tes_raw,
            'due'             => $s->due      ? $this->serRes($s->due,      'due')     : null,
            'due_raw'         => $s->due_raw,
            'doctor'          => $s->doctor   ? $this->serRes($s->doctor,   'doctor')  : null,
            'doctor_raw'      => $s->doctor_raw,
            'billed'          => $s->billed,
            'repeat_group_id' => $s->repeat_group_id,
        ];
    }

    private function serRes(\App\Models\Resource $r, string $type): array
    {
        return [
            'id'          => $r->id,
            'name'        => $r->name,
            'full_name'   => $r->full_name,
            'color_hex'   => $r->color_hex,
            'type'        => $type,
            'dni'         => $r->dni,
            'college_num' => $r->college_num,
            'phone'       => $r->phone,
        ];
    }

    private function buildDates(array $data): array
    {
        $start = \Carbon\Carbon::parse($data['date']);
        if (empty($data['recurring']) || !$data['recurring']) {
            return [$start->format('Y-m-d')];
        }
        $dates     = [$start->format('Y-m-d')];
        $until     = \Carbon\Carbon::parse($data['recur_until']);
        $everyDays = max(1, (int)($data['recur_every'] ?? 1));
        $type      = $data['recur_type'] ?? 'daily';

        $current = $start->copy()->addDays($type === 'monthly' ? 30 : $everyDays);
        while ($current->lte($until) && count($dates) < 365) {
            $dates[]  = $current->format('Y-m-d');
            $current->addDays($type === 'monthly' ? 30 : $everyDays);
        }
        return $dates;
    }
}
