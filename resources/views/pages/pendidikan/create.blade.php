@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Pendidikan</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/pendidikan" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="Tambah GDR">Pendidikan</label>
                            <input type="text" name="pendidikan" id="gdr"
                                class="form-control @error('pendidikan') is-invalid                 
                            @enderror"
                                value="{{ old('pendidikan') }}">
                            @error('pendidikan')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/pendidikan" class="btn btn-outline-secondary">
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
