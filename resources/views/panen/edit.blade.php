@extends('app')

@section('title', 'Edit Data Panen')
@section('page_title', 'Transaksi Panen Telur')
@section('page_subtitle', 'Catat hasil panen telur harian')

@section('content')
<div class="form-wrap" style="max-width: 760px">
    <div class="breadcrumb">
        <a href="{{ route('panen.index') }}">Panen Telur</a> &nbsp;/&nbsp; Edit Data Panen
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h2>Edit Data Panen</h2>
            <p>Perbarui data panen {{ $panen->kode_panen }}.</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('panen.update', $panen->kode_panen) }}" method="POST">
            @csrf
            @method('PUT')
            @include('panen.form')
        </form>
    </div>
</div>
@endsection
