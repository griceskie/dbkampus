@extends('contact.master')
@section('title', 'Kontak Laravel')
@section('content')
file-> form.blade.php di folder resource/view/contact

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Form Kontak</h1>
        @if ($errors->any())
            <div style="color-red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                </ul>
            </div>
        @endif
        {!! html()->form('POST', route('contact.store'))->open() !!}
        <p>
            {!! html()->label('Nama', 'name') !!}
            {!! html()->text('name')->required() !!}
        </p>
            
        <p>
            {!! html()->label('Email', 'email') !!}
            {!! html()->text('email')->required() !!}
        </p>

        <p>
            {!! html()->label('Pesan', 'message') !!}
            {!! html()->text('message')->required() !!}
        </p>
    </div>
</div>

@endsection