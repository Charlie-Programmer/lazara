<x-panel-layout title="Edit Product">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
          class="grid grid-cols-3 gap-6">
        @csrf @method('PUT')
        @include('admin.products._form', ['product' => $product])

        <div class="col-span-3 flex justify-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm border rounded-lg bg-white">Cancel</a>
            <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">✓ Save Changes</button>
        </div>
    </form>
</x-panel-layout>