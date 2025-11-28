@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Vendor</h3>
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

                <form method="GET" action="{{ route('superadmin.vendor.index') }}">
                    <h4>Status</h4>
                    <select name="status" onchange="this.form.submit()">
                        <option value="">Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                    </select>
                </form>
                <br>

        <div class="table-box">
            <a href = "{{ route('superadmin.vendor.create') }}"  method="POST" class="btn btn-primary">+ Tambah Vendor</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vendor as $v)
                    <tr>
                        <td>{{ $v->{'NOMOR VENDOR'} }}</td>
                        <td>{{ $v->{'NAMA VENDOR'} }}</td>  
                        <td>{{ $v->{'STATUS'} == 1 ? 'Aktif' : 'Nonaktif'}}</td>
                        <td>
                            <a href="{{ route('superadmin.vendor.edit', $v->{'NOMOR VENDOR'}) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('superadmin.vendor.destroy', $v->{'NOMOR VENDOR'}) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus vendor ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr> 
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection