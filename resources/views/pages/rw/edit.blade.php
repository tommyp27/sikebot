@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data RW</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('rw.update', $rw->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="">Nama </label>
                            <input class="form-control" type="text" name="nama" id=""
                                value="{{ $rw->nama }}">
                        </div>

                        <div class="form-group">
                            <label for="">Nama RT </label>
                            <input class="form-control" type="text" name="nama_rw" id=""
                                value="{{ $rw->nama_rw }}">
                        </div>

                        <div class="form-group">
                            <label for="">Periode </label>
                            <input class="form-control" type="text" name="periode" id=""
                                value="{{ $rw->periode }}">
                        </div>

                        <div class="">
                            <div class="d-flex justify-content-end" style="gap:10px">
                                <button class="submit btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
