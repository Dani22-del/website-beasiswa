
  <div class="row gy-4">
  <!-- Kolom Kiri: Form -->
  <div class="col-12 col-lg-7">
    <div class="card p-3" id="addDataPenggunas" tabindex="-1" aria-hidden="false" aria-modal="true">
      <div class="card-header text-center mb-4">
        <h5 class="mb-0">{{ $data ? "Ubah Data Pengguna" : "Tambah Data Pengguna" }}</h5>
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
                  id="nama_lengkap"
                  name="nama_lengkap"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->nama_lengkap : '' }}"
                />
                <label for="nama_lengkap">Nama Lengkap*</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="username"
                  name="username"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->username : '' }}"
                />
                <label for="username">Username *</label>
              </div>
            </div>
            <div class="col-12 col-md-12 mb-3">
              <div class="form-floating form-floating-outline">
                <input
                  type="text"
                  id="password"
                  name="password"
                  class="form-control"
                  placeholder=" "
                  value="{{ $data ? $data->password : '' }}"
                />
                <label for="password">Password *</label>
              </div>
            </div>
            <div class="col-md-12">
                    <small class="text-light fw-semibold d-block">Level User</small>

                    <div class="form-check form-check-inline mt-2">
                        <input class="form-check-input" type="radio"
                            @if ($data ? $data->level_user == 'Admin' : null) @checked(true) @endif name="level_user"
                            id="inlineRadio1" value="Admin" />
                        <label class="form-check-label" for="inlineRadio1">Admin</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio"
                            @if ($data ? $data->level_user == 'Siswa' : null) @checked(true) @endif name="level_user"
                            id="inlineRadio2" value="Siswa" />
                        <label class="form-check-label" for="inlineRadio2">Siswa</label>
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

  
  
<script src="{{ url('assets/vendor/libs/toastr/toastr.js') }}"></script>
<script src="{{ url('assets/js/ui-toasts.js') }}"></script>
<script>
   
$('.btn-submit').click(function(e) {
        e.preventDefault();
        // $('.btn-submit').html('Please wait...').attr('disabled', true);
        $('.btn-submit');
        var data = new FormData($('.form-save')[0]);
        $.ajax({
            url: "{{ route('store-data-pengguna') }}",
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
                $('#addDataPenggunas').hide(); // Show the modal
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
    $('.add-tambah-data-pengguna').fadeOut(function(){
      $('.add-tambah-data-pengguna').empty();
      $('.main-page').fadeIn();
      // $('#datagrid').DataTable().ajax.reload();
    });
});
    
</script>
