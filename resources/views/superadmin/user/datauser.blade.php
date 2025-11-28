@extends('layouts.lte.main')

@section('content')

    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data User</h3>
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
        <div class="table-box">
            
            <a href="{{ route('superadmin.user.create') }}" class="btn btn-primary">+ Tambah User</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID User</th>
                        <th>Nama</th>
                        <th>Nama Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->{'NOMOR USER'} }}</td>
                        <td>{{ $u->{'NAMA USER'} }}</td>  
                        <td>{{ $u->{'NAMA ROLE'} }}</td>
                    </tr> 
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection