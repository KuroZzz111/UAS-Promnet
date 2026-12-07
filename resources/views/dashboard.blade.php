@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas TaskList')

@section('content')

<div class="row g-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body">
                <h6>Total Tugas</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body">
                <h6>Tugas Selesai</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body">
                <h6>Belum Selesai</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body">
                <h6>Total Pengguna</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>
</div>

@endsection
