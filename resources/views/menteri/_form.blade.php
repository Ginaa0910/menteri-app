
<form action="{{ isset($menteri) ? route('menteri.update', $menteri->id) : route('menteri.store') }}" method="POST">
    @csrf

    @if(isset($menteri))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control"
            value="{{ old('nama', $menteri->nama ?? '') }}">

        @error('nama')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control"
            value="{{ old('tanggal_lahir', isset($menteri) ? $menteri->tanggal_lahir->format('Y-m-d') : '') }}">

        @error('tanggal_lahir')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Jabatan</label>
        <input type="text" name="jabatan" class="form-control"
            value="{{ old('jabatan', $menteri->jabatan ?? '') }}">

        @error('jabatan')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('menteri.index') }}" class="btn btn-secondary">Batal</a>
</form>
