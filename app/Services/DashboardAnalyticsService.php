<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Shift;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardAnalyticsService
{
    public function getKPIs(array $filters = []): array
    {
        $cacheKey = 'dashboard_kpis_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query();
            $this->applyFilters($query, $filters);

            $shifts = $query->get(['id', 'total_minutes', 'extra_minutes', 'doctor_id', 'location_id', 'billed']);

            return [
                'total_services'    => $shifts->count(),
                'total_hours_minutes' => $shifts->sum('total_minutes'),
                'extra_hours_minutes' => $shifts->sum('extra_minutes'),
                'active_locations'  => $shifts->whereNotNull('location_id')->pluck('location_id')->unique()->count(),
                'assigned_doctors'  => $shifts->whereNotNull('doctor_id')->pluck('doctor_id')->unique()->count(),
                'pending_billing'   => $shifts->filter(fn($s) => empty($s->billed))->count(),
            ];
        });
    }

    public function getDoctorStats(array $filters = []): array
    {
        $cacheKey = 'dashboard_doctor_stats_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query()->whereNotNull('doctor_id');
            $this->applyFilters($query, $filters);

            $stats = $query->select('doctor_id', DB::raw('SUM(total_minutes) as total_minutes'), DB::raw('SUM(extra_minutes) as extra_minutes'), DB::raw('COUNT(*) as service_count'))
                ->groupBy('doctor_id')
                ->orderByDesc('total_minutes')
                ->with('doctor')
                ->get();

            return $stats->map(fn($s) => [
                'resource'      => $s->doctor,
                'total_minutes' => (int) $s->total_minutes,
                'extra_minutes' => (int) $s->extra_minutes,
                'service_count' => (int) $s->service_count,
            ])->filter(fn($s) => $s['resource'] !== null)->values()->toArray();
        });
    }

    public function getLocationStats(array $filters = []): array
    {
        $cacheKey = 'dashboard_location_stats_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query()->whereNotNull('location_id');
            $this->applyFilters($query, $filters);

            return $query->select('location_id', DB::raw('COUNT(*) as count'))
                ->groupBy('location_id')
                ->orderByDesc('count')
                ->limit(10)
                ->with('location')
                ->get()
                ->map(fn($s) => ['name' => $s->location?->name ?? '—', 'count' => (int) $s->count])
                ->toArray();
        });
    }

    public function getServiceStats(array $filters = []): array
    {
        $cacheKey = 'dashboard_service_stats_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query()->whereNotNull('service_id');
            $this->applyFilters($query, $filters);

            return $query->select('service_id', DB::raw('COUNT(*) as count'))
                ->groupBy('service_id')
                ->orderByDesc('count')
                ->limit(10)
                ->with('service')
                ->get()
                ->map(fn($s) => ['name' => $s->service?->name ?? '—', 'count' => (int) $s->count])
                ->toArray();
        });
    }

    public function getVehicleStats(array $filters = []): array
    {
        $cacheKey = 'dashboard_vehicle_stats_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query()->whereNotNull('vehicle_id');
            $this->applyFilters($query, $filters);

            return $query->select('vehicle_id', DB::raw('COUNT(*) as count'))
                ->groupBy('vehicle_id')
                ->orderByDesc('count')
                ->limit(10)
                ->with('vehicle')
                ->get()
                ->map(fn($s) => [
                    'name'  => $s->vehicle?->name ?? '—',
                    'count' => (int) $s->count,
                    'color' => $s->vehicle?->color_hex ?? '#6B7280',
                ])
                ->toArray();
        });
    }

    public function getTimeline(array $filters = []): array
    {
        $cacheKey = 'dashboard_timeline_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 300, function () use ($filters) {
            $query = Shift::query();
            $this->applyFilters($query, $filters);

            return $query->select('date', DB::raw('COUNT(*) as count'))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->map(fn($s) => ['date' => $s->date->format('Y-m-d'), 'count' => (int) $s->count])
                ->toArray();
        });
    }

    private function applyFilters($query, array $filters): void
    {
        if (!empty($filters['date_from'])) {
            $query->where('date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('date', '<=', $filters['date_to']);
        }
        if (!empty($filters['doctor_id'])) {
            $query->where('doctor_id', $filters['doctor_id']);
        }
        if (!empty($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }
        if (!empty($filters['vehicle_id'])) {
            $query->where('vehicle_id', $filters['vehicle_id']);
        }
        if (!empty($filters['tes_id'])) {
            $query->where('tes_id', $filters['tes_id']);
        }
        if (!empty($filters['due_id'])) {
            $query->where('due_id', $filters['due_id']);
        }
        if (!empty($filters['service_id'])) {
            $query->where('service_id', $filters['service_id']);
        }
    }

    public function clearCache(): void
    {
        Cache::flush();
    }
}
