<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BackupController extends Controller
{
    private const DISK = 'local';
    private const DIR  = 'backups';
    private const MAX  = 7;

    public function index(): Response
    {
        $backups = $this->listBackups();
        return Inertia::render('Backup/Index', ['backups' => $backups]);
    }

    public function create()
    {
        $this->runBackup();
        return back()->with('success', 'Respaldo creado correctamente.');
    }

    public function download(string $name)
    {
        $this->guardName($name);
        $path = self::DIR . '/' . $name;
        abort_unless(Storage::disk(self::DISK)->exists($path), 404);
        return Storage::disk(self::DISK)->download($path);
    }

    public function restore(string $name)
    {
        $this->guardName($name);
        $path = self::DIR . '/' . $name;
        abort_unless(Storage::disk(self::DISK)->exists($path), 404);

        $sql = Storage::disk(self::DISK)->get($path);
        DB::unprepared('SET FOREIGN_KEY_CHECKS=0;');
        foreach (array_filter(explode(";\n", $sql)) as $stmt) {
            $stmt = trim($stmt);
            if ($stmt && !str_starts_with($stmt, '--')) {
                try { DB::unprepared($stmt . ';'); } catch (\Throwable) {}
            }
        }
        DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');

        return back()->with('success', 'Base de datos restaurada desde ' . $name . '.');
    }

    public function destroy(string $name)
    {
        $this->guardName($name);
        Storage::disk(self::DISK)->delete(self::DIR . '/' . $name);
        return back()->with('success', 'Respaldo eliminado.');
    }

    public function runBackup(): void
    {
        Storage::disk(self::DISK)->makeDirectory(self::DIR);

        $sql   = $this->dumpDatabase();
        $fname = 'backup_' . now()->format('Y-m-d_His') . '.sql';
        Storage::disk(self::DISK)->put(self::DIR . '/' . $fname, $sql);

        // Prune to MAX backups
        $old = collect(Storage::disk(self::DISK)->files(self::DIR))
            ->filter(fn($f) => str_ends_with($f, '.sql'))
            ->sortByDesc(fn($f) => Storage::disk(self::DISK)->lastModified($f))
            ->skip(self::MAX);

        foreach ($old as $f) {
            Storage::disk(self::DISK)->delete($f);
        }
    }

    private function listBackups(): array
    {
        if (!Storage::disk(self::DISK)->directoryExists(self::DIR)) {
            return [];
        }
        return collect(Storage::disk(self::DISK)->files(self::DIR))
            ->filter(fn($f) => str_ends_with($f, '.sql'))
            ->map(fn($f) => [
                'name'    => basename($f),
                'size'    => Storage::disk(self::DISK)->size($f),
                'created' => Storage::disk(self::DISK)->lastModified($f),
            ])
            ->sortByDesc('created')
            ->take(self::MAX)
            ->values()
            ->toArray();
    }

    private function dumpDatabase(): string
    {
        $lines = [
            '-- TurnosF112 Database Backup',
            '-- Date: ' . now()->toDateTimeString(),
            '-- Database: ' . config('database.connections.mysql.database'),
            '',
            'SET FOREIGN_KEY_CHECKS=0',
            '',
        ];

        $tables = array_column(DB::select('SHOW TABLES'), null);
        foreach ($tables as $row) {
            $table = array_values((array)$row)[0];
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = array_values((array)$create[0])[1];

            $lines[] = "-- Table: {$table}";
            $lines[] = "DROP TABLE IF EXISTS `{$table}`";
            $lines[] = $createSql;
            $lines[] = '';

            $rows = DB::table($table)->get();
            foreach ($rows as $r) {
                $values = array_map(function ($v) {
                    if ($v === null) return 'NULL';
                    return "'" . str_replace(["\\", "'", "\n", "\r"], ["\\\\", "\\'", "\\n", "\\r"], (string)$v) . "'";
                }, (array)$r);
                $lines[] = "INSERT INTO `{$table}` VALUES (" . implode(', ', $values) . ')';
            }
            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1';

        return implode(";\n", $lines);
    }

    private function guardName(string $name): void
    {
        abort_if(str_contains($name, '/') || str_contains($name, '..'), 400);
    }
}
