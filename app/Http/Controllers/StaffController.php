<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class StaffController extends Controller
{
    public function welcome(): Response
    {
        $user     = Auth::user();
        $resource = $this->getStaffResource($user);

        $upcoming = $resource
            ? Shift::with(['location','service','vehicle','tes','due','doctor'])
                ->where('date', '>=', now()->toDateString())
                ->where($this->getResourceColumn($user), $resource->id)
                ->orderBy('date')->orderBy('start_time')
                ->limit(20)
                ->get()
                ->map(fn($s) => $this->serializeShift($s))
            : [];

        $stats = $resource
            ? $this->getMonthlyStats($user, $resource)
            : ['this_month' => 0, 'hours_month' => 0, 'extra_month' => 0, 'total_services' => 0];

        return Inertia::render('Staff/Welcome', [
            'upcoming' => $upcoming,
            'stats'    => $stats,
        ]);
    }

    public function dashboard(): Response
    {
        $user     = Auth::user();
        $resource = $this->getStaffResource($user);

        $allShifts = $resource
            ? Shift::with(['location','service','tramo','vehicle','tes','due','doctor'])
                ->where($this->getResourceColumn($user), $resource->id)
                ->orderBy('date')->orderBy('start_time')
                ->get()
            : collect();

        $serialized    = $allShifts->map(fn($s) => $this->serializeShift($s));
        $totalMinutes  = $allShifts->sum('total_minutes');
        $extraMinutes  = $allShifts->sum('extra_minutes');

        return Inertia::render('Staff/Dashboard', [
            'shifts'       => $serialized,
            'period'       => now()->format('Y'),
            'totalMinutes' => $totalMinutes,
            'extraMinutes' => $extraMinutes,
        ]);
    }

    private function getStaffResource(object $user): ?Resource
    {
        $type = $user->getStaffResourceType();
        if (!$type) return null;
        return Resource::ofType($type)
            ->whereRaw('UPPER(name) = ?', [strtoupper($user->name)])
            ->first()
            ?? Resource::ofType($type)->first();
    }

    private function getResourceColumn(object $user): string
    {
        return match($user->role) {
            'doctor' => 'doctor_id',
            'due'    => 'due_id',
            'tes'    => 'tes_id',
            default  => 'doctor_id',
        };
    }

    private function getMonthlyStats(object $user, Resource $resource): array
    {
        $column = $this->getResourceColumn($user);
        $now    = now();

        $monthShifts = Shift::where($column, $resource->id)
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month)
            ->get(['total_minutes','extra_minutes']);

        $total = Shift::where($column, $resource->id)->count();

        return [
            'this_month'    => $monthShifts->count(),
            'hours_month'   => $monthShifts->sum('total_minutes'),
            'extra_month'   => $monthShifts->sum('extra_minutes'),
            'total_services'=> $total,
        ];
    }

    private function serializeShift(Shift $s): array
    {
        return [
            'id'              => $s->id,
            'date'            => $s->date->format('Y-m-d'),
            'day_name'        => $s->day_name,
            'location'        => $s->location ? ['id'=>$s->location->id,'name'=>$s->location->name]                        : null,
            'service'         => $s->service  ? ['id'=>$s->service->id,'name'=>$s->service->name]                          : null,
            'tramo'           => $s->tramo    ? ['id'=>$s->tramo->id,'code'=>$s->tramo->code,'label'=>$s->tramo->label]    : null,
            'departure_time'  => $s->departure_time,
            'start_time'      => $s->start_time,
            'end_time'        => $s->end_time,
            'total_minutes'   => $s->total_minutes,
            'total_formatted' => $s->total_formatted,
            'extra_minutes'   => $s->extra_minutes,
            'extra_formatted' => $s->extra_formatted,
            'vehicle'         => $s->vehicle ? ['id'=>$s->vehicle->id,'name'=>$s->vehicle->name,'color_hex'=>$s->vehicle->color_hex,'type'=>'vehicle'] : null,
            'vehicle_raw'     => $s->vehicle_raw,
            'tes'             => $s->tes     ? ['id'=>$s->tes->id,'name'=>$s->tes->name,'color_hex'=>$s->tes->color_hex,'type'=>'tes'] : null,
            'tes_raw'         => $s->tes_raw,
            'due'             => $s->due     ? ['id'=>$s->due->id,'name'=>$s->due->name,'color_hex'=>$s->due->color_hex,'type'=>'due'] : null,
            'due_raw'         => $s->due_raw,
            'doctor'          => $s->doctor  ? ['id'=>$s->doctor->id,'name'=>$s->doctor->name,'color_hex'=>$s->doctor->color_hex,'type'=>'doctor'] : null,
            'doctor_raw'      => $s->doctor_raw,
            'billed'          => $s->billed,
        ];
    }
}
