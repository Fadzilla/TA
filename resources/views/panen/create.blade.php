@extends('app')

@section('title', 'Catat Panen Telur')
@section('page_title', 'Transaksi Panen Telur')
@section('page_subtitle', 'Catat hasil panen telur harian')

@section('content')
<div class="form-wrap" style="max-width: 760px">
    <div class="breadcrumb">
        <a href="{{ route('panen.index') }}">Panen Telur</a> &nbsp;/&nbsp; Catat Panen Telur
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-basket-fill"></i></div>
        <div>
            <h2>Catat Panen Telur</h2>
            <p>Masukkan hasil panen telur.</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('panen.store') }}" method="POST">
            @csrf

            @include('panen.form')
        </form>
    </div>
</div>
@endsection
