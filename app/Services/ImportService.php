<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Models\Shift;
use App\Models\Tramo;
use Illuminate\Support\Facades\DB;

class ImportService
{
    private ShiftCalculationService $calculator;
    private array $locationCache  = [];
    private array $serviceCache   = [];
    private array $tramoCache     = [];
    private array $resourceCache  = [];

    public function __construct(ShiftCalculationService $calculator)
    {
        $this->calculator = $calculator;
    }

    public function processText(string $text): array
    {
        // Detect separator and convert to UTF-8
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8,ISO-8859-1');

        // Detect separator: semicolon or tab
        $firstLine = strtok($text, "\n");
        $separator = str_contains($firstLine, ';') ? ';' : "\t";

        return $this->parseLines($text, $separator);
    }

    private function parseLines(string $text, string $separator): array
    {
        $lines    = preg_split('/\r?\n/', trim($text));
        $inserted = 0;
        $skipped  = 0;
        $warnings = [];

        // Skip header row
        array_shift($lines);

        $this->loadCaches();

        DB::beginTransaction();
        try {
            foreach ($lines as $lineNum => $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $cols = str_getcsv($line, $separator);
                if (count($cols) < 7) {
                    $skipped++;
                    continue;
                }

                $result = $this->processRow($cols, $lineNum + 2);
                if ($result === null) {
                    $skipped++;
                } else {
                    if (!empty($result['warning'])) {
                        $warnings[] = $result['warning'];
                    }
                    $inserted++;
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return ['inserted' => $inserted, 'skipped' => $skipped, 'warnings' => $warnings];
    }

    private function processRow(array $cols, int $lineNum): ?array
    {
        // Columns: Fecha;Lugar;Servicio;Tramo;H.Salida;H.Inicio;H.Fin;Vehiculo;TES;DUE;Medico;Facturado
        $dateStr      = trim($cols[0] ?? '');
        $locationName = trim($cols[1] ?? '');
        $serviceName  = trim($cols[2] ?? '');
        $tramoCode    = trim($cols[3] ?? '');
        $departure    = trim($cols[4] ?? '');
        $startTime    = trim($cols[5] ?? '');
        $endTime      = trim($cols[6] ?? '');
        $vehicleName  = trim($cols[7] ?? '');
        $tesName      = trim($cols[8] ?? '');
        $dueName      = trim($cols[9] ?? '');
        $doctorName   = trim($cols[10] ?? '');
        $billed       = trim($cols[11] ?? '');

        $date = $this->parseSpanishDate($dateStr);
        if (!$date || !$locationName) return null;

        $calc = $this->calculator->calculate($startTime, $endTime);

        $warning = null;
        [$vehicleId, $vehicleRaw] = $this->resolveResource($vehicleName, 'vehicle');
        [$tesId,     $tesRaw]     = $this->resolveResource($tesName, 'tes');
        [$dueId,     $dueRaw]     = $this->resolveResource($dueName, 'due');
        [$doctorId,  $doctorRaw]  = $this->resolveResource($doctorName, 'doctor');

        if (!$vehicleId && !empty($vehicleName) && strtoupper($vehicleName) !== 'NO NECESITA') {
            $warning = "Fila {$lineNum}: vehículo '{$vehicleName}' no encontrado, guardado como texto.";
        }

        Shift::create([
            'date'          => $date,
            'location_id'   => $this->resolveLocation($locationName),
            'service_id'    => $this->resolveService($serviceName),
            'tramo_id'      => $this->resolveTramo($tramoCode),
            'departure_time'=> $this->parseTime($departure),
            'start_time'    => $this->parseTime($startTime),
            'end_time'      => $this->parseTime($endTime),
            'total_minutes' => $calc['total_minutes'],
            'extra_minutes' => $calc['extra_minutes'],
            'vehicle_id'    => $vehicleId,
            'vehicle_raw'   => $vehicleRaw,
            'tes_id'        => $tesId,
            'tes_raw'       => $tesRaw,
            'due_id'        => $dueId,
            'due_raw'       => $dueRaw,
            'doctor_id'     => $doctorId,
            'doctor_raw'    => $doctorRaw,
            'billed'        => $billed ?: null,
        ]);

        return ['warning' => $warning];
    }

    private function parseSpanishDate(string $dateStr): ?string
    {
        // "viernes, 1 de mayo de 2026" → "2026-05-01"
        $months = [
            'enero'=>1,'febrero'=>2,'marzo'=>3,'abril'=>4,'mayo'=>5,'junio'=>6,
            'julio'=>7,'agosto'=>8,'septiembre'=>9,'octubre'=>10,'noviembre'=>11,'diciembre'=>12,
        ];
        $dateStr = mb_strtolower(trim($dateStr));
        // Remove weekday
        if (str_contains($dateStr, ',')) {
            $dateStr = trim(substr($dateStr, strpos($dateStr, ',') + 1));
        }
        // "1 de mayo de 2026"
        if (preg_match('/(\d{1,2})\s+de\s+(\w+)\s+de\s+(\d{4})/', $dateStr, $m)) {
            $month = $months[$m[2]] ?? null;
            if (!$month) return null;
            return sprintf('%04d-%02d-%02d', (int)$m[3], $month, (int)$m[1]);
        }
        // Try ISO format fallback
        try {
            return \Carbon\Carbon::parse($dateStr)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseTime(string $time): ?string
    {
        if (empty($time)) return null;
        // Normalize H:MM → HH:MM:SS
        $parts = explode(':', $time);
        if (count($parts) < 2) return null;
        $h = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
        $m = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
        $s = isset($parts[2]) ? str_pad($parts[2], 2, '0', STR_PAD_LEFT) : '00';
        return "{$h}:{$m}:{$s}";
    }

    private function resolveLocation(string $name): ?int
    {
        $key = strtoupper($name);
        if (!isset($this->locationCache[$key])) {
            $loc = Location::firstOrCreate(['name' => strtoupper($name)], ['active' => true]);
            $this->locationCache[$key] = $loc->id;
        }
        return $this->locationCache[$key];
    }

    private function resolveService(string $name): ?int
    {
        if (empty($name)) return null;
        $key = strtoupper($name);
        if (!isset($this->serviceCache[$key])) {
            $svc = Service::firstOrCreate(['name' => strtoupper($name)], ['active' => true]);
            $this->serviceCache[$key] = $svc->id;
        }
        return $this->serviceCache[$key];
    }

    private function resolveTramo(string $code): ?int
    {
        if (empty($code)) return null;
        $key = strtoupper($code);
        return $this->tramoCache[$key] ?? null;
    }

    private function resolveResource(string $name, string $type): array
    {
        $upper = strtoupper(trim($name));
        if (empty($upper) || $upper === 'NO NECESITA' || $upper === 'PEDIR') {
            return [null, null];
        }
        $cacheKey = "{$type}_{$upper}";
        if (isset($this->resourceCache[$cacheKey])) {
            return [$this->resourceCache[$cacheKey], null];
        }
        $resource = Resource::where('type', $type)
            ->whereRaw('UPPER(name) = ?', [$upper])
            ->first();
        if ($resource) {
            $this->resourceCache[$cacheKey] = $resource->id;
            return [$resource->id, null];
        }
        return [null, $name];
    }

    private function loadCaches(): void
    {
        foreach (Location::all() as $loc) {
            $this->locationCache[strtoupper($loc->name)] = $loc->id;
        }
        foreach (Service::all() as $svc) {
            $this->serviceCache[strtoupper($svc->name)] = $svc->id;
        }
        foreach (Tramo::all() as $t) {
            $this->tramoCache[strtoupper($t->code)] = $t->id;
        }
        foreach (Resource::all() as $r) {
            $this->resourceCache["{$r->type}_" . strtoupper($r->name)] = $r->id;
        }
    }
}
