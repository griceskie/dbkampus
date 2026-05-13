@extends('masterdosen.master')
@section('title', "Tampilkan Data Dosen")
@section ('content')

    <h3>Data Dosen</h3>
    <a href="formdosen"> Klik untuk Tambah Dosen</a>
    <br/>
    <table border="1">
        <tr>
            <th>NIDN</th>
            <th>Nama</th>
            <th>Prodi</th>
        </tr>
        @foreach($datadosen as $rowdata)
        <tr>
            <td>{{ $rowdata->nidn }}</td>
            <td>{{ $rowdata->nama }}</td>
            <td>{{ $rowdata->prodi }}</td>
            <td> <a href="editdosen/{{$rowdata->nidn}}">Edit</a></td>
            <td> <a href="deletedosen/{{$rowdata->nidn}}">Hapus</a></td>
        </tr>
        @endforeach
    </table>
    @endsection
