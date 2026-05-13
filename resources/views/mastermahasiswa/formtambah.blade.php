@extends('mastermahasiswa.master')
@section('title', "Tambah Data Mahasiswa")
@section ('content')

<div class="row p-5">
    <div class="col-lg-12">
        <h1 class="page-header">Tambah Mahasiswa</h1>
        <form action="{{url('insertmhs')}}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label class="mb-2" for="txtnim">NIM</label>
                <input type="text" name="txtnim" id="txtnim" class="form-control" placeholder="Masukkan Nim">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtnama">Nama</label>
                <input type="text" name="txtnama" id="txtnama" class="form-control" placeholder="Masukkan Nama">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtjurusan">Jurusan</label>
                <select name="txtjurusan" id="txtjurusan" class="form-control" class="form-control">
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtalamat">Alamat</label>
                <textarea name="txtalamat" id="txtalamat" class="form-control" title="alamat" rows="4" placeholder="Masukkan Alamat"></textarea>
            </div>

            <input type="submit" value="Kirim" class="btn btn-primary">

        </form>
    </div>
</div>
@endsection