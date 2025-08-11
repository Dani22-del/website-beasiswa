
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-12">
      <div id="formulir" class="card border-0 shadow-sm">
        <div class="card-body">
          <h4 class="card-title text-center mb-4">
            {{ isset($data) ? 'Ubah Data Siswa' : 'Tambah Data Siswa' }}
          </h4>
          <form class="form-save">
            @csrf
            <input type="hidden" name="id" value="{{ $data ? $data->id : '' }}">
            <div class="row gx-4 gy-3">
              {{-- NISN --}}
              <div class="col-12 col-md-6">
                <label for="nisn" class="form-label">NISN<span class="text-danger">*</span></label>
                <input
                  type="text"
                  id="nisn"
                  name="nisn"
                  class="form-control"
                  placeholder="Masukkan NISN"
                  value="{{ old('nisn', $data->nisn ?? '') }}"
                  required>
              </div>
              {{-- Nama & Tahun Ajaran --}}
              <div class="col-12 col-md-6">
                <label for="nama_siswa" class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
                <input
                  type="text"
                  id="nama_siswa"
                  name="nama_siswa"
                  class="form-control"
                  placeholder="Masukkan nama lengkap"
                  value="{{ old('nama_siswa', $data->nama_siswa ?? '') }}"
                  required>
              </div>
              <div class="col-12 col-md-6">
                <label for="tahun_ajaran" class="form-label">Tahun Ajaran<span class="text-danger">*</span></label>
                <input
                  type="text"
                  id="tahun_ajaran"
                  name="tahun_ajaran"
                  class="form-control"
                  placeholder="2025/2026"
                  value="{{ old('tahun_ajaran', $data->tahun_ajaran ?? '') }}"
                  required>
              </div>
              <div class="col-12 col-md-6 mb-3">
                <label class="form-label d-block">Jenis Kelamin<span class="text-danger">*</span></label>
                <div class="btn-group d-flex" role="group">
                  <input type="radio" class="btn-check" name="jenis_kelamin" id="jkL" autocomplete="off"
                    value="Laki-laki" {{ (old('jenis_kelamin', $data->jenis_kelamin ?? '')=='Laki-laki')?'checked':'' }} required>
                  <label class="btn btn-outline-primary flex-grow-1" for="jkL">Laki-laki</label>

                  <input type="radio" class="btn-check" name="jenis_kelamin" id="jkP" autocomplete="off"
                    value="Perempuan" {{ (old('jenis_kelamin', $data->jenis_kelamin ?? '')=='Perempuan')?'checked':'' }} required>
                  <label class="btn btn-outline-primary flex-grow-1" for="jkP">Perempuan</label>
                </div>
              </div>
              {{-- Alamat --}}
              <div class="col-12">
                <label for="alamat" class="form-label">Alamat<span class="text-danger">*</span></label>
                <textarea
                  id="alamat"
                  name="alamat"
                  rows="3"
                  class="form-control"
                  placeholder="Masukkan alamat lengkap"
                  required>{{ old('alamat', $data->alamat ?? '') }}</textarea>
              </div>

              @php
                $chosen = [];
                if ($data && $data->rangking) {
                  foreach ($data->rangking as $rk) {
                    $chosen[$rk->kriteria_id] = $rk->nilai_rangking;
                  }
                }
              @endphp

             @foreach ($nilai as $kriteriaId => $listNilai)
            <div class="col-md-6 mb-3">
              <label class="form-label">
                {{ $listNilai->first()->kriteria->nama_kriteria ?? 'Kriteria '.$kriteriaId }}
                <span class="text-danger">*</span>
              </label>
              <select name="nilai_rangking[{{ $kriteriaId }}]" class="form-select" required>
                <option value="" disabled selected>— Pilih nilai —</option>
                @foreach ($listNilai as $opt)
                  <option value="{{ $opt->jumlah_nilai }}"
                    {{ (old("nilai_rangking.$kriteriaId", $chosen[$kriteriaId] ?? '') == $opt->jumlah_nilai) ? 'selected' : '' }}>
                    {{ $opt->ket_nilai }}
                  </option>
                @endforeach
              </select>
            </div>
          @endforeach

              {{-- Tombol --}}
              <div class="col-12 d-flex justify-content-end mt-3">
                <button type="reset" class="btn btn-success btn-cancel">Batal</button>
                <button type="button" class="btn btn-primary me-2 btn-submit">{{ isset($data) ? 'Perbarui' : 'Simpan' }}</button>
              </div>
            </div>
          </form>
        </div>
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
            url: "{{ route('simpan-formulir-siswa') }}",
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
                setTimeout(function() {
                    location.reload();
                }, 1000);
                $('#formulir').hide(); // Show the modal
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
    $('.add-tambah-formulir').fadeOut(function(){
      $('.add-tambah-formulir').empty();
      $('.main-page').fadeIn();
      // $('#datagrid').DataTable().ajax.reload();
    });
});
    
</script>
