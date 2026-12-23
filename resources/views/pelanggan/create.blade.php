@extends('app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Master Data Pelanggan')
@section('page_subtitle', 'Kelola data pembeli telur F3 Family Farm')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('pelanggan.index') }}">Master Data Pelanggan</a> &nbsp;/&nbsp; Tambah Pelanggan
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-person-plus-fill"></i></div>
        <div>
            <h2>Tambah Data Pelanggan</h2>
            <p>Masukkan data pembeli telur baru.</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            @include('pelanggan.form')
        </form>
    </div>
</div>
@endsection