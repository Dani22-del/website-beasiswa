

@extends('components.login')

@section('css')
 <style>
    .login-bg {
      position: relative;
      min-height: 100vh;
    }
    .login-bg::before {
      content: "";
      position: absolute;
      inset: 0;
      /* gradient overlay */
      background: linear-gradient(to right, rgba(106,17,203,0.8), rgba(37,117,252,0.8));
      z-index: 1;
    }
    .login-bg .container,
    .login-bg .row {
      position: relative;
      z-index: 2;
    }
  </style>
@endsection

@section('content')
 @if(session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if($errors->any())
  <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif
   <header class="bg-primary text-white py-3 sticky-top">
        <div class="container">
          <p class="fs-6 mb-0">
            SPK PENERIMAAN BEASISWA DENGAN SAW (Simple Additive Weighting)
          </p>
        </div>
      </header>
  <div class="login-bg d-flex align-items-center">
    
  <div class="container">
    
    <div class="row">
      <!-- Judul di kiri -->
      

      <!-- Form login di kanan -->
      <div class="col-md-4 ms-auto">
        <div class="card p-4">
          <div class="text-center mb-4">
            <h2 class="fw-semibold">Member Area</h2>
          </div>
          <form class="row g-4 form-save">
            <div class="mb-4 form-control-validation">
              <label for="username" class="form-label">Username</label>
              <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                placeholder="Username"
                required
              />
            </div>

            <div class="mb-4 form-control-validation">
              <label for="password" class="form-label">Password</label>
              <div class="input-group input-group-merge">
                <input
                  type="password"
                  id="password"
                  class="form-control"
                  name="password"
                  placeholder="Password"
                  aria-describedby="togglePassword"
                  required
                />
                <span class="input-group-text cursor-pointer" id="togglePassword">
                  <i class="icon-base ri-eye-off-line icon-20px"></i>
                </span>
              </div>
            </div>

            <button class="btn btn-primary me-sm-3 btn-submit me-1" type="button">
              LOGIN
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
   document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('togglePassword');
    const pwdInput = document.getElementById('password');
    const icon = toggle.querySelector('i');

    toggle.addEventListener('click', function() {
      // Toggle type
      const isPassword = pwdInput.getAttribute('type') === 'password';
      pwdInput.setAttribute('type', isPassword ? 'text' : 'password');

      // Toggle icon class
      // Assuming you're using Remix Icon: ri-eye-off-line / ri-eye-line
      icon.classList.toggle('ri-eye-off-line', !isPassword);
      icon.classList.toggle('ri-eye-line', isPassword);
    });
  });

  $('.btn-submit').click((e) => {
    e.preventDefault();

    // 1. Bangun FormData
    const formElem = $('.form-save')[0];
    const formData = new FormData(formElem);

    // 2. Iterasi dan log tiap entry
    console.group('FormData contents');
    for (let [key, value] of formData.entries()) {
        console.log(`${key}:`, value);
    }
    console.groupEnd();

    // 3. (Opsional) Konversi ke object biasa untuk kemudahan inspect
    const dataObj = Object.fromEntries(formData.entries());
    console.log('As plain JS object:', dataObj);

    // 4. Lakukan AJAX seperti biasa, TANPA redirect otomatis
    $.ajax({
        url: "{{ route('aksi_login') }}",
        type: 'POST',
        data: formData,
        async: true,
        cache: false,
        contentType: false,
        processData: false,
        dataType: 'json'   // pastikan jQuery parse JSON
    })
    .done((data) => {
        console.log('AJAX response:', data);
        // Komen dulu baris redirect-nya:
        // if (data.status == 'success') window.location.href = data.redirect;
        if (data.status === 'success') {
    toastr.success(data.message);
    // Redirect ke /dashboard, bukan root
    window.location.href = "{{ route('dashboard.main') }}";
  }
    })
    .fail((xhr, status, error) => {
        console.error('AJAX error', status, error);
    });
});

</script>
 @endsection
   