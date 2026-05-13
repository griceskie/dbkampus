@section('title', 'Hasil Kontak Laravel')
@section('content') ini file result.blade.php, folder contact

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Data Terkirim</h1>
        <ul>
            <li><strong>Nama: </strong> {{$validated['name']}}</li>
            <li><strong>Email: </strong> {{$validated['email']}}</li>
            <li><strong>Pesan: </strong> {{$validated['message']}}</li>
        </ul>

        <a href="{{ route('contact.create')}}"> Kembali ke form </a>
    </div>
</div>