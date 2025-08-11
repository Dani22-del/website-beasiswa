@extends('components.app')
@section('css')
 {{-- Hanya import font dan custom style, Bootstrap sudah di layout --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Styling khusus menggunakan ID */
    #siswa-page {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      color: #212529;
      padding: 3rem 0;
    }
    #form-container {
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border-radius: 15px;
      background-color: #fff;
      padding: 2rem;
    }
    #btn-primary {
      background-color: #4361ee;
      border: none;
      color: #fff;
      transition: transform .2s;
    }
    #btn-primary:hover { transform: translateY(-2px); background-color: #3f37c9; }
    #btn-secondary {
      background-color: #6c757d;
      border: none;
      color: #fff;
      transition: transform .2s;
    }
    #btn-secondary:hover { transform: translateY(-2px); background-color: #5a6268; }
    #persetujuan + label { margin-left: .5rem; }
  </style>
@endsection
@section('content')
 @if (Auth::user()->level_user === 'Admin')
    {{-- Admin: tampilkan table + tombol --}}
    <div class="row gy-4">
      <div class="main-page card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Data Siswa</h5>
          <button type="button" onclick="addTambahSiswa()" class="btn btn-sm btn-primary">
            <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Tambah Data
          </button>
        </div>
        <div class="card-datatable text-nowrap p-3">
          <div style="overflow-x: auto;">
            <table id="datagrid" class="table-hover table" style="width: 100%;">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Alamat</th>
                  <th>Jenis Kelamin</th>
                  <th>Tahun Ajaran</th>
                  <th>Aksi</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
      <div class="add-tambah-siswa-page"></div>
    </div>

  @elseif (Auth::user()->level_user === 'Siswa')
   <div id="siswa-page" class="container">
  <div id="form-container" class="mx-auto" style="max-width: 900px;">
    <h3 id="form-title" class="text-center mb-4">Formulir Pendaftaran Beasiswa</h3>
    <p id="form-subtitle" class="text-center text-muted mb-4">Isi data diri dengan lengkap dan benar</p>

    <form id="form-siswa" method="POST" action="{{ route('simpan-data-siswa') }}" class="form-save">
      @csrf

      <div class="row g-4">
        <!-- Kiri -->
        <div class="col-md-6">
          <!-- Nama Lengkap -->
          <div class="mb-3">
            <label for="nama_siswa" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" required placeholder="Masukkan nama lengkap">
          </div>
          <!-- Jenis Kelamin -->
          <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
              <option value="" disabled selected>Pilih jenis kelamin</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <!-- Jumlah Saudara Kandung -->
          <div class="mb-3">
            <label for="saudara" class="form-label">Jumlah Saudara Kandung <span class="text-danger">*</span></label>
            <input type="number" id="saudara" name="saudara" class="form-control" required min="0" step="1" placeholder="Contoh: 3">
            <small class="form-text text-muted">Masukkan jumlah saudara kandung Anda (tidak termasuk Anda sendiri).</small>
          </div>
          <!-- Jumlah Tanggungan -->
          <div class="mb-3">
            <label for="tanggungan" class="form-label">Jumlah Tanggungan <span class="text-danger">*</span></label>
            <input type="number" id="tanggungan" name="tanggungan" class="form-control" required min="0" step="1" placeholder="Contoh: 4">
            <small class="form-text text-muted">Jumlah anggota keluarga yang ditanggung orang tua.</small>
          </div>
          <!-- Nilai Rata-rata -->
          <div class="mb-3">
            <label for="nilai" class="form-label">Nilai Rata-rata <span class="text-danger">*</span></label>
            <input type="number" id="nilai" name="nilai" class="form-control" required step="0.01" min="0" max="100" placeholder="Contoh: 85.00">
            <small class="form-text text-muted">Masukkan rata-rata nilai akademik Anda.</small>
          </div>
        </div>

        <!-- Kanan -->
        <div class="col-md-6">
          <!-- Alamat -->
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control" required placeholder="Masukkan alamat lengkap"></textarea>
          </div>
          <!-- Tahun Ajaran -->
          <div class="mb-3">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
            <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" placeholder="2025/2026" required>
          </div>
          <!-- Absensi -->
          <div class="mb-3">
            <label for="absensi" class="form-label">Jumlah Hari Absen <span class="text-danger">*</span></label>
            <input type="number" id="absensi" name="absensi" class="form-control" required min="0" step="1" placeholder="Contoh: 3">
            <small class="form-text text-muted">Masukkan jumlah hari Anda absen.</small>
          </div>
          <!-- Penghasilan -->
          <div class="mb-3">
            <label for="penghasilan" class="form-label">Penghasilan Orang Tua (per bulan) <span class="text-danger">*</span></label>
            <select id="penghasilan" name="penghasilan" class="form-select" required>
              <option value="" disabled selected>Pilih rentang penghasilan</option>
              <option value="<= Rp 500.000"><= Rp 500.000</option>
              <option value="> Rp 500.000 - Rp 1.000.000">> Rp 500.000 - Rp 1.000.000</option>
              <option value="> Rp 1.000.000 - Rp 1.500.000">> Rp 1.000.000 - Rp 1.500.000</option>
              <option value="> Rp 1.500.000 - Rp 2.000.000">> Rp 1.500.000 - Rp 2.000.000</option>
              <option value="> Rp 2.000.000">> Rp 2.000.000</option>
            </select>
            <small class="form-text text-muted">Pilih rentang penghasilan bulanan orang tua Anda.</small>
          </div>
        </div>

        <!-- Tombol -->
        <div class="col-12 d-flex justify-content-end">
          <button type="button" onclick="backToList()" class="btn btn-secondary me-2">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
      </div>
    </form>
  </div>
