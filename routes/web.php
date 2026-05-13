<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoBladeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MasterMahasiswaController;
use App\Http\Controllers\MasterDosenController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('demo-blade')->group(function (){
    Route::get('/', [DemoBladeController::class, 'index']);
    Route::get('/detail', [DemoBladeController::class, 'detail']);
    Route::get('/conditional', [DemoBladeController::class, 'conditional']);
    Route::get('/looping', [DemoBladeController::class, 'looping']);
});

Route::get('formnative', [PostController::class,'tampilform']);
Route::post('formnative', [PostController::class, 'simpandatapost']);

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/tampilmhs', [MasterMahasiswaController::class, 'tampilData']);
Route::get('/formmhs', [MasterMahasiswaController::class, 'tampilFormTambah']);
Route::get('/editmhs/{nimedit}', [MasterMahasiswaController::class, 'tampilFormEdit']);

Route::post('/insertmhs', [MasterMahasiswaController::class, 'insertDataMahasiswa']);
Route::post('/updatemhs', [MasterMahasiswaController::class, 'updateDataMahasiswa' ]);
Route::get('/deletemhs/{nimhapus}', [MasterMahasiswaController::class, 'deleteDataMahasiswa']);

Route::get('/tampildosen', [MasterDosenController::class, 'tampilData']);
Route::get('/formdosen', [MasterDosenController::class, 'tampilFormTambah']);
Route::get('/editdosen/{nidnedit}', [MasterDosenController::class, 'tampilFormEdit']);
Route::get('/deletedosen/{nidnhapus}', [MasterDosenController::class, 'deleteDataDosen']);

Route::post('/insertdosen', [MasterDosenController::class, 'insertData']);
Route::post('/updatedosen', [MasterDosenController::class, 'updateData']);
