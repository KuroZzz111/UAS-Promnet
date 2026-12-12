@extends('layout.admin')
 
@section('title', 'Data Tugas')
 
@section('content')
<h1 class="mt-4">Data Tugas</h1>
  @include('admin._alert')
 
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.tugas.create') }}" class="btn btn-primary">
      <i class="fa fa-plus"></i> Tambah Tugas
    </a>
  </div>
 
  <div class="card mb-4">
    <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Tugas</th>
            <th>Kategori</th>
            <th>Deadline</th>
            <th>Deskripsi</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($tugas as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_tugas }}</td>
              <td>{{ $item->kategori->nama_kategori }}</td>
              <td>{{ $item->deadline }}</td>
              <td>{{ $item->deskripsi }}</td>
              <td>
                  <div class="d-flex justify-content-center gap-1">
                    <a href="{{ route('admin.tugas.show', $item) }}"
                      class="btn btn-info btn-sm text-white">
                      <i class="fa fa-eye"></i> Detail
                    </a>
                      <a href="{{ route('admin.tugas.edit', $item) }}"
                      class="btn btn-primary btn-sm">
                      <i class="fa fa-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.tugas.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus tugas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                      <i class="fa fa-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">Belum ada data tugas.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      </div>
    </div>
  </div>
@endsection