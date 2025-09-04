@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card shadow border-0">
      <div class="card-body">
        <h3 class="mb-4">Tambah Anggota Keluarga</h3>

        <form action="{{ route('anggotakeluarga.store') }}" method="POST">
          @csrf

          {{-- penting: hidden id KK --}}
          <input type="hidden" name="kepalakeluarga_id" value="{{ $kk_id }}">

          <div class="mb-3">
            <label class="form-label">Pilih Penduduk</label>
            <select name="penduduk_id" class="form-control @error('penduduk_id') is-invalid @enderror" required>
              <option value="">-- Pilih Penduduk --</option>
              @foreach($penduduks as $p)
                <option value="{{ $p->id }}">{{ $p->nik }} - {{ $p->nama }}</option>
              @endforeach
            </select>
            @error('penduduk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('datakk.show', $kk_id) }}" class="btn btn-secondary">Batal</a>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
