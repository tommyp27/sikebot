@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Kepala Keluarga</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/datakk" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">                        

                        <div class="form-group mb-3">
                            <label for="kepalakeluarga">No KK</label>
                            <input type="text" name="no_kk" id="no_kk"
                                class="form-control @error('no_kk') is-invalid                 
                            @enderror"
                                value="{{ old('no_kk') }}">
                            @error('np_kk')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="penduduk_id">Penduduk</label>
                            <select name="penduduk_id" id="penduduk_id" class="form-control @error('penduduk_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($penduduk as $p)
                                    <option value="{{ $p->id }}" @if (old('penduduk_id', $data->penduduk_id ?? '') == $p->id) selected @endif>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('penduduk_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                     



                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/datakk" class="btn btn-outline-secondary">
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
