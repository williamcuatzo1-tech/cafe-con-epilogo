<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('rol');

        $users = User::withCount(['orders', 'exchanges'])
            ->when($role, fn ($query) => $query->where('role', $role))
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'cliente'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|in:cliente,admin',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $data['email'] = strtolower($data['email']);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|in:cliente,admin',
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if ((int) $user->id === (int) auth()->id() && $data['role'] !== 'admin') {
            return back()->withInput()->with('error', 'No puedes quitarte a ti mismo el rol de administrador.');
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $data['email'] = strtolower($data['email']);

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde aquí.');
        }

        if ($user->orders()->exists() || $user->exchanges()->exists()) {
            return back()->with('error', 'Este usuario tiene pedidos o intercambios registrados; no se puede eliminar.');
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado.');
    }
}