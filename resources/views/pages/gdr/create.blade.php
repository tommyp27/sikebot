@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah GDR</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/gdr" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="nama_gdr">Golongan Darah</label>
                            <input type="text" name="nama_gdr" id="gdr" class="form-control @error('nama_gdr') is-invalid                 
                            @enderror" value="{{ old('nama_gdr') }}">
                            @error('nama_gdr')
                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>
                                
                            @enderror
                        </div>

                        {{-- //card-footer --}}
                        <div class=""> 
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/gdr" class="btn btn-outline-secondary">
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
