@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Margin Penjualan</h3>
                </div>
            </div>

            
            @if(session('success'))
                <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:10px;border-radius:6px;margin-bottom:10px;">
                    {{ session('success') }}
                </div>
            @endif

                <!-- Error -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form method="GET" action="{{ route('superadmin.margin.index') }}">
                <h4>Status</h4>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>
        </div>

        <div class="table-box">
            <a href="{{ route('superadmin.margin.create') }}" class="btn btn-primary">+ Tambah Margin</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Margin</th>
                        <th>Nama User</th>
                        <th>Tanggal</th>
                        <th>Margin (%)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($margin as $m)
                    <tr>
                        <td>{{ $m->{'NOMOR MARGIN'} }}</td>
                        <td>{{ $m->{'NAMA USER'} }}</td>  
                        <td>{{ $m->{'TANGGAL'} }}</td>
                        <td>{{ $m->{'PERSEN'} }}</td>
                        <td>{{ $m->{'STATUS'} == 1 ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr> 
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection