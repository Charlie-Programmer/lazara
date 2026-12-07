<x-panel-layout title="Staff">
    <x-slot:actions>
        <button type="button" x-data @click="$dispatch('add-staff')"
                class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">+ Add Staff</button>
    </x-slot:actions>

    <div x-data="{ open: @json($errors->any()) }" @add-staff.window="open = true" class="space-y-6">

        @if (session('status'))
            <div class="bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif

        <div class="grid grid-cols-3 gap-4">
            <x-stat-card label="Total Staff" :value="$total" />
            <x-stat-card label="Active" :value="$active" />
            <x-stat-card label="Inactive" :value="$inactive" />
        </div>

        <div class="bg-white rounded-xl border border-black/5 p-5">
            <form method="GET" class="flex gap-3 mb-4">
                <input name="search" value="{{ request('search') }}" placeholder="Search staff by name or email..."
                       class="border rounded-lg px-3 py-2 text-sm w-72">
                <select name="status" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </form>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Name</th><th class="text-left p-3">Email</th>
                        <th class="text-left p-3">Phone</th><th class="text-left p-3">Status</th>
                        <th class="text-left p-3">Last Active</th><th class="text-left p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($staff as $s)
                    <tr class="border-t">
                        <td class="p-3 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-brand-soft text-brand grid place-items-center text-xs font-semibold">
                                {{ strtoupper(substr($s->first_name, 0, 1) . substr($s->last_name, 0, 1)) }}
                            </div>
                            {{ $s->name }}
                        </td>
                        <td class="p-3">{{ $s->email }}</td>
                        <td class="p-3">{{ $s->phone ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $s->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                {{ $s->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="p-3">{{ $s->last_active_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="p-3 flex items-center gap-3">
                            <a href="{{ route('admin.staff.edit', $s) }}" class="border rounded-lg px-2 py-1 text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.staff.toggle', $s) }}">
                                @csrf @method('PATCH')
                                <button class="text-brand text-xs font-medium">{{ $s->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">No staff accounts yet.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $staff->firstItem() ?? 0 }}-{{ $staff->lastItem() ?? 0 }} of {{ $staff->total() }} staff</span>
                {{ $staff->links() }}
            </div>
        </div>

        {{-- Add Staff popup --}}
        <div x-show="open" x-cloak @click.self="open = false" @keydown.escape.window="open = false"
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <form method="POST" action="{{ route('admin.staff.store') }}" class="bg-white rounded-xl p-6 w-[30rem] shadow-xl">
                @csrf
                <h3 class="font-semibold text-lg">Add Staff</h3>
                <p class="text-sm text-gray-500">Create a staff account. They'll log in with the email and temporary password below.</p>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-800 text-xs px-3 py-2 rounded-lg mt-3">
                        @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
                    <div><label class="text-xs text-gray-500">First Name</label>
                        <input name="first_name" value="{{ old('first_name') }}" placeholder="First name" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div><label class="text-xs text-gray-500">Last Name</label>
                        <input name="last_name" value="{{ old('last_name') }}" placeholder="Last name" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div class="col-span-2"><label class="text-xs text-gray-500">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div><label class="text-xs text-gray-500">Phone Number</label>
                        <input name="phone" value="{{ old('phone') }}" placeholder="Phone Number" class="w-full border rounded-lg px-3 py-2"></div>
                    <div><label class="text-xs text-gray-500">Password</label>
                        <input type="text" name="password" placeholder="At least 8 characters" required class="w-full border rounded-lg px-3 py-2"></div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">✓ Create Staff Account</button>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>