@extends('mastermahasiswa.master')
@section('title', "Tampilkan Data Mahasiswa")
@section ('content')

    <h3>Data Mahasiswa</h3>
    <a href="formmhs"> Klik untuk Tambah Mahasiswa</a>
    <br/>
    <table border="1">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Alamat</th>
        </tr>
        @foreach($datamhs as $rowdata)
        <tr>
            <td>{{ $rowdata->nim }}</td>
            <td>{{ $rowdata->nama }}</td>
            <td>{{ $rowdata->jurusan }}</td>
            <td>{{ $rowdata->alamat }}</td>
            <td> <a href="editmhs/{{$rowdata->nim}}">Edit</a></td>
            <td> <a href="deletemhs/{{$rowdata->nim}}">Hapus</a></td>
        </tr>
        @endforeach
    </table>
    @endsection