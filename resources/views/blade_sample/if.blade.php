@extends('blade_sample.layout')
@section('title', 'if Page')
@section('content')
    <h2>Ini adalah file if.blade.php</h2>
    <p>Folder nya ada di resource/view/blade_sample</p>
    <p>Ini adalah isi utama dari halaman if</p>
    <?php echo $viewnilai; ?>
    <?php
        if($viewnilai <50)
            echo "Tidak Lulus";
        else
            echo "Lulus";
    ?>

    Jika tanpa buka tutup PHP, maka cukup gunakan misal:
    {{$viewnilai}}

    jika ingin pakai if, bisa pakai format:
    @if ($viewnilai >= 90)
    <p>Kamu mendapatkan nilai A!</p>
    @elseif ($viewnilai >= 40 && $viewnilai < 90)
    <p>Kamu mendapatkan nilai b!</p>
    @elseif ($viewnilai >= 40 && $viewnilai < 60)
    <p>Kamu mendapatkan nilai c!</p>
    @elseif ($viewnilai >=0 && $viewnilai < 40)
    <p>Kamu mendapatkan nilai D</p>
    @endif
@endsection