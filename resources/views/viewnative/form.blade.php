@extends('viewnative.master')
@section('title', 'Form Native Laravel')
@section('content')
ini file form.blade.php

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header"> Halaman Form Native</h1>
        <form method="POST"action="{{url('formnative')}}">
            @csrf
            <div class="form-group">
                <label for="nama" class="col-form-label">
                    Nama: </label>
                    <input type="text" name="nama" size="20" value="" class="form-control" placeholder="masukkan nama"/>
                </label>
            </div>
            <div class="form-group">
                <label for="jeniskelamin" class="col-form-label">Jenis Kelamin: </label>
                <select name="jeniskelamin" class="form-select">
                    <option value="L">Laki Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="alamat" class="col-form-label">
                    Alamat: </label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3">
                    </textarea>
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection