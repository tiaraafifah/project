@extends('store.layout', ['title' => 'Belle Fleur Parfum'])

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">Elegant Perfume Store</div>
            <h1>Find your signature scent.</h1>
            <p>
                Temukan parfum elegan dengan aroma floral, woody, citrus, fresh, dan fruity
                untuk menemani momen harianmu.
            </p>

            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href=" route('store.catalog') " class="btn btn-primary">
                    Lihat Katalog
                </a>
                <a href="#featured" class="btn btn-outline">
                    Produk Pilihan
                </a>
            </div>
        </div>

        <div class="hero-card">
            <div class="perfume-visual"></div>
        </div>
    </div>
</section>

<section class="section" id="featured">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Produk Pilihan</h2>
                <p>Parfum terbaik dengan aroma yang lembut dan berkelas.</p>
            </div>

            <a href=" route('store.catalog') " class="btn btn-outline">
                Semua Produk
            </a>
        </div>

        <div class="product-grid">
            @forelse ($products as $product)
                @php
                    $variant = $product->variants->first();
                @endphp

                <article class="product-card">
                    <div class="product-image">
                        <div class="product-bottle"></div>
                    </div>

                    <div class="product-content">
                        <span class="category-badge">
                             $product->category->name ?? 'Parfum' 
                        </span>

                        <h3> $product->name </h3>

                        <p>
                             Str::limit($product->description, 90) 
                        </p>

                        <div class="price-row">
                            <div class="price">
                                @if ($variant)
                                    Rp  number_format($variant->price, 0, ',', '.') 
                                @else
                                    Harga belum tersedia
                                @endif
                            </div>

                            <a href=" route('store.product.detail', $product) " class="btn btn-outline">
                                Detail
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada produk tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection