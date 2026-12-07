<x-panel-layout title="Add Product">
    <div x-data="{ discard: false }">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
              class="grid grid-cols-3 gap-6">
            @csrf
            @include('admin.products._form', ['product' => null])

            <div class="col-span-3 flex justify-end gap-2">
                <button type="button" @click="discard = true" class="px-4 py-2 text-sm border rounded-lg bg-white">Cancel</button>
                <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">✓ Save Product</button>
            </div>
        </form>

        {{-- Discard changes popup --}}
        <div x-show="discard" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                <h3 class="font-semibold text-lg">Discard changes?</h3>
                <p class="text-sm text-gray-500 mt-1">The product details you entered won't be saved.</p>
                <div class="flex justify-end gap-2 mt-5">
                    <button @click="discard = false" class="px-4 py-2 text-sm border rounded-lg">Keep editing</button>
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm bg-brand-dark text-white rounded-lg">Discard</a>
                </div>
            </div>
        </div>

        {{-- Product saved popup --}}
        @if (session('saved'))
        <div x-data="{ show: true }" x-show="show" class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl text-center">
                <h3 class="font-semibold text-lg">Product saved</h3>
                <p class="text-sm text-gray-500 mt-1">"{{ session('saved') }}" was added to your products.</p>
                <div class="flex justify-center gap-2 mt-5">
                    <button @click="show = false" class="px-4 py-2 text-sm border rounded-lg">Add another</button>
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm bg-brand text-white rounded-lg">Go to Products</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-panel-layout>