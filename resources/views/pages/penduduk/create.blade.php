@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Penduduk</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    {{-- @if ($errors->any())
        @dd($errors->all())
    @endif --}}


    <div class="row">
        <div class="col">
            <form action="/penduduk" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">NIK</label>
                            <input type="number" name="nik" id="nik"
                                class="form-control @error('nik') is-invalid                 
                            @enderror"
                                value="{{ old('nik') }}">
                            @error('nik')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Nama</label>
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
                            <label for="jk">Jenis Kelamin</label>
                            <select name="jk" id="jk" class="form-control @error('jk') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                            @error('jk')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Agama</label>
                            <input type="text" name="agama" id="agama"
                                class="form-control @error('agama') is-invalid                 
                            @enderror"
                                value="{{ old('agama') }}">
                            @error('agama')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>


                        <!-- Tempat Lahir -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="tmpt_lhr">Tempat Lahir</label>
                                    <input type="text" name="tmpt_lhr" id="tmpt_lhr"
                                        class="form-control @error('tmpt_lhr') is-invalid @enderror"
                                        value="{{ old('tmpt_lhr') }}">
                                    @error('tmpt_lhr')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="tgl_lhr">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lhr" id="tgl_lhr"
                                        class="form-control @error('tgl_lhr') is-invalid @enderror"
                                        value="{{ old('tgl_lhr') }}">
                                    @error('tgl_lhr')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Ayah</label>
                            <input type="text" name="ayah" id="ayah"
                                class="form-control @error('ayah') is-invalid                 
                            @enderror"
                                value="{{ old('ayah') }}">
                            @error('ayah')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Ibu</label>
                            <input type="text" name="ibu" id="ibu"
                                class="form-control @error('ibu') is-invalid                 
                            @enderror"
                                value="{{ old('ibu') }}">
                            @error('ibu')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>



                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Alamat</label>
                            <input type="text" name="alamat" id="alamat"
                                class="form-control @error('alamat') is-invalid                 
                            @enderror"
                                value="{{ old('alamat') }}">
                            @error('alamat')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">GDR</label>
                            <select name="gdr_id" id="gdr_id"
                                class="form-control @error('gdr_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($gdr as $p)
                                    <option value="{{ $p->id }}" @if (old('gdr_id', $data->gdr_id ?? '') == $p->id) selected @endif>
                                        {{ $p->nama_gdr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gdr_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Pekerjaan</label>
                            <select name="pekerjaan_id" id="pekerjaan_id"
                                class="form-control @error('pekerjaan_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($pekerjaan as $p)
                                    <option value="{{ $p->id }}" @if (old('pekerjaan_id', $data->pekerjaan_id ?? '') == $p->id) selected @endif>
                                        {{ $p->pekerjaan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pekerjaan_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Pendidikan</label>
                            <select name="pendidikan_id" id="pendidikan_id"
                                class="form-control @error('pendidikan_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($pendidikan as $p)
                                    <option value="{{ $p->id }}" @if (old('pendidikan_id', $data->pendidikan_id ?? '') == $p->id) selected @endif>
                                        {{ $p->pendidikan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pendidikan_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Perkawinan</label>
                            <select name="perkawinan_id" id="perkawinan_id"
                                class="form-control @error('perkawinan_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($perkawinan as $p)
                                    <option value="{{ $p->id }}" @if (old('perkawinan_id', $data->perkawinan_id ?? '') == $p->id) selected @endif>
                                        {{ $p->status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('perkawinan_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Susunan Keluarga</label>
                            <select name="shdk_id" id="shdk_id"
                                class="form-control @error('shdk_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($shdk as $p)
                                    <option value="{{ $p->id }}"
                                        @if (old('shdk_id', $data->shdk_id ?? '') == $p->id) selected @endif>
                                        {{ $p->shdk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shdk_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Data RW</label>
                            <select name="rw_id" id="rw_id"
                                class="form-control @error('rw_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($rw as $p)
                                    <option value="{{ $p->id }}"
                                        @if (old('rw_id', $data->rw_id ?? '') == $p->id) selected @endif>
                                        {{ $p->nama_rw }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rw_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="Tambah Penduduk">Data RT</label>
                            <select name="rt_id" id="rt_id"
                                class="form-control @error('rt_id') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($rt as $p)
                                    <option value="{{ $p->id }}"
                                        @if (old('rt_id', $data->rt_id ?? '') == $p->id) selected @endif>
                                        {{ $p->nama_rt }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rt_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>





                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <a href="/penduduk" class="btn btn-outline-secondary">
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
