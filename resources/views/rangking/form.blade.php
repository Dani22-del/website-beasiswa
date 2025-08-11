
  <div class="row gy-4">
  <!-- Kolom Kiri: Form -->
  <div class="col-12 col-lg-7">
    <div class="card p-3" id="addDataRangking" tabindex="-1" aria-hidden="false" aria-modal="true">
      <div class="card-header text-center mb-4">
        <h5 class="mb-0">{{ $data ? "Ubah Data Rangking" : "Tambah Data Rangking" }}</h5>
      </div>
      <div class="card-body">
        <form class="form-save">
          @csrf
          <input type="hidden" name="id" value="{{ $data ? $data->id_rangking : '' }}">
          <div class="row">
            <div class="col-12 col-md-12 mb-3">
                <div class="form-floating form-floating-outline">
                    <select id="nama-siswa" name="siswa_id" class="select2 form-select" data-allow-clear="true">
                        @if (empty($data))
                        <option disabled selected>Pilih</option>
                        @endif
                        @foreach($siswa as $item)
                        <option value="{{$item->id}}"@if (!empty($data))
                                @if ($data->siswa_id == $item->id )
                                    selected
                                @endif
                        @endif>{{$item->nama_siswa}}</option>
                        @endforeach
                    </select>
                    <label for="Nama Siswa">Nama Siswa *</label>
                </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
                <div class="form-floating form-floating-outline">
                    <select id="kriteria" name="kriteria_id" class="select2 form-select" data-allow-clear="true">
                        @if (empty($data))
                        <option disabled selected>Pilih</option>
                        @endif
                        @foreach($kriteria as $item)
                        <option value="{{$item->id_kriteria}}"@if (!empty($data))
                                @if ($data->kriteria_id == $item->id_kriteria )
                                    selected
                                @endif
                        @endif>{{$item->nama_kriteria}}</option>
                        @endforeach
                    </select>
                    <label for="Kriteria">Kriteria *</label>
                </div>
            </div>
             <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="number"
                  id="nilai_rangking"
                  name="nilai_rangking"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->nilai_rangking : '' }}"
                />
                <label for="nilai_rangking">Nilai *</label>
              </div>
            </div>
            <div class="col-12 d-flex mt-4">
              <button type="button" class="btn btn-primary me-2 btn-submit">
                <i class="mdi mdi-check-all me-1"></i>Simpan
              </button>
              <button type="reset" class="btn btn-success btn-cancel">
                <i class="ri-arrow-left-s-line me-1"></i>Kembali
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Penjelasan -->
  <div class="col-12 col-lg-3">
    <div class="card p-3" id="addPenjelasan" tabindex="-1" aria-hidden="false" aria-modal="true">
      <div class="card-header mb-4">
        <h4 class="mb-0">Penjelasan Singkat</h4>
      </div>
      <div class="card-body">
        <p>
          Aplikasi ini adalah aplikasi sistem pendukung keputusan dengan metode saw (simple additive weighting) yang mengharuskan untuk menginput nilai dulu kemudian baru kriteria dan selanjutnya adalah altematif dan tahap akhir dengan melakukan perangkingan pada rangking dan melihat laporan hasil akhir.
        </p>
      </div>
    </div>
  </div>
</div>
<script>
const getPreferensiUrl = "{{ route('rangking.get-nilai') }}";
</script>

  
  
<script src="{{ url('assets/vendor/libs/toastr/toastr.js') }}"></script>
<script src="{{ url('assets/js/ui-toasts.js') }}"></script>
<script>
   $(document).ready(function (){
           $("#nama-siswa").select2({
             allowClear:true
           });
    })
    $(document).ready(function (){
           $("#kriteria").select2({
             allowClear:true
           });
    })
    $('.btn-submit').click(function(e) {
    e.preventDefault();

    var data = new FormData($('.form-save')[0]);

    $.ajax({
        url: "{{ route('store-rangking') }}",
        type: 'POST',
        data: data,
        async: true,
        cache: false,
        contentType: false,
        processData: false
    }).done(function(response) {
        // --- Cek & parsing jika response masih string
        if (typeof response === 'string') {
            try {
                response = JSON.parse(response);
            } catch (e) {
                console.error('Gagal parsing response:', e);
                return;
            }
        }

        console.log('Response:', response); // Debug log

        // --- Validasi
        $('.form-save').validate(response, 'has-error');

        // --- Berhasil simpan
        if (response.status === 'success') {
            toastr.success(response.message);
            $('#addDataRangking').hide();
            $('#addPenjelasan').hide();
            $('.main-page').show();
            $('#tombol').show();
            $('#datagrid').DataTable().ajax.reload();
        }

        // --- Gagal karena duplikat atau error lainnya
        else if (response.status === 'error') {
            Lobibox.notify('error', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                delayIndicator: false,
                icon: 'bx bx-x-circle',
                continueDelayOnInactiveTab: false,
                position: 'top right',
                sound: false,
                msg: response.message
            });

            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: response.message,
                confirmButtonText: 'OK'
            });
        }

        // --- Status tidak dikenal
        else {
            Lobibox.notify('warning', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                delayIndicator: false,
                icon: 'bx bx-error',
                continueDelayOnInactiveTab: false,
                position: 'top right',
                sound: false,
                msg: 'Status tidak dikenali: ' + JSON.stringify(response)
            });
        }
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX gagal:', textStatus, errorThrown);
        Lobibox.notify('warning', {
            title: 'Maaf!',
            pauseDelayOnHover: true,
            size: 'mini',
            rounded: true,
            delayIndicator: false,
            icon: 'bx bx-error',
            continueDelayOnInactiveTab: false,
            position: 'top right',
            sound: false,
            msg: 'Terjadi Kesalahan, Silahkan Ulangi Kembali atau Hubungi Tim IT !!'
        });
    });
});

$('.btn-cancel').click(function(e){
    e.preventDefault();
    $('.add-tambah-rangking-page').fadeOut(function(){
      $('.add-tambah-rangking-page').empty();
      $('.main-page').fadeIn();
      $('#tombol').show();
      // $('#datagrid').DataTable().ajax.reload();
    });
});

$(document).ready(function () {
    $('#nama-siswa, #kriteria').on('change', function () {
        let siswaId = $('#nama-siswa').val();
        let kriteriaId = $('#kriteria').val();

        if (siswaId && kriteriaId) {
            $.ajax({
                url: getPreferensiUrl,
                method: 'GET',
                data: {
                    siswa_id: siswaId,
                    kriteria_id: kriteriaId
                },
                success: function (response) {
                  console.log('AJAX response getPreferensi:', response);
                    $('#nilai_rangking').val(response.nilai ?? '');
                },
                error: function (xhr, status, error) {
                  console.error('AJAX error:', status, error, xhr.responseText);
                    alert('Gagal mengambil nilai preferensi.');
                }
            });
        }
    });
});

    
</script>
