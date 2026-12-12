@extends('layout.admin')

@section('title', 'Edit Tugas')
@section('subtitle', 'Perbarui informasi tugas yang dipilih')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.tugas.update', $tugas->id) }}" method="POST">
      @csrf
      @method('PUT')

      @include('admin.tugas._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <i class="fi fi-save"></i> Perbarui
        </button>
        <a href="{{ route('admin.tugas.index') }}" class="btn btn-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection