@extends('layout.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ringkasan Tasklist</li>
    </ol>

    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Total Kategori: {{ $totalKategori }}</div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Total Tugas: {{ $totalTugas }}</div>
            </div>
        </div>
    </div>
@endsection