<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Services\DashboardAnalyticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private DashboardAnalyticsService $analytics) {}

    public function index(Request $request): Response
    {
        $filters = array_filter($request->only([
            'date_from', 'date_to', 'doctor_id', 'location_id',
            'vehicle_id', 'tes_id', 'due_id', 'service_id',
        ]));

        return Inertia::render('Dashboard/Index', [
            'kpis'          => $this->analytics->getKPIs($filters),
            'doctorStats'   => $this->analytics->getDoctorStats($filters),
            'locationStats' => $this->analytics->getLocationStats($filters),
            'serviceStats'  => $this->analytics->getServiceStats($filters),
            'vehicleStats'  => $this->analytics->getVehicleStats($filters),
            'timeline'      => $this->analytics->getTimeline($filters),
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
}
