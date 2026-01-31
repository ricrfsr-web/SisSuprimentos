<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
// use App\Models\Profile;  // Removed - Profile system deprecated
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', User::class);
        return view('admin.users.index');
    }

    public function create()
    {
        $this->authorize('create', User::class);
        // Profiles system removed - use Filament for user management
        return redirect()->route('admin.users.index')->with('info', 'Use Filament panel to create users');
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        // Profile system removed - use Filament
        return redirect()->route('admin.users.index')->with('info', 'Use Filament panel to create users');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        // Profile system removed - use Filament
        return redirect()->route('admin.users.index')->with('info', 'Use Filament panel to edit users');
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string',
            'cpf' => 'nullable|string|max:255',
            'siape' => 'nullable|string|max:255',
            'lotacao' => 'nullable|string|max:255',
            'lotacao_local' => 'nullable|string|max:255',
            'lotacao_macro' => 'nullable|string|max:255',
        ]);

        $data = [
            'name' => $validated['full_name'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'cpf' => $validated['cpf'] ?? null,
            'siape' => $validated['siape'] ?? null,
            'lotacao' => $validated['lotacao'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);
        $user->refresh();

        return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        if ($user->isLastAdmin()) {
            return back()->with('error', 'Não é possível excluir o único administrador do sistema.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Usuário excluído com sucesso.');
    }
}
