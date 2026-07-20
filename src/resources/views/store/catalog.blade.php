@extends('store.layout', ['title' => 'Catalog Parfum'])

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Catalog Parfum</h2>
                <p>Pilih parfum berdasarkan aroma, ukuran, dan harga yang sesuai.</p>
            </div>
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
                             Str::limit($product->description, 100) 
                        </p>

                        <div class="price-row">
                            <div>
                                <div class="price">
                                    @if ($variant)
                                        Rp  number_format($variant->price, 0, ',', '.') 
                                    @else
                                        Harga belum tersedia
                                    @endif
                                </div>

                                @if ($variant)
                                    <small style="color: var(--muted);">
                                        Mulai dari  $variant->size 
                                    </small>
                                @endif
                            </div>

                            <a href=" route('store.product.detail', $product) " class="btn btn-primary">
                                Lihat
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p>Produk belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection