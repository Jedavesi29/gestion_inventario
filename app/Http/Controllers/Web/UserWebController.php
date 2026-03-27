<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserWebController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::query()->create($request->safe()->only([
            'name',
            'email',
            'password',
            'role',
        ]));

        return redirect()->route('web.users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $payload = $request->safe()->only(['name', 'email', 'role']);

        if ($request->filled('password')) {
            $payload['password'] = $request->string('password')->value();
        }

        $user->update($payload);

        return redirect()->route('web.users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->getKey() === Auth::id()) {
            return back()->withErrors(['user' => 'No puedes eliminar tu propio usuario.']);
        }

        $user->delete();

        return redirect()->route('web.users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
