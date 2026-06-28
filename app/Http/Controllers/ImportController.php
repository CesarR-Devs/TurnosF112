<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ImportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ImportController extends Controller
{
    public function __construct(private ImportService $importer) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Import/Index', [
            'lastResult' => session('import_result'),
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'text' => ['required','string','min:10'],
        ]);

        $result = $this->importer->processText($request->text);

        $importResult = [
            'imported' => $result['inserted'],
            'skipped'  => $result['skipped'],
            'total'    => $result['inserted'] + $result['skipped'],
            'errors'   => $result['errors']   ?? [],
            'warnings' => $result['warnings'] ?? [],
        ];

        return redirect()->route('import.index')
            ->with('import_result', $importResult)
            ->with('success', "Importación completada: {$importResult['imported']} insertados, {$importResult['skipped']} omitidos.");
    }

    public function template()
    {
        $csv = "Fecha;Lugar;Servicio;Tramo;H.Salida;H.Inicio;H.Fin;Vehiculo;TES;DUE;Medico;Facturado\n";
        $csv .= "viernes, 1 de enero de 2026;VALENCIA;EJEMPLO SERVICIO;T;;18:00;22:00;101;NOMBRE TES;NOMBRE DUE;NOMBRE MEDICO;FX001\n";

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="plantilla_turnos.csv"',
        ]);
    }
}
