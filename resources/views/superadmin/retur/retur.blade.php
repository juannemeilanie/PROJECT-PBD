@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Retur</h3>
                </div>
            </div>



        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Retur</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>ID Penerimaan</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($retur as $r)
                    <tr>
                        <td>{{ $r->{'NOMOR RETUR'} }}</td>
                        <td>{{ $r->{'NAMA USER'} }}</td>  
                        <td>{{ $r->{'TANGGAL'} }}</td>
                        <td>{{ $r->{'NOMOR PENERIMAAN'} }}</td>
                        <td>{{ $r->{'JUMLAH'} }}</td>
                        <td>{{ $r->{'ALASAN'} }}</td>
                    </tr> 
                    @endforeach
                    <tr><td colspan="6" style="text-align:center;">Belum ada data Retur</td></tr>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
@endsection