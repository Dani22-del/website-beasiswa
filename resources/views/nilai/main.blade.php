@extends('components.app')
@section('css')
@endsection
@section('content')
  <div class="row gy-4">
  <div class="main-page card p-3">
    <!-- Header with title on left and button on right -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Nilai untuk Kriteria: <strong>{{ $kriteria->nama_kriteria }}</strong></h5>
      <button type="button" onclick="addTambahNilai()" class="btn btn-sm btn-primary">
        <i class="mdi mdi-plus-box-multiple-outline me-1"></i> Tambah Data
      </button>
    </div>

    <div class="card-datatable text-nowrap p-3">
      <div style="overflow-x: auto;">
        <table id="datagrid" class="table-hover table" style="width: 100%;">
          <thead>
            <tr>
              <th >No</th>
              <th > {{ $kriteria->nama_kriteria === 'NILAI'
                ? 'Nilai'
                : 'Nilai ' . $kriteria->nama_kriteria }}
                </th>
              <th >Keterangan Nilai</th>
              <th >Nilai Bobot</th>
              <th >Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  
    <div class="add-tambah-nilai-page"></div>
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
        ajax: "{{ route('kriteria.nilai.index', $kriteria) }}",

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
                data: 'ket_nilai',
                name: 'ket_nilai',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'klasifikasi',
                name: 'klasifikasi',
                render: function(data, type, row) {
                    return '<p style="color:black">' + data + '</p>';
                }
            },
            {
                data: 'jumlah_nilai',
                name: 'jumlah_nilai',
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
     const baseUrl = "{{ route('kriteria.nilai.index', $kriteria) }}".replace(/\/nilai$/, '');
     function addTambahNilai() {
        $('.main-page').hide()
        $.post("{!! route('kriteria.nilai.add', $kriteria) !!}").done(function(data) {
            if (data.status == 'success') {
                // $('.add-schedule-page').html('');
                $('.add-tambah-nilai-page').html(data.content).fadeIn();
                // $('#addPetani').modal('show'); // Show the modal
            } else {
                $('.main-page').show();
            }
        });
    }
     function editForm(id) {
        $('.main-page').hide()
            $.post("{{ route('kriteria.nilai.add', $kriteria) }}", {
                id: id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.add-tambah-nilai-page').html(data.content).fadeIn();
                    $('.add-penjelasan').html(data.content).fadeIn();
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
            $.ajax({
                url: `{{ route('kriteria.nilai.index', $kriteria) }}/${id}`,
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    toastr.success(data.success);
                    $('.preloader').show();
                    $('#datagrid').DataTable().ajax.reload();
                },
                error: function() {
                    toastr.error("Gagal menghapus data");
                }
            });
        } else {
            toastr.warning('Penghapusan dibatalkan');
            $('#datagrid').DataTable().ajax.reload();
        }
    });
}
      
</script>
@endsection
