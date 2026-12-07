<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staff = User::where('role', 'staff')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($q) =>
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('first_name')
            ->paginate(5)
            ->withQueryString();

        return view('admin.staff.index', [
            'staff'    => $staff,
            'total'    => User::where('role', 'staff')->count(),
            'active'   => User::where('role', 'staff')->where('is_active', true)->count(),
            'inactive' => User::where('role', 'staff')->where('is_active', false)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'password'   => ['required', 'string', 'min:8'],
        ]);

        // username from the email: jane.doe@x.com becomes janedoe (then janedoe1 if taken)
        $base = Str::slug(Str::before($data['email'], '@'), '');
        $username = $base;
        $n = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $n++;
        }

        User::create($data + [
            'username'  => $username,
            'role'      => 'staff',      // admins create staff only here
            'is_active' => true,
        ]);                               // the model's "hashed" cast hashes the password

        return redirect()->route('admin.staff.index')
            ->with('status', "Staff account created. They can log in with {$data['email']}.");
    }

    public function edit(User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        return view('admin.staff.edit', ['staff' => $staff]);
    }

    public function update(Request $request, User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'phone'      => ['nullable', 'string', 'max:20'],
            'password'   => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);   // blank = keep the current password
        }

        $staff->update($data);

        return redirect()->route('admin.staff.index')->with('status', "{$staff->name} updated.");
    }

    public function toggle(User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        $staff->update(['is_active' => ! $staff->is_active]);

        return back()->with('status', $staff->name . ($staff->is_active ? ' activated.' : ' deactivated.'));
    }
}