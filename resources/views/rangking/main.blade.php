@extends('components.app')
@section('css')
@endsection
@section('content')
  <div class="row gy-4">
  <!-- Tombol Aksi Atas -->
  <div id="tombol" class="col-12">
    <div class="d-flex flex-wrap gap-2">
      <button type="button" onclick="addSchedule()" class="btn btn-white text-nowrap">
        <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Lihat Semua Data
      </button>
      <button type="button" onclick="detailRangking()" class="btn btn-white text-nowrap">
        <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Perangkingan
      </button>
    </div>
  </div>

  <!-- Card Tabel Rangking -->
  <div class="col-12">
    <div class="main-page card p-3">
      <!-- Header dengan tombol tambah -->
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0">Data Rangking</h5>
        <button type="button" onclick="addTambahRangking()" class="btn btn-sm btn-primary text-nowrap">
          <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Tambah Data
        </button>
      </div>

      <!-- Tabel Rangking -->
      <div class="card-datatable text-nowrap p-3">
        <div style="overflow-x: auto;">
          <table id="datagrid" class="table table-hover w-100">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kriteria</th>
                <th>Nilai</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Container Tambahan Dinamis -->
  <div class="col-12">
    <div class="add-tambah-rangking-page"></div>
    <div id="hasilPerangkingan"></div>
  </div>
@endsection

@section('js')

<script>
    $(function() {
    var table = $('#datagrid').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('rangking') }}",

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
                data: 'siswa',
                name: 'nama_siswa',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data.nama_siswa + '</p>';
                }
            },
            {
                data: 'kriteria',
                name: 'nama_kriteria',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data.nama_kriteria + '</p>';
                }
            },
            {
                data: 'nilai_rangking',
                name: 'nilai_rangking',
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
    function addTambahRangking() {
        $('.main-page').hide()
        $.post("{!! route('form-add-rangking') !!}").done(function(data) {
            if (data.status == 'success') {
                // $('.add-schedule-page').html('');
                $('.add-tambah-rangking-page').html(data.content).fadeIn();
                 $('#tombol').hide();
                 $('#hasilPerangkingan').hide();
                // $('#addPetani').modal('show'); // Show the modal
            } else {
                $('.main-page').show();
            }
        });
    }
     function editForm(id) {
        $('.main-page').hide()
            $.post("{!! route('form-add-rangking') !!}", {
                id: id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.add-tambah-rangking-page').html(data.content).fadeIn();
                    $('#hasilPerangkingan').hide();
                 $('#tombol').hide();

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
                    $.post("{!! route('destroy-rangking') !!}", {
                        id: id
                    }).done(function(data) {
                        console.log(data);
                        toastr.success(data.success);
                        $('.preloader').show();
                        $('#datagrid').DataTable().ajax.reload();
                         $('#hasilPerangkingan').hide();

                    }).fail(function() {
                        toastr.error(data);
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    toastr.warning('Penghapusan dibatalkan');
                    $('#datagrid').DataTable().ajax.reload();
                }
            });
        }
     function detailRangking() {
        $('.main-page').hide()
        $.post("{!! route('form-detail-rangking') !!}").done(function(data) {
            if (data.status == 'success') {
                // $('.add-schedule-page').html('');

                $('#hasilPerangkingan').html(data.content).fadeIn();
                 $('.add-tambah-rangking-page').hide();
                 $('#tombol').hide();
                // $('#addPetani').modal('show'); // Show the modal
            } else {
                $('.main-page').show();
            }
        });
    }
</script>
@endsection
