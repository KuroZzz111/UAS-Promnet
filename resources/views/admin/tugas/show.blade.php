@extends('layout.admin')
 
@section('title', 'Detail Tugas')
@section('subtitle', 'Informasi lengkap satu tugas')
 
@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $tugas->nama_tugas }}</h4>
 
    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Nama Tugas</th>
        <td>{{ $tugas->nama_tugas }}</td>
      </tr>
      <tr>
        <th>Kategori</th>
        <td>{{ $tugas->kategori->nama_kategori }}</td>
      </tr>
      <tr>
        <th>Deadline</th>
        <td>{{ $tugas->deadline }}</td>
      </tr>
      <tr>
        <th>Deskripsi</th>
        <td>{{ $tugas->deskripsi }}</td>
      </tr>
    </table>
 
    <div class="d-flex gap-2">
      <a href="{{ route('admin.tugas.edit', $tugas) }}" class="btn btn-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.tugas.index') }}" class="btn btn-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection