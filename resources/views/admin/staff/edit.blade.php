<x-panel-layout title="Edit Staff" subtitle="{{ $staff->name }}">
    <div class="py-6">
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}"
              class="bg-white rounded-xl border border-black/5 p-8 w-full max-w-xl mx-auto space-y-5 text-sm">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-50 text-red-800 text-xs px-3 py-2 rounded-lg">
                    @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-500">First Name</label>
                    <input name="first_name" value="{{ old('first_name', $staff->first_name) }}"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>
                <div>
                    <label class="text-xs text-gray-500">Last Name</label>
                    <input name="last_name" value="{{ old('last_name', $staff->last_name) }}"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>
            </div>

            <div>
                <label class="text-xs text-gray-500">Email</label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}"
                       class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-xs text-gray-500">Phone Number</label>
                <input name="phone" value="{{ old('phone', $staff->phone) }}"
                       class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-xs text-gray-500">New Password (leave blank to keep the current one)</label>
                <input type="text" name="password" placeholder="At least 8 characters"
                       class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 border rounded-lg">Cancel</a>
                <button class="px-4 py-2 bg-brand text-white rounded-lg">✓ Save Changes</button>
            </div>
        </form>
    </div>
</x-panel-layout>