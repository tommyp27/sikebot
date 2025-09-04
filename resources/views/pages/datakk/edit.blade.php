@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Nomor KK</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('datakk.update', $kk->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="">No KK</label>
                            <input class="form-control" type="text" name="no_kk"
                                value="{{ old('no_kk', $kk->no_kk) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="penduduk_id">NIK - Nama Penduduk</label>
                            <select id="penduduk_id" class="form-control" disabled>
                                @foreach ($penduduk as $p)
                                    <option value="{{ $p->id }}" {{ $kk->penduduk_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nik }} - {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <!-- Hidden input supaya value tetap terkirim -->
                            <input type="hidden" name="penduduk_id" value="{{ $kk->penduduk_id }}">
                        </div>

                        <div class="d-flex justify-content-end" style="gap:10px">
                            <button class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
