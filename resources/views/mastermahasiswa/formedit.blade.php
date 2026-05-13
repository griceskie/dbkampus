@extends('mastermahasiswa.master')
@section('title', "Edit Data Mahasiswa")
@section ('content')

<div class="row p-5">
    <div class="col-lg-12">
        <h1 class="page-header">Edit Data Mahasiswa</h1>
        @foreach($datamhs as $p)
        <form action="{{url('updatemhs')}}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label class="mb-2" for="txtnim">NIM</label>
                <input type="text" name="txtnim" id="txtnim" class="form-control" placeholder="Masukkan Nim" value="{{ $p->nim}}">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtnama">Nama</label>
                <input type="text" name="txtnama" id="txtnama" class="form-control" placeholder="Masukkan Nama" value="{{ $p->nama}}">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtjurusan">Jurusan</label>
                <select name="txtjurusan" id="txtjurusan" class="form-control" class="form-control" value="{{ $p->jurusan}}">
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtalamat">Alamat</label>
                <textarea name="txtalamat" id="txtalamat" class="form-control" title="alamat" rows="4" placeholder="Masukkan Alamat" value="{{ $p->alamat}}" ></textarea>
            </div>

            <input type="submit" value="Edit" class="btn btn-primary">

        </form>
        @endforeach
    </div>
</div>
@endsection