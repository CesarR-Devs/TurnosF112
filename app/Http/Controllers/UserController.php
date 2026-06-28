<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Shift;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private OtpService $otp) {}

    public function index(): Response
    {
        return Inertia::render('Users/Index', [
            'users' => User::orderBy('name')->get(['id','name','username','role','email','is_protected']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:150'],
            'username'    => ['required','string','max:80','unique:users'],
            'password'    => ['required','string','min:6'],
            'role'        => ['required','in:admin,developer,operator,doctor,due,tes'],
            'email'       => ['nullable','email','max:200'],
            'dni'         => ['nullable','string','max:20'],
            'college_num' => ['nullable','string','max:50'],
            'phone'       => ['nullable','string','max:30'],
        ]);

        User::create(\Arr::only($data, ['name','username','password','role','email']));

        $staffMap = ['tes' => 'tes', 'due' => 'due', 'doctor' => 'doctor'];
        if (isset($staffMap[$data['role']])) {
            Resource::create([
                'type'        => $staffMap[$data['role']],
                'name'        => mb_strtoupper($data['name']),
                'full_name'   => $data['name'],
                'color_hex'   => '#6b7280',
                'dni'         => $data['dni'] ?? null,
                'college_num' => $data['college_num'] ?? null,
                'phone'       => $data['phone'] ?? null,
            ]);
        }

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name'     => ['sometimes','string','max:150'],
            'email'    => ['sometimes','nullable','email','max:200'],
            'password' => ['sometimes','nullable','string','min:6'],
        ];

        // Protected users (admin) cannot change role or username
        if (!$user->is_protected) {
            $rules['username'] = ['sometimes','string','max:80','unique:users,username,'.$user->id];
            $rules['role']     = ['sometimes','in:admin,developer,operator,doctor,due,tes'];
        }

        $data = $request->validate($rules);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        return back()->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        if ($user->is_protected) {
            return back()->withErrors(['user' => 'No puedes eliminar este usuario.']);
        }
        $user->delete();
        return back()->with('success', 'Usuario eliminado.');
    }

    public function destroyAll(Request $request)
    {
        $request->validate(['confirm' => ['required','in:ELIMINAR']]);
        Shift::truncate();
        return back()->with('success', 'Todos los servicios han sido eliminados.');
    }

    // ── Factory Reset ──────────────────────────────────────────────

    public function resetRequest(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();

        if (!$admin->email) {
            return back()->withErrors(['reset' => 'Tu cuenta de administrador no tiene email configurado. Añade un email en Gestión de Usuarios primero.']);
        }

        $this->otp->generate($admin, 'reset');

        return back()->with('reset_code_sent', true)
                     ->with('success', 'Se envió un código de verificación a ' . $admin->email . '. Expira en 10 minutos.');
    }

    public function resetConfirm(Request $request)
    {
        $request->validate([
            'code' => ['required','string','size:6'],
        ]);

        /** @var User $admin */
        $admin = Auth::user();

        if (!$this->otp->verify($admin, $request->code)) {
            return back()->withErrors(['reset' => 'Código incorrecto o expirado.']);
        }

        // Wipe everything except the protected admin (order matters for FK constraints)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Shift::truncate();
        Resource::truncate();
        User::where('is_protected', false)->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        return back()->with('success', 'Sistema restablecido. Todos los datos han sido eliminados excepto tu cuenta de administrador.');
    }
}