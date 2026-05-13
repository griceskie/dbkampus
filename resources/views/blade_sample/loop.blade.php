@extends('blade_sample.layout')
@section('title', 'index Looping')
@section('content')
    <h2>Ini adalah file loop.blade.php</h2>
    <p>Folder nya ada di resource/view/blade_sample</p>
    <p>Ini adalah isi utama dari halaman looping</p>
    @foreach ($siswa as $namasiswa)
        daftar nama siswa ke x adalah {{ $namasiswa }}
        <br>
    @endforeach
    @endsection