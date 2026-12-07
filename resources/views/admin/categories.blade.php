<x-panel-layout title="Categories" subtitle="Organize your products into groups.">
    <x-slot:actions>
        <button type="button" x-data @click="$dispatch('add-category')"
                class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">+ Add Category</button>
    </x-slot:actions>

    <div x-data="{ mode: null, name: '', action: '' }"
         @add-category.window="mode = 'add'; name = ''; action = '{{ route('admin.categories.store') }}'"
         class="space-y-4 max-w-3xl mx-auto">

        @if (session('status'))
            <div class="bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-50 text-red-800 text-sm px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl border border-black/5 p-5">
            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Category</th>
                        <th class="text-left p-3">Products</th>
                        <th class="text-left p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($categories as $c)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $c->name }}</td>
                        <td class="p-3">{{ $c->products_count }}</td>
                        <td class="p-3 space-x-2">
                            <button type="button"
                                    @click="mode = 'rename'; name = @js($c->name); action = @js(route('admin.categories.update', $c))"
                                    class="border rounded-lg px-2 py-1 text-xs">Rename</button>
                            <button type="button"
                                    @click="mode = 'delete'; name = @js($c->name); action = @js(route('admin.categories.destroy', $c))"
                                    class="border border-red-200 text-brand rounded-lg px-2 py-1 text-xs">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-6 text-center text-gray-500">No categories yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Add / Rename popup --}}
        <div x-show="mode === 'add' || mode === 'rename'" x-cloak @click.self="mode = null" @keydown.escape.window="mode = null"
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <form method="POST" :action="action" class="bg-white rounded-xl p-6 w-96 shadow-xl">
                @csrf
                <template x-if="mode === 'rename'"><input type="hidden" name="_method" value="PUT"></template>

                <h3 class="font-semibold text-lg" x-text="mode === 'add' ? 'Add category' : 'Rename category'"></h3>
                <div class="mt-4">
                    <label class="text-xs text-gray-500">Category name</label>
                    <input name="name" x-model="name" required maxlength="100" placeholder="e.g. Frozen Foods"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="mode = null" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg" x-text="mode === 'add' ? 'Add' : 'Save'"></button>
                </div>
            </form>
        </div>

        {{-- Delete popup --}}
        <div x-show="mode === 'delete'" x-cloak @click.self="mode = null" @keydown.escape.window="mode = null"
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                <h3 class="font-semibold text-lg">Delete this category?</h3>
                <p class="text-sm text-gray-500 mt-1">"<span x-text="name"></span>" will be removed. This can't be undone.</p>
                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="mode = null" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <form method="POST" :action="action">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 text-sm bg-brand-dark text-white rounded-lg">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-panel-layout>