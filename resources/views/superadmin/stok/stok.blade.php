@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Stok</h3>
                </div>
            </div>


        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Kartu Stok</th>
                        <th>Nama Barang</th>
                        <th>Tanggal</th>
                        <th>Transaksi</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stok as $s)
                    <tr>
                        <td>{{ $s->idkartu_stok  }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->created_at }}</td>
                        <td>{{ $s->jenis_transaksi  }}</td>
                        <td>{{ $s->masuk  }}</td>
                        <td>{{ $s->keluar }}</td>
                        <td>{{ $s->stock}}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;">Belum ada data Stok</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection