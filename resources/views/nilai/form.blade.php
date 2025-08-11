
  <div class="row gy-4">
  <!-- Kolom Kiri: Form -->
  <div class="col-12 col-lg-7">
    <div class="card p-3" id="addDataNilai" tabindex="-1" aria-hidden="false" aria-modal="true">
      <div class="card-header text-center mb-4">
        <h5 class="mb-0">{{  $nilai->exists ? "Ubah Kriteria Nilai" : "Tambah Kriteria Nilai" }}</h5>
      </div>
      <div class="card-body">
        <form class="form-save">
          @csrf
          <input type="hidden" name="id" value="{{ $nilai ? $nilai->id : '' }}">
          <input type="hidden" name="kriteria_id" value="{{ $kriteria->id_kriteria }}">
          <div class="row">
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="ket_nilai"
                  name="ket_nilai"
                  class="form-control"
                  placeholder=" "
                  value="{{ $nilai ? $nilai->ket_nilai : '' }}"
                />
                <label for="ket_nilai">Keterangan Nilai *</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="klasifikasi"
                  name="klasifikasi"
                  class="form-control"
                  placeholder=" "
                  value="{{ $nilai ? $nilai->klasifikasi : '' }}"
                />
                <label for="klasifikasi">klasifikasi *</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="jumlah_nilai"
                  name="jumlah_nilai"
                  class="form-control"
                  placeholder=" "
                  value="{{ $nilai ? $nilai->jumlah_nilai : '' }}"
                />
                <label for="jumlah_nilai">Nilai Bobot *</label>
              </div>
            </div>
            <div class="col-12 d-flex">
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

  
  
<script src="{{ url('assets/vendor/libs/toastr/toastr.js') }}"></script>
<script src="{{ url('assets/js/ui-toasts.js') }}"></script>
<script>
   
$('.btn-submit').click(function(e) {
        e.preventDefault();
        // $('.btn-submit').html('Please wait...').attr('disabled', true);
        $('.btn-submit');
        var data = new FormData($('.form-save')[0]);
        $.ajax({
            url: "{{ route('kriteria.nilai.store', $kriteria) }}",
            type: 'POST',
            data: data,
            async: true,
            cache: false,
            contentType: false,
            processData: false
        }).done(function(data) {
            $('.form-save').validate(data, 'has-error');
            if (data.status == 'success') {
                toastr.success(data.message);
                $('#addDataNilai').hide(); // Show the modal
                $('#addPenjelasan').hide(); // Show the modal
                $('.main-page').show();
                $('#datagrid').DataTable().ajax.reload();
            } else if (data.status == 'error') {
                $('.btn-submit');
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    delayIndicator: false,
                    icon: 'bx bx-x-circle',
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    sound: false,
                    msg: data.message
                });
                swal('Error :' + data.errMsg.errorInfo[0], data.errMsg.errorInfo[2], 'warning');
            } else {
                var n = 0;
                for (key in data) {
                    if (n == 0) {
                        var dt0 = key;
                    }
                    n++;
                }
                $('.btn-submit');
                Lobibox.notify('warning', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    delayIndicator: false,
                    icon: 'bx bx-error',
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    sound: false,
                    msg: data.message
                });
            }
        }).fail(function() {
            $('.btn-submit');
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
    $('.add-tambah-nilai-page').fadeOut(function(){
      $('.add-tambah-nilai-page').empty();
      $('.main-page').fadeIn();
      // $('#datagrid').DataTable().ajax.reload();
    });
});
    
</script>
