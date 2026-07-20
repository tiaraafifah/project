@extends('store.layout', ['title' => 'Checkout'])

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Checkout</h2>
                <p>Lengkapi data pesanan dan pengiriman parfum kamu.</p>
            </div>
        </div>

        <div class="form-card">
            <form>
                <div class="form-grid">
                    <div class="field">
                        <label>Nama Pelanggan</label>
                        <input type="text" placeholder="Contoh: Tiara">
                    </div>

                    <div class="field">
                        <label>Nomor WhatsApp</label>
                        <input type="text" placeholder="Contoh: 08123456789">
                    </div>

                    <div class="field full">
                        <label>Alamat Pengiriman</label>
                        <textarea placeholder="Masukkan alamat lengkap"></textarea>
                    </div>

                    <div class="field">
                        <label>Produk</label>
                        <select>
                            <option>Pilih produk</option>
                            <option>Rose Elegance Eau de Parfum - 30ml</option>
                            <option>Rose Elegance Eau de Parfum - 50ml</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Jumlah</label>
                        <input type="number" value="1" min="1">
                    </div>

                    <div class="field">
                        <label>Kurir</label>
                        <select>
                            <option>Pilih kurir</option>
                            <option>JNE Regular - Rp 15.000</option>
                            <option>SiCepat Regular - Rp 14.000</option>
                            <option>J&T Regular - Rp 13.000</option>
                            <option>AnterAja Regular - Rp 12.000</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Metode Pembayaran</label>
                        <select>
                            <option>Bank Transfer</option>
                            <option>E-Wallet</option>
                            <option>Credit Card</option>
                        </select>
                    </div>

                    <div class="field full">
                        <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 12px;">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection