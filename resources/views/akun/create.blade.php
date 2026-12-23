@extends('app')

@section('title', 'Tambah Akun')
@section('page_title', 'Master Data Akun')
@section('page_subtitle', 'Kelola daftar akun untuk pencatatan keuangan peternakan')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('akun.index') }}">Master Data Akun</a> &nbsp;/&nbsp; Tambah Akun
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-journal-plus"></i></div>
        <div>
            <h2>Tambah Data Akun</h2>
            <p>Isi data akun baru untuk chart of accounts F3 Family Farm.</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('akun.store') }}" method="POST">
            @csrf
            @include('akun.form')
        </form>
    </div>
</div>
@endsection