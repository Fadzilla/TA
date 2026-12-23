@extends('app')

@section('title', 'Tambah Telur')
@section('page_title', 'Master Data Telur')
@section('page_subtitle', 'Kelola jenis telur yang dihasilkan peternakan')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('telur.index') }}">Master Data Telur</a> &nbsp;/&nbsp; Tambah Telur
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-egg-fill"></i></div>
        <div>
            <h2>Tambah Data Telur</h2>
            <p>Masukkan kode dan jenis telur baru.</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('telur.store') }}" method="POST">
            @csrf
            @include('telur.form')
        </form>
    </div>
</div>
@endsection