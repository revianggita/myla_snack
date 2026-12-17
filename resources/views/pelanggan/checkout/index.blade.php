@extends('layouts.app')

@section('title', 'Checkout - Myla Snack')

@section('content')
<section class="py-5">
    <div class="container">

        <h2 class="section-title mb-4">Checkout Pesanan</h2>

        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali checkout kamu:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">

            {{-- Ringkasan Pesanan --}}
            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="mb-3">Informasi Pelanggan</h5>

                        <p><strong>Nama:</strong> {{ $pelanggan->nama }}</p>
                        <p><strong>Nomor Telepon:</strong> {{ $pelanggan->no_telepon }}</p>
                        <p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>

                        <hr>

                        <h5 class="mb-3">Daftar Produk</h5>

                        @foreach($keranjang as $item)
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                {{ $item['nama_produk'] }}
                                <br>
                                <small class="text-secondary">
                                    {{ $item['jumlah'] }} x
                                    Rp{{ number_format($item['harga'], 0, ',', '.') }}
                                </small>
                            </div>

                            <strong>
                                Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                            </strong>
                        </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Diskon Voucher</span>
                            <strong id="diskonTampilan">Rp0</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <h5>Total Pembayaran</h5>
                            <h5 style="color:#bd7657;" id="totalTampilan">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </h5>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Form Checkout --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <form action="{{ route('pelanggan.checkout.store') }}"
                            method="POST">

                            @csrf

                            <h5 class="mb-3">Informasi Pengambilan</h5>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Pengambilan</label>
                                <input type="date"
                                    name="tanggal_pengambilan"
                                    class="form-control"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('tanggal_pengambilan') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Waktu Pengambilan</label>
                                <input type="time"
                                    name="waktu_pengambilan"
                                    class="form-control"
                                    value="{{ old('waktu_pengambilan') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan Pesanan</label>
                                <textarea name="catatan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                            </div>

                            <hr>

                            {{-- Voucher --}}
                            <h5 class="mb-3">
                                <i class="bi bi-ticket-perforated me-2"></i>
                                Gunakan Voucher
                            </h5>

                            <div class="mb-3">
                                <label class="form-label">Pilih Voucher</label>

                                <select name="voucher_id"
                                    id="voucher_id"
                                    class="form-select">

                                    <option value=""
                                        data-diskon="0"
                                        data-minimal="0">
                                        Tidak menggunakan voucher
                                    </option>

                                    @foreach($voucherTersedia as $voucher)
                                    <option value="{{ $voucher->id }}"
                                        data-diskon="{{ $voucher->nominal_diskon }}"
                                        data-minimal="{{ $voucher->minimal_belanja }}"
                                        {{ old('voucher_id') == $voucher->id ? 'selected' : '' }}>

                                        {{ $voucher->kode_voucher }}
                                        - Diskon Rp{{ number_format($voucher->nominal_diskon, 0, ',', '.') }}
                                    </option>
                                    @endforeach

                                </select>

                                @if($voucherTersedia->isEmpty())
                                <small class="text-muted">
                                    Belum ada voucher yang tersedia.
                                </small>
                                @else
                                <small class="text-muted">
                                    Voucher dapat digunakan untuk belanja minimal Rp500.000.
                                </small>
                                @endif

                                @error('voucher_id')
                                <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <hr>

                            {{-- Jenis Pembayaran --}}
                            <h5 class="mb-3">Jenis Pembayaran</h5>

                            <div class="mb-3">
                                <label class="form-label">Pilih Jenis Pembayaran</label>

                                <select name="jenis_pembayaran"
                                    id="jenis_pembayaran"
                                    class="form-select"
                                    required>

                                    <option value="">-- Pilih --</option>

                                    <option value="dp"
                                        {{ old('jenis_pembayaran') == 'dp' ? 'selected' : '' }}>
                                        Bayar DP
                                    </option>

                                    <option value="lunas"
                                        {{ old('jenis_pembayaran') == 'lunas' ? 'selected' : '' }}>
                                        Bayar Lunas
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3" id="form_dp" style="display:none;">
                                <label class="form-label">Nominal DP (Rp)</label>

                                <input type="number"
                                    name="dp"
                                    id="input_dp"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('dp') }}"
                                    placeholder="Masukkan nominal DP">

                                @error('dp')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Metode Pembayaran --}}
                            <h5 class="mb-3 mt-4">Metode Pembayaran</h5>

                            <div class="mb-3">
                                <label class="form-label">Pilih Metode Pembayaran</label>

                                <select name="metode_pembayaran"
                                    class="form-select"
                                    required>

                                    <option value="">-- Pilih Metode --</option>

                                    <option value="qris"
                                        {{ old('metode_pembayaran') == 'qris' ? 'selected' : '' }}>
                                        QRIS
                                    </option>

                                    <option value="transfer"
                                        {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>
                                        Transfer Bank
                                    </option>

                                </select>
                            </div>

                            <button type="submit"
                                class="btn btn-main w-100">
                                <i class="bi bi-bag-check me-1"></i>
                                Konfirmasi Pesanan
                            </button>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const jenisPembayaran = document.getElementById('jenis_pembayaran');
        const formDp = document.getElementById('form_dp');
        const inputDp = document.getElementById('input_dp');

        const voucherSelect = document.getElementById('voucher_id');
        const diskonTampilan = document.getElementById('diskonTampilan');
        const totalTampilan = document.getElementById('totalTampilan');

       const subtotal = Number('{{ (float) $total }}');

        function formatRupiah(angka) {
            return 'Rp' + Math.round(angka).toLocaleString('id-ID');
        }

        function hitungTotal() {
            const option = voucherSelect.options[voucherSelect.selectedIndex];

            const diskon = Number(option.dataset.diskon || 0);
            const minimal = Number(option.dataset.minimal || 0);

            let diskonAktif = 0;

            if (diskon > 0 && subtotal >= minimal) {
                diskonAktif = Math.min(diskon, subtotal);
            }

            const totalAkhir = Math.max(0, subtotal - diskonAktif);

            diskonTampilan.textContent = formatRupiah(diskonAktif);
            totalTampilan.textContent = formatRupiah(totalAkhir);

            inputDp.max = Math.max(0, totalAkhir - 0.01);

            if (diskon > 0 && subtotal < minimal) {
                diskonTampilan.textContent = 'Belum memenuhi minimal belanja';
            }
        }

        function aturPembayaran() {
            const tampil = jenisPembayaran.value === 'dp';

            formDp.style.display = tampil ? 'block' : 'none';
            inputDp.required = tampil;

            if (!tampil) {
                inputDp.value = '';
            }
        }

        voucherSelect.addEventListener('change', hitungTotal);
        jenisPembayaran.addEventListener('change', aturPembayaran);

        hitungTotal();
        aturPembayaran();
    });
</script>

@endsection