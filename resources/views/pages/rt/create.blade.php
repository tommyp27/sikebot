@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Data RT</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/rt" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="nama">Nama</label>
                            <input type="text" name="nama" id="nama"
                                class="form-control @error('nama') is-invalid                 
                            @enderror"
                                value="{{ old('nama') }}">
                            @error('nama')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_rw">RW</label>
                            <select name="rw_id" id="rw_id" class="form-control @error('rw_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($rw as $p)
                                    <option value="{{ $p->id }}" @if (old('rw_id', $data->rw_id ?? '') == $p->id) selected @endif>
                                        {{ $p->nama_rw }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rw_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_rt">Nama RT</label>
                            <input type="text" name="nama_rt" id="nama_rt"
                                class="form-control @error('nama_rt') is-invalid                 
                            @enderror"
                                value="{{ old('nama_rt') }}">
                            @error('nama_rt')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="periode">Periode</label>
                            <input type="text" name="periode" id="periode"
                                class="form-control @error('periode') is-invalid                 
                            @enderror"
                                value="{{ old('periode') }}">
                            @error('periode')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/rt" class="btn btn-outline-secondary">
                                    Kembali
                                </a>
                                <button class="submit btn btn-primary">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection
