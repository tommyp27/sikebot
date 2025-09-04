@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Penduduk</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('penduduk.update', $penduduk->id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-body">

                        <!-- NIK -->
                        <div class="form-group">
                            <label for="nik">NIK</label>
                            <input id="nik" name="nik" type="text"
                                class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $penduduk->nik) }}">
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input id="nama" name="nama" type="text"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $penduduk->nama) }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- JK -->
                        <div class="form-group mb-3">
                            <label for="jk">Jenis Kelamin</label>
                            <select name="jk" id="jk" class="form-control @error('jk') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jk', $penduduk->jk) == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('jk', $penduduk->jk) == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jk')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>


                        <!-- Tempat Lahir -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tmpt_lhr">Tempat Lahir</label>
                                    <input id="tmpt_lhr" name="tmpt_lhr" type="text"
                                        class="form-control @error('tmpt_lhr') is-invalid @enderror"
                                        value="{{ old('tmpt_lhr', $penduduk->tmpt_lhr) }}">
                                    @error('tmpt_lhr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
    
                            <!-- Tanggal Lahir -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tgl_lhr">Tanggal Lahir</label>
                                    <input id="tgl_lhr" name="tgl_lhr" type="date"
                                        class="form-control @error('tgl_lhr') is-invalid @enderror"
                                        value="{{ old('tgl_lhr', $penduduk->tgl_lhr) }}">
                                    @error('tgl_lhr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Agama -->
                        <div class="form-group">
                            <label for="agama">Agama</label>
                            <input id="agama" name="agama" type="text"
                                class="form-control @error('agama') is-invalid @enderror"
                                value="{{ old('agama', $penduduk->agama) }}">
                            @error('agama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ayah -->
                        <div class="form-group">
                            <label for="ayah">Ayah</label>
                            <input id="ayah" name="ayah" type="text"
                                class="form-control @error('ayah') is-invalid @enderror"
                                value="{{ old('ayah', $penduduk->ayah) }}">
                            @error('ayah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ibu -->
                        <div class="form-group">
                            <label for="ibu">Ibu</label>
                            <input id="ibu" name="ibu" type="text"
                                class="form-control @error('ibu') is-invalid @enderror"
                                value="{{ old('ibu', $penduduk->ibu) }}">
                            @error('ibu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input id="alamat" name="alamat" type="text"
                                class="form-control @error('alamat') is-invalid @enderror"
                                value="{{ old('alamat', $penduduk->alamat) }}">
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- GDR -->
                        <div class="form-group mb-3">
                            <label for="gdr_id">GDR</label>
                            <select name="gdr_id" id="gdr_id"
                                class="form-control @error('gdr_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih GDR --</option>
                                @foreach ($gdr as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('gdr_id', $penduduk->gdr_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_gdr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gdr_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- SHDK -->
                        <div class="form-group mb-3">
                            <label for="shdk_id">SHDK</label>
                            <select name="shdk_id" id="shdk_id"
                                class="form-control @error('shdk_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih SHDK --</option>
                                @foreach ($shdk as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('shdk_id', $penduduk->shdk_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->shdk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shdk_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pekerjaan -->
                        <div class="form-group mb-3">
                            <label for="pekerjaan_id">Pekerjaan</label>
                            <select name="pekerjaan_id" id="pekerjaan_id"
                                class="form-control @error('pekerjaan_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih Pekerjaan --</option>
                                @foreach ($pekerjaan as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('pekerjaan_id', $penduduk->pekerjaan_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->pekerjaan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pekerjaan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pendidikan -->
                        <div class="form-group mb-3">
                            <label for="pendidikan_id">Pendidikan</label>
                            <select name="pendidikan_id" id="pendidikan_id"
                                class="form-control @error('pendidikan_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih Pendidikan --</option>
                                @foreach ($pendidikan as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('pendidikan_id', $penduduk->pendidikan_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->pendidikan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pendidikan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Perkawinan -->
                        <div class="form-group mb-3">
                            <label for="perkawinan_id">Perkawinan</label>
                            <select name="perkawinan_id" id="perkawinan_id"
                                class="form-control @error('perkawinan_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih Status --</option>
                                @foreach ($perkawinan as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('perkawinan_id', $penduduk->perkawinan_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('perkawinan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- RW -->
                        <div class="form-group mb-3">
                            <label for="rw_id">RW</label>
                            <select name="rw_id" id="rw_id"
                                class="form-control @error('rw_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih RW --</option>
                                @foreach ($rw as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('rw_id', $penduduk->rw_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_rw }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rw_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- RT -->
                        <div class="form-group mb-3">
                            <label for="rt_id">RT</label>
                            <select name="rt_id" id="rt_id"
                                class="form-control @error('rt_id') is-invalid @enderror">
                                <option disabled value="">-- Pilih RT --</option>
                                @foreach ($rt as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('rt_id', $penduduk->rt_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_rt }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rt_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-end" style="gap:10px">
                            <a href="{{ route('penduduk.index') }}" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>

                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection
