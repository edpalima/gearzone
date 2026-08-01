<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::query()->latest()->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'role' => ['required', 'in:admin,staff,customer'],
        ]);

        $user->update([
            'role' => $request->input('role'),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User role updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403);
        }

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
