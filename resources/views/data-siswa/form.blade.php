
  <div class="row gy-4">
  <!-- Kolom Kiri: Form -->
  <div class="col-12 col-lg-7">
    <div class="card p-3" id="addDataNilai" tabindex="-1" aria-hidden="false" aria-modal="true">
      <div class="card-header text-center mb-4">
        <h5 class="mb-0">{{ $data ? "Ubah Data Siswa" : "Tambah Data Siswa" }}</h5>
      </div>
      <div class="card-body">
        <form class="form-save">
          @csrf
          <input type="hidden" name="id" value="{{ $data ? $data->id : '' }}">
          <div class="row">
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="nama_siswa"
                  name="nama_siswa"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->nama_siswa : '' }}"
                />
                <label for="nama_siswa">Nama Lengkap*</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="alamat"
                  name="alamat"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->alamat : '' }}"
                />
                <label for="alamat">Alamat *</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <label for="tahun_ajaran_custom" class="form-label">Tahun Ajaran (YYYY/YYYY)</label>
              <input type="text"
                    name="tahun_ajaran"
                    id="tahun_ajaran_custom"
                    class="form-control @error('tahun_ajaran') is-invalid @enderror"
                    placeholder="2023/2024"
                    value="{{ old('tahun_ajaran', $data->tahun_ajaran ?? '') }}">
              @error('tahun_ajaran')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-12">
                    <small class="text-light fw-semibold d-block">Jenis Kelamin</small>

                    <div class="form-check form-check-inline mt-2">
                        <input class="form-check-input" type="radio"
                            @if ($data ? $data->jenis_kelamin == 'Laki-laki' : null) @checked(true) @endif name="jenis_kelamin"
                            id="inlineRadio1" value="Laki-laki" />
                        <label class="form-check-label" for="inlineRadio1">Laki-laki</label>
                    </div>


                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio"
                            @if ($data ? $data->jenis_kelamin == 'Perempuan' : null) @checked(true) @endif name="jenis_kelamin"
                            id="inlineRadio2" value="Perempuan" />
                        <label class="form-check-label" for="inlineRadio2">Perempuan</label>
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
      <div class="card-header text-center mb-4">
        <h3 class="mb-0">Penjelasan Singkat</h3>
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
            url: "{{ route('store-data-siswa') }}",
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
    $('.add-tambah-siswa-page').fadeOut(function(){
      $('.add-tambah-siswa-page').empty();
      $('.main-page').fadeIn();
      // $('#datagrid').DataTable().ajax.reload();
    });
});
    
</script>
