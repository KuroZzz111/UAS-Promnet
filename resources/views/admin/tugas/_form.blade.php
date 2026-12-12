<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_tugas" class="form-label">Nama Tugas</label>
        <input type="text" id="nama_tugas" name="nama_tugas"
               value="{{ old('nama_tugas', $tugas->nama_tugas) }}"
               class="form-control @error('nama_tugas') is-invalid @enderror">
        @error('nama_tugas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $tugas->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="deadline" class="form-label">Deadline</label>
        <input type="date" id="deadline" name="deadline"
               value="{{ old('deadline', $tugas->deadline ? \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d') : '') }}"
               class="form-control @error('deadline') is-invalid @enderror">
        @error('deadline')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <input type="text" id="deskripsi" name="deskripsi"
               value="{{ old('deskripsi', $tugas->deskripsi) }}"
               class="form-control @error('deskripsi') is-invalid @enderror">
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>