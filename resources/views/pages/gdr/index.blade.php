@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Gula Darah</h1>
        <a href="{{ route('gdr.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Tambah</a>
    </div>

    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                                      
                        <table class="table table-responsiv table-bordered table-hover" >
                            <thead>
                                <tr>
                                    
                                    <th>Nama Golongan Darah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allgdr as $key => $r)
                                    <tr>
                                        
                                        <td>{{ $r->nama_gdr }}</td>
                                        <td>
                                            <form action="{{ route('gdr.destroy', $r->id) }}" method="post">
                                                {{-- <a href="{{ route('pekerjaan.show', $r->id) }}" class="tombol btn btn-info">
                                                    <i class=" fas fa-book"></i>
                                                </a> --}}
                                                
                                                <a href="{{ route('gdr.edit', $r->id) }}" class="tombol btn btn-warning">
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
