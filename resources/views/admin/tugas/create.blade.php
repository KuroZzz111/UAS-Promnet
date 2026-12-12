@extends('layout.admin')
 
@section('title', 'Tambah Tugas')
@section('subtitle', 'Isi formulir berikut untuk menambah tugas baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.tugas.store') }}" method="POST">
      @csrf
 
      @include('admin.tugas._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <i class="fi fi-save"></i> Simpan
        </button>
        <a href="{{ route('admin.tugas.index') }}" class="btn btn-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection