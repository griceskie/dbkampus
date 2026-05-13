<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterDosenController extends Controller
{
    public function tampilData()
    {
        $vardosen = dosen::all();

        return view('masterdosen.tampildata', ['datadsn' => $vardosen]);
    }

    public function tampilFormTambah()
    {
        return view('masterdosen.formtambah');
    }

    public function insertData(Request $request)
    {
        $dosenhelper = new dosen();
        $dosenhelper->nidn = $request->txtnidn;
        $dosenhelper->nama = $request->txtnama;
        $dosenhelper->prodi = $request->txtprodi;
        $dosenhelper->save();


        return redirect('/tampildosen');
    }

    public function tampilFormEdit($nidn)
    {
        $vardosen = dosen::where('nidn', $nidn)
                    ->orderBy('nama', 'desc')
                    ->get();

        return view("masterdosen.formedit", ['datadsn' => $vardosen]);
    }

    public function updateData(Request $request)
    {
        dosen::where('nidn', $request->txtnidn)
        ->update(
            [
                'nidn' => $request->txtnidn,
                'nama' => $request->txtnama,
                'prodi' => $request->txtprodi,
            ]);

        return redirect('/tampildosen');
    }

    public function deleteDataDosen($nidnhapus)
    {
        $deleteRows = dosen::where('nidn', $nidn)->delete();

        return redirect('/tampildosen');
    }


    
}
