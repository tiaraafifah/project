@extends('store.layout', ['title' => $product->name])

@section('content')
<section class="section">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-card">
                <div class="perfume-visual"></div>
            </div>

            <div>
                <span class="category-badge">
                     $product->category->name ?? 'Parfum' 
                </span>

                <h1 style="font-size: 48px; margin: 18px 0 12px;">
                     $product->name 
                </h1>

                <p style="color: var(--muted); line-height: 1.8;">
                     $product->description 
                </p>

                <div style="margin-top: 28px;">
                    <h3>Pilih Varian</h3>

                    <div style="display: grid; gap: 12px; margin-top: 12px;">
                        @foreach ($product->variants as $variant)
                            <div style="
                                background: var(--cream-soft);
                                border: 1px solid var(--border);
                                border-radius: 18px;
                                padding: 16px;
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                            ">
                                <div>
                                    <strong> $variant->size </strong>
                                    <div style="color: var(--muted); font-size: 14px;">
                                        Stok:  $variant->stock 
                                    </div>
                                </div>

                                <div class="price">
                                    Rp  number_format($variant->price, 0, ',', '.') 
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="margin-top: 28px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href=" route('store.checkout') " class="btn btn-primary">
                        Checkout
                    </a>

                    <a href=" route('store.catalog') " class="btn btn-outline">
                        Kembali ke Catalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection