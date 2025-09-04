
@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tampil Data Pekerjaan</h1>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}

    </div>

  
<table>
    <tbody>

        <tr>
            <td width= "150px">Nama Pekerjaan</td>
            <td width="2px">:</td>
            <td>{{ $pekerjaan->pekerjaan }}</td>

        </tr>

    </tbody>
</table>
  
@endsection
