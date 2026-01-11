<!-- MENU -->
<section class="menu" id="menu">
    <div class="container">
        <h1 class="heading">our menu <span>popular menu</span></h1>

        <!-- Menu Tabs/Categories -->
        <div class="menu-tabs">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @if($categories->count() > 0)
                    @php $firstCategory = true; @endphp
                    @foreach($categories as $category)
                        <button class="tab-btn btn btn-outline-dark {{ $firstCategory ? 'active' : '' }}" 
                                data-category="{{ $category->category_id }}">
                            {{ $category->category_name }}
                        </button>
                        @php $firstCategory = false; @endphp
                    @endforeach
                @else
                    <p>Tidak ada kategori tersedia.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Container untuk menampilkan produk -->
    <div class="container mt-5">
        @if($categories->count() > 0)
            @php $firstCategory = true; @endphp
            @foreach($categories as $category)
                @php $displayStyle = $firstCategory ? 'block' : 'none'; @endphp
                <div class="box-container" data-category="{{ $category->category_id }}" 
                     style="display:{{ $displayStyle }};">
                    <div class="row g-4">
                        @php
                            $categoryProducts = $products->where('category_id', $category->category_id)->where('product_status', 1);
                        @endphp
                        
                        @if($categoryProducts->count() > 0)
                            @foreach($categoryProducts as $product)
                                @php
                                    $formattedPrice = 'Rp ' . number_format($product->product_price ?? 0, 0, ',', '.');
                                    $rating = $product->average_rating ?? 0;
                                    $variants = $product->variants ?? collect();
                                    $productImage = $product->product_image ?? 'no-image.png';
                                @endphp
                                <div class="col-lg-6">
                                    <div class="box">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('images/menu/' . $productImage) }}" 
                                                 alt="{{ $product->product_name ?? 'Product' }}" 
                                                 class="flex-shrink-0"
                                                 onerror='this.onerror=null;this.src="{{ asset('images/no-image.png') }}"'>
                                            <div class="content flex-grow-1 ms-3">
                                                <h3>{{ $product->product_name }}</h3>
                                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($product->product_description ?? ''), 150) }}...</p>
                                                @php
                                                    // tentukan harga tampil & variant default
                                                    $displayPrice = $product->product_price;
                                                    $defaultVariantId = '';
                                                    $defaultVariantName = '';
                                                    if ($variants->count() > 0) {
                                                        $firstVariant = $variants->first();
                                                        $displayPrice = $firstVariant->variant_price;
                                                        $defaultVariantId = $firstVariant->variant_id;
                                                        $defaultVariantName = $firstVariant->variant_name;
                                                    }
                                                @endphp
                                                <!-- Price badge -->
                                                <div class="price" aria-hidden="false">
                                                    <span class="currency">Rp</span>
                                                    <span class="price-number">{{ number_format($displayPrice, 0, ',', '.') }}</span>
                                                </div>

                                                @if($variants->count() > 0)
                                                    <div class="mb-2">
                                                        <select class="form-select variant-select" data-product-id="{{ $product->product_id }}">
                                                            @foreach($variants as $variant)
                                                                <option value="{{ $variant->variant_id }}" 
                                                                        data-price="{{ $variant->variant_price }}" 
                                                                        data-variant-name="{{ $variant->variant_name }}"
                                                                        {{ $loop->first ? 'selected' : '' }}>
                                                                    {{ $variant->variant_name }} - Rp {{ number_format($variant->variant_price, 0, ',', '.') }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endif

                                                <button class="btn btn-primary mt-3 add-to-cart"
                                                        data-product-id="{{ $product->product_id }}"
                                                        data-name="{{ $product->product_name }}"
                                                        data-price="{{ $displayPrice }}"
                                                        data-image="{{ $productImage }}"
                                                        @if($defaultVariantId !== '') 
                                                        data-variant-id="{{ $defaultVariantId }}" 
                                                        data-variant-name="{{ $defaultVariantName }}"
                                                        @endif>
                                                    Tambah ke Cart
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <p>Tidak ada produk dalam kategori ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
                @php $firstCategory = false; @endphp
            @endforeach
        @endif
    </div>
</section>