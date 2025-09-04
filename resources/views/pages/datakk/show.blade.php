@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow border-0 mb-4">
                <div class="card-body ">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Kartu Keluarga</h1>
                        <a href="/datakk" class="btn btn-secondary btn-sm shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
                        </a>
                    </div>
                    <table class="table table-bordered ">
                        <tr>
                            <th width="200px">No. KK</th>
                            <td>{{ $kk->no_kk }}</td>
                        </tr>
                        <tr>
                            <th>NIK Kepala Keluarga</th>
                            <td>{{ $kk->penduduk->nik }}</td>
                        </tr>
                        <tr>
                            <th>Nama Kepala Keluarga</th>
                            <td>{{ $kk->penduduk->nama }}</td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td>{{ $kk->penduduk->agama }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $kk->penduduk->alamat }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    

    <div class="row">
        <div class="col">
            <div class="card shadow border-0">
                <div class="card-body">

                    <div class="d-sm-flex align-items-center justify-content-between mt-4 mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Anggota Keluarga</h1>
                        {{-- di datakk/show.blade.php --}}
                        <a href="{{ route('anggotakeluarga.create', ['kk_id' => $kk->id]) }}" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>No. KK</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>JK</th>
                                    <th>Tempat Lahir</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Agama</th>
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
                                @foreach ($anggota as $r)
                                    <tr>
                                        <td>{{ $r->kepalakeluarga->no_kk }}</td>
                                        <td>{{ $r->penduduk->nik }}</td>
                                        <td>{{ $r->penduduk->nama }}</td>
                                        <td>{{ $r->penduduk->jk }}</td>
                                        <td>{{ $r->penduduk->tmpt_lhr }}</td>
                                        <td>{{ $r->penduduk->tgl_lhr }}</td>
                                        <td>{{ $r->penduduk->agama }}</td>
                                        <td>{{ $r->penduduk->alamat }}</td>
                                        <td>{{ $r->penduduk->gdr->nama_gdr ?? '-' }}</td>
                                        <td>{{ $r->penduduk->pekerjaan->pekerjaan ?? '-' }}</td>
                                        <td>{{ $r->penduduk->pendidikan->pendidikan ?? '-' }}</td>
                                        <td>{{ $r->penduduk->perkawinan->status ?? '-' }}</td>
                                        <td>{{ $r->penduduk->shdk->shdk ?? '-' }}</td>
                                        <td>{{ $r->penduduk->rw->nama_rw ?? '-' }}</td>
                                        <td>{{ $r->penduduk->rt->nama_rt ?? '-' }}</td>

                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                {{-- Tombol Edit --}}
                                                {{--  <a href="{{ route('anggotakeluarga.edit', $r->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-pen"></i>
                                                </a>  --}}

                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('anggotakeluarga.destroy', $r->id) }}"
                                                    method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