</div>

   
  @else
    {{-- Level lain (opsional) --}}
    <div class="alert alert-info">
      Anda tidak memiliki akses untuk melihat halaman ini.
    </div>
  @endif
@endsection

@section('js')
 @if (Auth::user()->level_user === 'Admin')
   <script>
    $(function() {
    var table = $('#datagrid').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('data-siswa') }}",

        columns: [{
                data: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            // {
            //     data: 'pengepul',
            //     name: 'nama_pengepul',
            //     render: function(data, type, row) {
            //         return '<p style="color:black">' + data.nama_pengepul + '</p>';
            //     }
            // },
            {
                data: 'nama_siswa',
                name: 'nama_siswa',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'alamat',
                name: 'alamat',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'jenis_kelamin',
                name: 'jenis_kelamin',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'tahun_ajaran',
                name: 'tahun_ajaran',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ]
    });
    });
  </script>
  <script type="text/javascript">

      function addTambahSiswa() {
          $('.main-page').hide()
          $.post("{!! route('form-add-data-siswa') !!}").done(function(data) {
              if (data.status == 'success') {
                  // $('.add-schedule-page').html('');
                  $('.add-tambah-siswa-page').html(data.content).fadeIn();
                  // $('#addPetani').modal('show'); // Show the modal
              } else {
                  $('.main-page').show();
              }
          });
      }
      function editForm(id) {
          $('.main-page').hide()
              $.post("{!! route('form-add-data-siswa') !!}", {
                  id: id
              }).done(function(data) {
                  if (data.status == 'success') {
                      $('.add-tambah-siswa-page').html(data.content).fadeIn();
                  } else {
                      $('.main-page').show();
                  }
              });
      }

          function deleteForm(id) {
              Swal.fire({
                  title: "Apakah Anda yakin akan menghapus data ini ?",
                  text: "Data akan dihapus dan tidak dapat diperbaharui kembali!",
                  icon: "warning",
                  showCancelButton: true,
                  cancelButtonText: 'Batal',
                  confirmButtonText: 'Ya, Hapus Data!',
              }).then((result) => {
                  if (result.value) {
                      $.post("{!! route('destroy-data-siswa') !!}", {
                          id: id
                      }).done(function(data) {
                          console.log(data);
                          toastr.success(data.success);
                          $('.preloader').show();
                          $('#datagrid').DataTable().ajax.reload();
                      }).fail(function() {
                          toastr.error(data);
                      });
                  } else if (result.dismiss === Swal.DismissReason.cancel) {
                      toastr.warning('Penghapusan dibatalkan');
                      $('#datagrid').DataTable().ajax.reload();
                  }
              });
          }
  </script>
  @endif
@if (Auth::user()->level_user === 'Siswa')
<script>

</script>
@endif

@endsection
