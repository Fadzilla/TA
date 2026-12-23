@extends('app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Master Data Pelanggan')
@section('page_subtitle', 'Kelola data pembeli telur F3 Family Farm')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('pelanggan.index') }}">Master Data Pelanggan</a> &nbsp;/&nbsp; Edit Pelanggan
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h2>Edit Data Pelanggan</h2>
            <p>Perbarui data <strong>{{ $pelanggan->nama }}</strong> ({{ $pelanggan->kode_pelanggan }}).</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('pelanggan.update', $pelanggan->kode_pelanggan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('pelanggan.form', ['pelanggan' => $pelanggan])
        </form>
    </div>
</div>
@endsection