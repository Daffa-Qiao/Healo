<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Audit\AuditLogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => $this->users()->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User;
        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => UserRole::User,
            'email_verified_at' => now(),
        ])->save();
        $audit->record($request->user(), 'admin.user.created', $user);

        return to_route('admin.users.index')->with('status', 'user_created');
    }

    public function edit(User $user): View
    {
        $user = $this->users()->whereKey($user->getKey())->firstOrFail();

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user, AuditLogService $audit): RedirectResponse
    {
        $user = $this->users()->whereKey($user->getKey())->firstOrFail();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();
        $audit->record($request->user(), 'admin.user.updated', $user);

        return to_route('admin.users.index')->with('status', 'user_updated');
    }

    public function destroy(Request $request, User $user, AuditLogService $audit): RedirectResponse
    {
        $user = $this->users()->whereKey($user->getKey())->firstOrFail();
        $audit->record($request->user(), 'admin.user.deleted', $user);
        $user->delete();

        return to_route('admin.users.index')->with('status', 'user_deleted');
    }

    private function users(): Builder
    {
        return User::query()->where('role', UserRole::User);
    }
}
