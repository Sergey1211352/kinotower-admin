<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('gender')->orderByDesc('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $genders = Gender::orderBy('id')->get();

        return view('admin.users.create', compact('genders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'max:150'],
            'birthday' => ['nullable', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
            'email' => ['required', 'email', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Пользователь добавлен.');
    }

    public function edit(User $user): View
    {
        $genders = Gender::orderBy('id')->get();

        return view('admin.users.edit', compact('user', 'genders'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'max:150'],
            'birthday' => ['nullable', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
            'email' => ['required', 'email', 'max:50'],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Пользователь обновлён.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён.');
    }
}