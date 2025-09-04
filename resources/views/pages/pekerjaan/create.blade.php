@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Pekerjaan</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/pekerjaan" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="Tambah GDR">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="gdr"
                                class="form-control @error('pekerjaan') is-invalid                 
                            @enderror"
                                value="{{ old('pekerjaan') }}">
                            @error('pekerjaan')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/pekerjaan" class="btn btn-outline-secondary">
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
