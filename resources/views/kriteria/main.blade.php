@extends('components.app')
@section('css')
@endsection
@section('content')
  <div class="row gy-4">
  <div class="main-page card p-3">
    <!-- Header with title on left and button on right -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Data Kriteria</h5>
      <button type="button" onclick="addTambahKriteria()" class="btn btn-sm btn-primary">
        <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Tambah Data
      </button>
    </div>

    <div class="card-datatable text-nowrap p-3">
      <div style="overflow-x: auto;">
        <table id="datagrid" class="table-hover table" style="width: 100%;">
          <thead>
            <tr>
              <th >No</th>
              <th >Nama Kriteria</th>
              <th >Tipe Kriteria</th>
              <th >Bobot Kriteria</th>
              <th >Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  
    <div class="add-tambah-kriteria-page"></div>
</div>
@endsection

@section('js')

<script>
    $(function() {
    var table = $('#datagrid').DataTable({
        processing: true,
        serverSide: true,
        language: {
            searchPlaceholder: "Ketikkan yang dicari"
        },
        ajax: "{{ route('data-kriteria') }}",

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
                data: 'nama_kriteria',
                name: 'nama_kriteria',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'tipe_kriteria',
                name: 'tipe_kriteria',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'bobot_kriteria',
                name: 'bobot_kriteria',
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

     function addTambahKriteria() {
        $('.main-page').hide()
        $.post("{!! route('form-add-kriteria') !!}").done(function(data) {
            if (data.status == 'success') {
                // $('.add-schedule-page').html('');
                $('.add-tambah-kriteria-page').html(data.content).fadeIn();
                // $('#addPetani').modal('show'); // Show the modal
            } else {
                $('.main-page').show();
            }
        });
    }
     function editForm(id) {
        $('.main-page').hide()
            $.post("{!! route('form-add-kriteria') !!}", {
                id: id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.add-tambah-kriteria-page').html(data.content).fadeIn();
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
                    $.post("{!! route('destroy-kriteria') !!}", {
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
@endsection
