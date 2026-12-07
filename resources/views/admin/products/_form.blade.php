@php $input = 'w-full border rounded-lg px-3 py-2 text-sm'; @endphp

@if ($errors->any())
    <div class="col-span-3 bg-red-50 text-red-800 text-sm px-4 py-3 rounded-lg">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

{{-- LEFT: product information --}}
<div class="col-span-2 bg-white rounded-xl border border-black/5 p-6 space-y-4">
    <h2 class="font-semibold">Product Information</h2>

    <div>
        <label class="text-xs text-gray-500">Product Name</label>
        <input name="name" value="{{ old('name', $product?->name) }}" placeholder="Enter product name" class="{{ $input }}">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-xs text-gray-500">SKU / Barcode</label>
            <input name="sku" value="{{ old('sku', $product?->sku) }}" placeholder="SKU-0000" class="{{ $input }}">
        </div>
        <div>
            <label class="text-xs text-gray-500">Category</label>
            <select name="category_id" class="{{ $input }}">
                <option value="">Select category</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product?->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-xs text-gray-500">Price (₱)</label>
            <input name="price" type="number" step="0.01" value="{{ old('price', $product?->price) }}" placeholder="0.00" class="{{ $input }}">
        </div>
        <div>
            <label class="text-xs text-gray-500">Cost (₱)</label>
            <input name="cost" type="number" step="0.01" value="{{ old('cost', $product?->cost) }}" placeholder="0.00" class="{{ $input }}">
        </div>
    </div>

    <div>
        <label class="text-xs text-gray-500">Description</label>
        <textarea name="description" rows="3" placeholder="Short description (optional)" class="{{ $input }}">{{ old('description', $product?->description) }}</textarea>
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
        Visible in the shop
    </label>
</div>

{{-- RIGHT: image + stock --}}
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-black/5 p-6">
        <h2 class="font-semibold mb-3">Product Image</h2>
        @if ($product?->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-32 object-cover rounded-lg mb-3">
        @endif
        <label class="block border-2 border-dashed border-brand/40 rounded-lg p-6 text-center cursor-pointer">
            <span class="text-brand text-sm">Click to upload</span>
            <span class="text-sm text-gray-500"> or drag and drop</span>
            <div class="text-xs text-gray-400 mt-1">PNG or JPG, up to 2 MB</div>
            <input type="file" name="image" accept="image/png,image/jpeg" class="hidden"
                   onchange="this.closest('label').querySelector('div').textContent = this.files[0].name">
        </label>
    </div>

    <div class="bg-white rounded-xl border border-black/5 p-6">
        <h2 class="font-semibold mb-3">Stock</h2>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs text-gray-500">Initial Stock</label>
                <input name="stock" type="number" min="0"
                       value="{{ old('stock', $product?->stock ?? 0) }}"
                       @disabled($product) class="{{ $input }} disabled:bg-gray-100">
            </div>
            <div>
                <label class="text-xs text-gray-500">Reorder At</label>
                <input name="reorder_level" type="number" min="0"
                       value="{{ old('reorder_level', $product?->reorder_level ?? 10) }}" class="{{ $input }}">
            </div>
        </div>
        @if ($product)
            <p class="text-xs text-gray-400 mt-2">Change stock from the Inventory page (Stock In).</p>
        @endif
    </div>
</div>