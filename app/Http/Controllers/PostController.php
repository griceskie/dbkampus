<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function tampilform(){
        return view ("viewnative.form");
    }

    public function simpandatapost (Request $request){
        $nama = $request->get('nama');
        $jeniskelamin = $request->get('jeniskelamin');
        $alamat = $request->get('alamat');
        return 'Nama : '.$nama.
                '<br/> Jenis Kelamin: '.$jeniskelamin.
                '<br/> Alamat '.$alamat;
    }
}
