@extends('layouts.lte.main')
@section('content')

<style>
    .card-fixed {
        max-width: 900px;
        width: 100%;
        margin: 20px auto ;
        padding: 25px ;
    }
</style>

<div class="card card-fixed">
    <h2 style="color:#0b3d91;margin-bottom:15px;">Tambah Penjualan</h2>

    @if(session('success'))
        <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:10px;border-radius:6px;margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:10px;">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fdecea;border:1px solid #f5c2c2;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:10px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('superadmin.penjualan.store') }}" id="penjualanForm">
        @csrf

        {{-- Margin Penjualan --}}
        @if($selectedMargin)
            <p style="margin-bottom:10px;"><strong>Margin Aktif:</strong> {{ $selectedMargin->persen }}%</p>
            <input type="hidden" name="idmargin_penjualan" value="{{ $selectedMargin->idmargin_penjualan }}">
        @else
            <p style="margin-bottom:10px;">Tidak ada margin penjualan aktif.</p>
        @endif

        <h5 style="margin-top:15px;margin-bottom:10px;">Pilih Barang</h5>
        <div id="barangContainer"></div>

        <button type="button" style="margin-top:10px;margin-bottom:15px;background:#0b3d91;color:white;border:none;padding:10px 18px;border-radius:6px;cursor:pointer;"
                onclick="addBarangItem()">+ Tambah Barang</button>

        {{-- Total --}}
        <div class="summary" style="text-align:right;font-weight:600;margin-top:15px;">
            <div>Subtotal: <span id="display_subtotal">Rp 0</span></div>
            <div>PPN (10%): <span id="display_ppn">Rp 0</span></div>
            <div>Total: <span id="display_total">Rp 0</span></div>
        </div>

        <div class="actions" style="display:flex;justify-content:space-between;margin-top:20px;">
            <a href="{{ route('superadmin.penjualan.index') }}"
               style="background:#0b3d91;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;text-align:center;">Kembali</a>
            <button type="submit" 
                    @if(!$selectedMargin) disabled @endif
                    style="background:#0b3d91;color:white;padding:10px 20px;border-radius:6px;border:none;cursor:pointer;">Proses Penjualan</button>
        </div>
    </form>
</div>

<script>
let itemCount = 0;
const marginPersen = {{ $selectedMargin ? $selectedMargin->persen : 0 }};

// Fungsi tambah barang
function addBarangItem() {
    const container = document.getElementById('barangContainer');
    const html = `
    <div class="barang-item" data-index="${itemCount}" style="border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:10px;">
        <select name="details[${itemCount}][idbarang]" required onchange="updateHargaBeli(this, ${itemCount})" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:8px;">
            <option value="">-- Pilih Barang --</option>
            @foreach($barang as $b)
            <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}" data-stok="{{ $b->stok_tersedia }}">
                {{ $b->nama }} ({{ $b->nama_satuan }}) - Stok: {{ $b->stok_tersedia }}
            </option>
            @endforeach
        </select>
        <input type="number" name="details[${itemCount}][harga_beli]" id="harga_beli_${itemCount}" readonly required 
               style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:8px;" placeholder="Harga Beli">
        <input type="number" name="details[${itemCount}][jumlah]" id="jumlah_${itemCount}" min="1" value="1" required  onchange="calculateTotal()"
               style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:8px;" placeholder="Jumlah">
        <input type="number" name="details[${itemCount}][harga_jual]" id="harga_jual_${itemCount}" readonly
               style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:8px;" placeholder="Harga Jual">
        <button type="button" onclick="removeBarangItem(this)"
                style="background:#e53935;color:white;padding:6px 12px;border-radius:6px;border:none;cursor:pointer;">Hapus</button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
}

function reindexItems() {
    let items = document.querySelectorAll('.barang-item');
    itemCount = 0;

    items.forEach(item => {
        item.dataset.index = itemCount;

        item.querySelector('select').name = `details[${itemCount}][idbarang]`;

        item.querySelector('[id^="harga_beli_"]').id = `harga_beli_${itemCount}`;
        item.querySelector('[name^="details"][name*="harga_beli"]').name = `details[${itemCount}][harga_beli]`;

        item.querySelector('[id^="jumlah_"]').id = `jumlah_${itemCount}`;
        item.querySelector('[name^="details"][name*="jumlah"]').name = `details[${itemCount}][jumlah]`;

        item.querySelector('[id^="harga_jual_"]').id = `harga_jual_${itemCount}`;
        item.querySelector('[name^="details"][name*="harga_jual"]').name = `details[${itemCount}][harga_jual]`;

        itemCount++;
    });
}


// Fungsi hapus barang
function removeBarangItem(btn) {
    btn.closest('.barang-item').remove();
    reindexItems();
    calculateTotal();
}


// Fungsi update harga beli + harga jual
function updateHargaBeli(select, index) {
    const opt = select.options[select.selectedIndex];
    const harga = parseFloat(opt.dataset.harga || 0);
    const stok = parseInt(opt.dataset.stok || 0);

    document.getElementById(`harga_beli_${index}`).value = harga;
    const inputJumlah = document.getElementById(`jumlah_${index}`);
    // ✅ HAPUS MAX, VALIDASI MANUAL
    inputJumlah.removeAttribute('max');
    inputJumlah.setAttribute('data-stok', stok);
    
    inputJumlah.oninvalid = function(e) {
        e.preventDefault();
        const stokMax = this.getAttribute('data-stok');
        this.setCustomValidity(`Stok tidak mencukupi! Maksimal: ${stokMax}`);
    };
    
    inputJumlah.oninput = function(e) {
        const nilai = parseInt(this.value);
        const stokMax = parseInt(this.getAttribute('data-stok'));
        if (nilai > stokMax) {
            this.setCustomValidity(`Stok tidak mencukupi! Maksimal: ${stokMax}`);
        } else {
            this.setCustomValidity('');
        }
    };


    const hargaJual = harga + (harga * marginPersen / 100);
    document.getElementById(`harga_jual_${index}`).value = Math.round(hargaJual);

    calculateTotal();
}

// Hitung subtotal, ppn, total
function calculateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.barang-item').forEach(item => {
        const idx = item.dataset.index;
        const hargaJual = parseFloat(document.getElementById(`harga_jual_${idx}`).value) || 0;
        const jumlah = parseFloat(document.getElementById(`jumlah_${idx}`).value) || 0;
        subtotal += hargaJual * jumlah;
    });

    const ppn = subtotal * 0.10;
    const total = subtotal + ppn;

    document.getElementById('display_subtotal').textContent = formatRupiah(subtotal);
    document.getElementById('display_ppn').textContent = formatRupiah(ppn);
    document.getElementById('display_total').textContent = formatRupiah(total);
}

// Format ke Rupiah
function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Tambahkan 1 item awal
addBarangItem();
</script>

@endsection
