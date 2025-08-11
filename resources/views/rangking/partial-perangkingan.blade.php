<style>
 
    tbody tr:nth-child(odd) {
        background-color: #f0f0f0; /* abu-abu muda */
    }

    tbody tr:nth-child(even) {
        background-color: #ffffff; /* putih */
    }
</style>

<table class="table table-bordered">
    <thead>
        <tr>
            <th rowspan="2" class="text-center align-middle text-black bg-white fw-bold">Alternatif</th>
            <th colspan="{{ count($kriterias) }}" class="text-center text-black bg-white fw-bold">Kriteria</th>
            <th rowspan="2" class="text-center align-middle text-black bg-white fw-bold">Hasil</th>
        </tr>
        <tr>
            @foreach ($kriterias as $kriteria)
                <th class="text-center text-black bg-white fw-bold">{{ strtoupper($kriteria->nama_kriteria) }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($normalisasi as $row)
            <tr>
                <td class="align-middle">{{ $row['nama'] }}</td>
                @foreach ($kriterias as $kriteria)
                    <td class="text-center">
                        {{ number_format($row['kriteria'][$kriteria->nama_kriteria] ?? 0, 2) }}
                    </td>
                @endforeach
                <td class="text-center fw-bold">{{ number_format($row['total'], 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


 <button type="reset" class="btn btn-success btn-cancel">
                <i class="ri-arrow-left-s-line me-1"></i>Kembali
              </button>
<script src="{{ url('assets/vendor/libs/toastr/toastr.js') }}"></script>
<script src="{{ url('assets/js/ui-toasts.js') }}"></script>

<script>
    $('.btn-cancel').click(function(e){
      e.preventDefault();
      $('.add-tambah-rangking-page').fadeOut(function(){
        $('.add-tambah-rangking-page').empty();
        $('.main-page').fadeIn();
        $('#hasilPerangkingan').hide();
        $('#tombol').show();
        // $('#datagrid').DataTable().ajax.reload();
      });
  });
</script>