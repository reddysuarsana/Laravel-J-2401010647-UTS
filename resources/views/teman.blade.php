@extends('layout.app')
@section('judulpage', 'Teman Page')
@section('konten')

<div class="container py-5">
    <h2 class="mb-4 text-center">DAFTAR STAFF</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table-custom align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>ID</th>
                            <th>NAMA</th>
                            <th>ACTION</th>
                            <th></th>
                            <!-- <th>Kota</th>
                            <th>WA</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $dta)
                        <tr>
                            <td class="text-center">{{ $dta['idbuku'] }}</td>
                            <td class="text-center">{{ $dta['namatamu'] }}</td>
                            <td class="text-center">
                                <a class="btn btn-warning btn-sm"
                                    href="{{ route('detailteman', $dta['idbuku']) }}">Detail</a>
                            <td>
                                <!-- <td class="text-center">{{ $dta['kota'] }}</td>
                            <td class="text-center">{{ $dta['wa'] }}</td> -->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection