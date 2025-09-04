@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Penduduk</h1>
    <a href="{{ route('penduduk.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
    </a>
</div>

<div class="row">
    <div class="col">
        <div class="card shadow border-0">            
            <div class="card-body">                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>JK</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Agama</th>
                                <th>Ayah</th>
                                <th>Ibu</th>
                                <th>Alamat</th>
                                <th>GDR</th>
                                <th>Pekerjaan</th>
                                <th>Pendidikan</th>
                                <th>Perkawinan</th>
                                <th>SHDK</th>
                                <th>RW</th>
                                <th>RT</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allpenduduk as $r)
                                <tr>
                                    <td>{{ $r->nik }}</td>
                                    <td>{{ $r->nama }}</td>
                                    <td>{{ $r->jk }} </td>
                                    <td>{{ $r->tmpt_lhr }}</td>
                                    <td>{{ \Carbon\Carbon::parse($r->tgl_lhr)->format('d-m-Y') }}</td>
                                    <td>{{ $r->agama }}</td>
                                    <td>{{ $r->ayah }}</td>
                                    <td>{{ $r->ibu }}</td>
                                    <td>{{ $r->alamat }}</td>
                                    <td>{{ $r->gdr->nama_gdr }}</td>
                                    <td>{{ $r->pekerjaan->pekerjaan }}</td>
                                    <td>{{ $r->pendidikan->pendidikan }}</td>
                                    <td>{{ $r->perkawinan->status }}</td>
                                    <td>{{ $r->shdk->shdk }}</td>
                                    <td>{{ $r->rw->nama_rw }}</td>
                                    <td>{{ $r->rt->nama_rt }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('penduduk.edit', $r->id) }}" 
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="{{ route('penduduk.destroy', $r->id) }}" method="post" 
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
