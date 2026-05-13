<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;

class MasterMahasiswaController extends Controller
{
    
    public function tampilData(){

        $varmhs= DB::table('mahasiswa')->get();
        return view("mastermahasiswa.tampildata",['datamhs'=> $varmhs]);
    }

    public function tampilFormTambah(){
        return view("mastermahasiswa.formtambah");
    }

    public function tampilFormEdit($nimedit){
        $varmhs = DB::table('mahasiswa')->where('nim', $nimedit)->get();
        return view("mastermahasiswa.formedit", ['datamhs'=> $varmhs]);
    }

    public function insertDataMahasiswa(Request $request){
        DB::table('mahasiswa') -> insert ([
            'nim' => $request->txtnim,
            'nama' => $request->txtnama,
            'jurusan' => $request->txtjurusan,
            'alamat' => $request->txtalamat,
        ]);

        return redirect('/tampilmhs');
    }
    
    public function updateDataMahasiswa(Request $request){
        DB::table('mahasiswa') 
        -> where('nim', $request->txtnim) 
        ->update([
            'nama' => $request->txtnama,
            'jurusan' => $request->txtjurusan,
            'alamat'=> $request->txtalamat,
        ]); 

        return redirect('/tampilmhs');                   
    }

    public function deleteDataMahasiswa($nimhapus){
        DB::table('mahasiswa')->where('nim', $nimhapus)->delete();

        return redirect('/tampilmhs');
    }
}
