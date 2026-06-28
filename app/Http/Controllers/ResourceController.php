<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $query = Resource::active()->orderBy('name');
        if ($type) $query->ofType($type);
        return response()->json($query->get(['id','type','name','color_hex']));
    }
}
