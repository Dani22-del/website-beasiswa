

<nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar" style="background-color: #343a40; padding: 10px;">
  <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-6">
    <a href="{{ url('/') }}" class="app-brand-link gap-2">
      <span class="app-brand-logo demo">
        <!-- …SVG… -->
      </span>
      <span class="app-brand-text demo menu-text fw-semibold ms-1 text-white">SPK BEASISWA SAW</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
      <i class="icon-base ri ri-close-line icon-sm text-white"></i>
    </a>
  </div>

  <div class="navbar-collapse collapse" id="navbar-collapse">
    <ul class="navbar-nav me-auto">
      
     @if(Auth::check() && Auth::user()->level_user === 'Admin')
     <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('dashboard.main') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Home</a>
      </li>
      @foreach(\App\Models\Kriteria::all() as $krit)
       <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('kriteria.nilai.index', $krit) }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">{{ $krit->nama_kriteria }}</a>
      </li>
       @endforeach
      <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('data-kriteria') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Kriteria</a>
      </li>
        {{-- <li class="nav-item">
            <a class="nav-link text-white"
               href="{{ route('data-siswa') }}"
               style="padding: 10px; transition: background-color 0.3s;"
               onmouseover="this.style.backgroundColor='#495057'"
               onmouseout="this.style.backgroundColor='transparent'">
               Data Siswa
            </a>
        </li> --}}
        {{-- <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('rangking') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Ranking</a>
      </li> --}}
         <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('laporan') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Rangking</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('data-pengguna') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Data Pengguna</a>
      </li>
      {{-- Cek apakah user Siswa --}}
      @elseif(Auth::check() && Auth::user()->level_user === 'Siswa')
      <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('dashboard.main') }}" style="padding: 10px; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#495057'" onmouseout="this.style.backgroundColor='transparent'">Home</a>
        </li>
          <li class="nav-item">
              <a class="nav-link text-white"
                href="{{ route('formulir') }}"
                style="padding: 10px; transition: background-color 0.3s;"
                onmouseover="this.style.backgroundColor='#495057'"
                onmouseout="this.style.backgroundColor='transparent'">
                Data Siswa
              </a>
          </li>
      @endif
      
     
    </ul>

    <ul class="navbar-nav align-items-center ms-auto flex-row">
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="#" data-bs-toggle="dropdown">
          <div class="avatar avatar-online">
            <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="rounded-circle" />
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="">
              <div class="d-flex align-items-center">
                <div class="me-2 flex-shrink-0">
                  <div class="avatar avatar-online">
                    <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="rounded-circle" />
                  </div>
                </div>
                <div class="flex-grow-1">
                  
                    @if (Auth::check())
                        <span class="fw-medium d-block small">{{ Auth::user()->nama_lengkap }}</span>

                        @switch(Auth::user()->level_user)
                            @case('Admin')
                                <small class="text-muted">Admin</small>
                                @break

                            @case('Kepala Sekolah')
                                <small class="text-muted">Kepala Sekolah</small>
                                @break

                            @case('Siswa')
                                <small class="text-muted">Siswa</small>
                                @break
                            @default
                                <small class="text-muted">Role tidak dikenal</small>
                        @endswitch

                    @else
                        <small class="text-muted">Guest</small>
                    @endif
                </div>
              </div>
            </a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form action="{{route('logout')}}" method="get">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center">
                <i class="ri-logout-box-r-line ri-16px me-2"></i>
                Logout
              </button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
