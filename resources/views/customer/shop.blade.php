<x-customer-layout title="Browse Products">
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold">Browse Products</h1>
            <p class="text-sm text-gray-500">Showing {{ $products->count() }} of {{ $total }} products</p>
        </div>

        {{-- Category pills + sort --}}
        <div class="flex items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'limit' => null]) }}"
                   class="px-4 py-1.5 rounded-full border {{ ! request('category') ? 'bg-brand text-white border-brand' : 'bg-white' }}">All</a>
                @foreach ($categories as $c)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $c->id, 'limit' => null]) }}"
                       class="px-4 py-1.5 rounded-full border {{ request('category') == $c->id ? 'bg-brand text-white border-brand' : 'bg-white' }}">{{ $c->name }}</a>
                @endforeach
            </div>

            <form method="GET">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <select name="sort" onchange="this.form.submit()" class="border rounded-lg px-3 py-1.5 text-sm bg-white">
                    <option value="">Sort: Newest</option>
                    <option value="price_low"  @selected(request('sort') === 'price_low')>Price: Low to high</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>Price: High to low</option>
                    <option value="name"       @selected(request('sort') === 'name')>Name: A to Z</option>
                </select>
            </form>
        </div>

        {{-- Product grid --}}
        <div class="grid grid-cols-4 gap-5">
            @forelse ($products as $p)
                <div class="bg-white rounded-xl border border-black/5 overflow-hidden flex flex-col">

                    {{-- Image: fixed box, picture can never spill out --}}
                    <div class="relative h-40 w-full bg-white overflow-hidden shrink-0 grid place-items-center text-4xl">
                        @if ($p->image_path)
                            <img src="{{ asset('storage/'.$p->image_path) }}" alt="{{ $p->name }}"
                                 class="absolute inset-0 w-full h-full object-contain p-2">
                        @else
                            📦
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="relative bg-white p-4 flex flex-col flex-1">
                        <div class="text-xs text-gray-500">{{ $p->category->name ?? 'Uncategorized' }}</div>
                        <div class="font-semibold">{{ $p->name }}</div>
                        @if ($p->stock > 0 && $p->stock <= $p->reorder_level)
                            <div class="text-xs text-amber-700">Only {{ $p->stock }} left</div>
                        @endif

                        <div class="flex items-center justify-between mt-auto pt-3">
                            <span class="font-bold">₱ {{ number_format($p->price, 2) }}</span>

                            @if ($p->stock > 0)
                                <form method="POST" action="{{ route('customer.cart.store') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <button class="bg-brand hover:bg-brand-dark text-white text-xs font-medium px-3 py-1.5 rounded-lg">+ Add to cart</button>
                                </form>
                            @else
                                <span class="text-xs px-3 py-1.5 rounded-lg bg-gray-100 text-gray-500">Out of stock</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 bg-white rounded-xl border border-black/5 p-10 text-center text-gray-500">
                    No products found.
                </div>
            @endforelse
        </div>

        @if ($total > $products->count())
            <div class="text-center">
                <a href="{{ request()->fullUrlWithQuery(['limit' => $limit + 8]) }}"
                   class="inline-block bg-white border rounded-lg px-5 py-2 text-sm font-medium">Load more products</a>
            </div>
        @endif
    </div>
</x-customer-layout>