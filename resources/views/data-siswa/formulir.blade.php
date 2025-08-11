@extends('components.app')
@section('css')
@endsection
@section('content')
 {{-- <div class="container my-4">
  <div class="card shadow-sm">
    <div class="card-header bg-light">
      <h5 class="mb-0">Detail Data Siswa</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Nama Lengkap</th>
              <th>Alamat</th>
              <th>Jenis Kelamin</th>
              <th>Tahun Ajaran</th>
              <th>Saudara Kandung</th>
              <th>Absensi</th>
              <th>Tanggungan</th>
              <th>Penghasilan</th>
              <th>Nilai</th>
            </tr>
          </thead>
          <tbody>
            @if($siswa)
              <tr>
                <td>{{ $siswa->nama_siswa }}</td>
                <td>{{ $siswa->alamat }}</td>
                <td>{{ $siswa->jenis_kelamin }}</td>
                <td>{{ $siswa->tahun_ajaran }}</td>
                <td>{{ $siswa->saudara }}</td>
                <td>{{ $siswa->absensi }}</td>
                <td>{{ $siswa->tanggungan }}</td>
                <td>{{ $siswa->penghasilan }}</td>
                <td>{{ $siswa->nilai }}</td>
              </tr>
            @else
              <tr>
                <td colspan="9" class="text-center py-4">
                  Data siswa belum tersedia.<br>
                  <button
                    type="button" onclick="addTambahFormulir()" class="btn btn-sm btn-primary mt-2">
                    Tambah Data
                  </button>
                </td>
              </tr>

            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="add-tambah-formulir"></div>
</div> --}}
 <div class="row gy-4">
  <div class="main-page card p-3">
    <!-- Header with title on left and button on right -->
    <div class="container my-4">
      <div class="card shadow-sm">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Data Siswa</h5>
        @if($siswa)
          <button
            type="button"
            onclick="addEditFormulir({{ $siswa->id }})"
            class="btn btn-sm btn-warning"
          >
            <i class="mdi mdi-pencil-outline me-1"></i> Edit Data
          </button>
        @endif
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0">
           
            <thead>
              <tr>
                <th>Nisn</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Tahun Ajaran</th>
                <th>Absensi</th>
                <th>Tanggungan</th>
                <th>Penghasilan Ortu</th>
                <th>Nilai</th>
              </tr>
            </thead>
            <tbody>
              @if($siswa)
               @php
              $rangking = collect($siswa->rangking ?? [])->keyBy('kriteria_id');
            @endphp
                <tr>
                  <td>{{ $siswa->nisn }}</td>
                  <td>{{ $siswa->nama_siswa }}</td>
                  <td>{{ $siswa->alamat }}</td>
                  <td>{{ $siswa->jenis_kelamin }}</td>
                  <td>{{ $siswa->tahun_ajaran }}</td>
                  <td>{{ $rangking[3]->nilai_rangking ?? '-' }}</td>
                  <td>{{ $rangking[4]->nilai_rangking ?? '-' }}</td>
                  <td>{{ $rangking[5]->nilai_rangking ?? '-' }}</td>
                  <td>{{ $rangking[6]->nilai_rangking ?? '-' }}</td>
                </tr>
              @else
                <tr>
                  <td colspan="9" class="text-center py-4">
                    Data siswa belum tersedia.<br>
                    <button
                      type="button"
                      onclick="addTambahFormulir()"
                      class="btn btn-sm btn-primary mt-2"
                    >
                      <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Tambah Data
                    </button>
                  </td>
                </tr>
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> 
  </div>
  
    <div class="add-tambah-formulir"></div>
</div>

@endsection

@section('js')
<script type="text/javascript">
   function addTambahFormulir() {
        $('.main-page').hide()
        $.post("{!! route('form-add-formulir') !!}").done(function(data) {
            if (data.status == 'success') {
                // $('.add-schedule-page').html('');
                $('.add-tambah-formulir').html(data.content).fadeIn();
                // $('#addPetani').modal('show'); // Show the modal
            } else {
                $('.main-page').show();
            }
        });
    }

    function addEditFormulir(id) {
        $('.main-page').hide()
            $.post("{!! route('form-add-formulir') !!}", {
                id: id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.add-tambah-formulir').html(data.content).fadeIn();
                } else {
                    $('.main-page').show();
                }
            });
    }

</script>
@endsection
