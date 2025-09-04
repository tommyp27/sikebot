@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Kepala Keluarga</h1>
    <a href="{{ route('datakk.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
    </a>
</div>

<div class="row">
    <div class="col">
        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="text-center">
                            <tr>    
                                <th>No. KK</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allkk as $r)
                                <tr>
                                    <td>{{ $r->no_kk }}</td>
                                    <td>{{ $r->penduduk->nik }}</td>
                                    <td>{{ $r->penduduk->nama }}</td>
                                    <td>{{ $r->penduduk->jk }}</td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('datakk.show', $r->id) }}" 
                                               class="btn btn-info btn-sm" title="Edit">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            <a href="{{ route('datakk.edit', $r->id) }}" 
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            
                                            <form action="{{ route('datakk.destroy', $r->id) }}" method="post" 
                                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE') 
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
