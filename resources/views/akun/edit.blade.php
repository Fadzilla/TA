@extends('app')

@section('title', 'Edit Akun')
@section('page_title', 'Master Data Akun')
@section('page_subtitle', 'Kelola daftar akun untuk pencatatan keuangan peternakan')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('akun.index') }}">Master Data Akun</a> &nbsp;/&nbsp; Edit Akun
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h2>Edit Data Akun</h2>
            <p>Perbarui data akun <strong>{{ $akun->nama_akun }}</strong> ({{ $akun->kode_akun }}).</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('akun.update', $akun->kode_akun) }}" method="POST">
            @csrf
            @method('PUT')
            @include('akun.form', ['akun' => $akun])
        </form>
    </div>
</div>
@endsection