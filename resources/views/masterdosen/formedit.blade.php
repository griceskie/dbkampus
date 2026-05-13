@extends('masterdosen.master')
@section('title', "Edit Data Dosen")
@section ('content')

<div class="row p-5">
    <div class="col-lg-12">
        <h1 class="page-header">Edit Data Dosen</h1>
        @foreach($datadosen as $p)
        <form action="{{url('updatedosen')}}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label class="mb-2" for="txtnidn">NIDN</label>
                <input type="text" name="txtnidn" id="txtnidn" class="form-control" placeholder="Masukkan NIDN" value="{{ $p->nidn}}">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtnama">Nama</label>
                <input type="text" name="txtnama" id="txtnama" class="form-control" placeholder="Masukkan Nama" value="{{ $p->nama}}">
            </div>

            <div class="form-group mb-3">
                <label class="mb-2" for="txtprodi">Prodi</label>
                <select name="txtprodi" id="txtprodi" class="form-control" class="form-control" value="{{ $p->prodi}}">
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                </select>
            </div>

            <input type="submit" value="Edit" class="btn btn-primary">

        </form>
        @endforeach
    </div>
</div>
@endsection
