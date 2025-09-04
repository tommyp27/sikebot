@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data RT</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>
<div class="row">
        <div class="col">
            <form action="{{ route('rt.update', $rt->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">

                        <div class="form-group">
                            <label for="">Nama </label>
                            <input class="form-control" type="text" name="nama" id=""
                                value="{{ $rt->nama }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_rw">RW</label>
                            <select name="rw_id" id="rw_id" class="form-control ">
                                <option disable value="">{{ $rt->rw->nama_rw }}</option>
                                {{-- <option value="{{ $rt->rw_id }}"></option> --}}
                                @foreach ($rw as $p)
                                    <option value="{{ $p->nama_rw }}" >{{ $p->nama_rw }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_rt">Nama RT</label>
                            <input class="form-control" type="text" name="nama_rt" id=""
                                value="{{ $rt->nama_rt }}" >
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_rt">Periode</label>
                            <input class="form-control" type="text" name="periode" id=""
                                value="{{ $rt->periode }}" >
                        </div>

                        {{-- //card-footer --}}
                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <button class="submit btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
    
@endsection
