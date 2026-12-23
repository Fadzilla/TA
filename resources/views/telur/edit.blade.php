@extends('app')

@section('title', 'Edit Telur')
@section('page_title', 'Master Data Telur')
@section('page_subtitle', 'Kelola jenis telur yang dihasilkan peternakan')

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('telur.index') }}">Master Data Telur</a> &nbsp;/&nbsp; Edit Telur
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-pencil-square"></i></div>
        <div>
            <h2>Edit Data Telur</h2>
            <p>Perbarui data telur <strong>{{ $telur->jenis }}</strong> ({{ $telur->kode_telur }}).</p>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('telur.update', $telur->kode_telur) }}" method="POST">
            @csrf
            @method('PUT')
            @include('telur.form', ['telur' => $telur])
        </form>
    </div>
</div>
@endsection