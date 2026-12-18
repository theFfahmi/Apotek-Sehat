@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
<h4 class="mb-3">Transaksi Penjualan Obat</h4>
<form method="POST" action="{{ route('penjualan.store') }}" id="formKasir">
    @csrf
    <div class="row g-3">
        {{-- KIRI: pilih obat --}}
        <div class="col-lg-7">
            <div class="card"><div class="card-body">
                <input type="text" id="inpCari" class="form-control mb-2" placeholder="Cari obat... (Enter = tambah yang pertama)" autocomplete="off" autofocus>
                <div class="d-flex flex-wrap gap-1 mb-3" id="chipKategori">
                    <button type="button" class="btn btn-sm btn-primary" data-kat="">Semua</button>
                    @foreach($kategori as $k)
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-kat="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</button>
                    @endforeach
                </div>
                <div class="row g-2" id="gridObat" style="max-height:62vh;overflow-y:auto"></div>
            </div></div>
        </div>

        {{-- KANAN: daftar pembelian di atas, pembayaran di bawah --}}
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Daftar Pembelian</div>
                <div class="table-responsive"><table class="table mb-0 align-middle">
                    <thead><tr><th>Obat</th><th style="width:90px">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody id="cartBody"></tbody>
                </table></div>
            </div>

            <div class="card"><div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Pasien / Pelanggan (opsional)</label>
                    <select name="id_pelanggan" class="form-select">
                        <option value="">Umum</option>
                        @foreach($pelanggan as $c)
                            <option value="{{ $c->id_pelanggan }}" @selected(old('id_pelanggan') == $c->id_pelanggan)>{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-between fs-5 mb-3"><span>Total</span><strong id="lblTotal">Rp 0</strong></div>
                <div class="mb-3">
                    <label class="form-label">Uang Bayar (Rp)</label>
                    <input type="number" name="bayar" id="inpBayar" class="form-control" min="0" step="any" value="{{ old('bayar') }}" required>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bayar="pas">Uang pas</button>
                        @foreach([20000, 50000, 100000] as $n)
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bayar="{{ $n }}">{{ number_format($n, 0, ',', '.') }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="d-flex justify-content-between mb-3"><span>Kembalian</span><strong id="lblKembali">Rp 0</strong></div>
                <button class="btn btn-primary w-100" id="btnSimpan" disabled>Simpan Transaksi</button>
            </div></div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<style>
    .obat-btn{width:100%;height:100%;text-align:left;background:#fff;border:1px solid #e4e2da;border-radius:.6rem;padding:.55rem .7rem;transition:.12s}
    .obat-btn:hover{border-color:#0f766e;background:#f0faf8}
    .obat-btn:active{transform:scale(.98)}
    .obat-btn .nm{font-weight:600;font-size:.9rem;line-height:1.2}
    .obat-btn .hg{color:#0f766e;font-weight:600;font-size:.85rem}
</style>
<script>
    const produk = @json($produk->keyBy('id_produk'));
    const cart = {};   // id_produk -> jumlah
    const rp  = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const esc = t => String(t).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const cartBody   = document.getElementById('cartBody');
    const lblTotal   = document.getElementById('lblTotal');
    const lblKembali = document.getElementById('lblKembali');
    const inpBayar   = document.getElementById('inpBayar');
    const btnSimpan  = document.getElementById('btnSimpan');
    const inpCari    = document.getElementById('inpCari');
    const grid       = document.getElementById('gridObat');
    const semua      = Object.values(produk);
    let kategoriAktif = '';
    let tampilan = [];

    function total() {
        return Object.entries(cart).reduce((s, [id, q]) => s + Number(produk[id].harga) * q, 0);
    }

    /* ---------- panel kiri: tombol obat ---------- */
    function filter() {
        const kata = inpCari.value.toLowerCase().split(/\s+/).filter(Boolean);
        tampilan = semua.filter(p =>
            (!kategoriAktif || String(p.id_kategori) === kategoriAktif) &&
            kata.every(k => p.nama_produk.toLowerCase().includes(k)));
        const awal = p => kata.length && p.nama_produk.toLowerCase().startsWith(kata[0]) ? 0 : 1;
        tampilan.sort((a, b) => awal(a) - awal(b));
        grid.innerHTML = tampilan.length ? tampilan.map(p => {
            const sisa = p.stok - (cart[p.id_produk] || 0);
            return `<div class="col-6 col-md-4"><button type="button" class="obat-btn" data-pilih="${p.id_produk}" ${sisa <= 0 ? 'disabled style="opacity:.45"' : ''}>
                <div class="nm">${esc(p.nama_produk)}</div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <span class="hg">${rp(p.harga)}</span>
                    <span class="badge bg-${sisa <= 5 ? 'danger' : 'secondary'}">${sisa}</span>
                </div></button></div>`;
        }).join('') : '<div class="col-12 text-muted py-3 text-center">Obat tidak ditemukan / stok habis.</div>';
    }

    function tambah(id) {
        if (!id || !produk[id]) return;
        cart[id] = Math.min((cart[id] || 0) + 1, produk[id].stok);
        render();
    }

    grid.addEventListener('click', e => {
        const b = e.target.closest('[data-pilih]');
        if (b) tambah(b.dataset.pilih);
    });

    document.getElementById('chipKategori').addEventListener('click', e => {
        const b = e.target.closest('[data-kat]');
        if (!b) return;
        kategoriAktif = b.dataset.kat;
        document.querySelectorAll('#chipKategori button').forEach(x => {
            const on = x === b;
            x.classList.toggle('btn-primary', on);
            x.classList.toggle('btn-outline-secondary', !on);
        });
        filter();
    });

    inpCari.addEventListener('input', filter);
    inpCari.addEventListener('keydown', e => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const p = tampilan.find(x => x.stok - (cart[x.id_produk] || 0) > 0);
        if (p) { tambah(p.id_produk); inpCari.select(); }
    });

    /* ---------- panel kanan: keranjang & bayar ---------- */
    function render() {
        cartBody.innerHTML = '';
        let i = 0;
        for (const [id, qty] of Object.entries(cart)) {
            const p = produk[id];
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${esc(p.nama_produk)}<div class="small text-muted">${rp(p.harga)}</div>
                    <input type="hidden" name="items[${i}][id_produk]" value="${id}">
                    <input type="hidden" name="items[${i}][jumlah]" value="${qty}"></td>
                <td><input type="number" class="form-control form-control-sm" min="1" max="${p.stok}" value="${qty}" data-id="${id}"></td>
                <td class="text-end">${rp(p.harga * qty)}</td>
                <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-del="${id}">&times;</button></td>`;
            cartBody.appendChild(tr);
            i++;
        }
        if (i === 0) {
            cartBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Belum ada obat dipilih.</td></tr>';
        }
        hitung();
        filter();
    }

    function hitung() {
        const t = total();
        const bayar = Number(inpBayar.value || 0);
        lblTotal.textContent = rp(t);
        lblKembali.textContent = rp(Math.max(bayar - t, 0));
        btnSimpan.disabled = !(t > 0 && bayar >= t);
    }

    cartBody.addEventListener('change', e => {
        const id = e.target.dataset.id;
        if (!id) return;
        cart[id] = Math.min(Math.max(parseInt(e.target.value) || 1, 1), produk[id].stok);
        render();
    });

    cartBody.addEventListener('click', e => {
        const id = e.target.closest('[data-del]')?.dataset.del;
        if (!id) return;
        delete cart[id];
        render();
    });

    document.querySelectorAll('[data-bayar]').forEach(b => b.addEventListener('click', () => {
        inpBayar.value = b.dataset.bayar === 'pas' ? total() : b.dataset.bayar;
        hitung();
    }));

    inpBayar.addEventListener('input', hitung);
    render();
</script>
@endsection
