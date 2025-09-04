@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data RT</h1>
        <a href="{{ route('rt.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Tambah</a>
    </div>

    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                                      
                        <table class="table table-responsiv table-bordered table-hover" >
                            <thead>
                                <tr>
                                    
                                    <th>Nama</th>
                                    <th>Nama RW</th>
                                    <th>Nama RT</th>
                                    <th>Periode Tahun</th>

                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allrt as $key => $r)
                                    <tr>
                                        
                                        <td>{{ $r->nama }}</td>
                                        <td>{{ $r->rw->nama_rw }}</td>
                                         <td>{{ $r->nama_rt }}</td>
                                        <td>{{ $r->periode }}</td>
                                        <td>
                                            <form action="{{ route('rt.destroy', $r->id) }}" method="post">
                                                {{-- <a href="{{ route('rt.show', $r->id) }}" class="tombol btn btn-info">
                                                    <i class=" fas fa-book"></i>
                                                </a> --}}
                                                
                                                <a href="{{ route('rt.edit', $r->id) }}" class="tombol btn btn-warning">
                                                    <i class=" fas fa-pen"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE') 
                                                <button type="submit" class="tombol btn btn-danger">
                                                    <i class=" fas fa-eraser"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
