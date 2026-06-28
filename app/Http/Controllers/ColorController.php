<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ColorController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Colors/Index', [
            'resources' => [
                'vehicles' => Resource::ofType('vehicle')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'tes'      => Resource::ofType('tes')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'due'      => Resource::ofType('due')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
                'doctors'  => Resource::ofType('doctor')->orderBy('name')->get(['id','name','color_hex','type','full_name','active']),
            ],
        ]);
    }

    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate(['color_hex' => ['required','string','regex:/^#[0-9A-Fa-f]{6}$/']]);
        $resource->update($data);
        return back()->with('success', 'Color actualizado.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => ['required','in:vehicle,tes,due,doctor'],
            'name'        => ['required','string','max:150'],
            'color_hex'   => ['required','string','regex:/^#[0-9A-Fa-f]{6}$/'],
            'full_name'   => ['nullable','string','max:200'],
            'dni'         => ['nullable','string','max:20'],
            'college_num' => ['nullable','string','max:50'],
            'phone'       => ['nullable','string','max:30'],
        ]);
        Resource::create($data);
        return back()->with('success', 'Recurso creado.');
    }

    public function destroy(Resource $resource)
    {
        $resource->update(['active' => false]);
        return back()->with('success', 'Recurso desactivado.');
    }
}
