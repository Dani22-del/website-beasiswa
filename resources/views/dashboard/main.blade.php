

@extends('components.app')
@section('css')
<style>
   .box-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
  }

  .info-box {
  flex: 1;
  min-width: 200px;
  background: linear-gradient(to bottom right, #fdfbfb, #ebedee); /* Warna netral */
  padding: 16px;
  border: 1px solid #ddd;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.06); /* Efek bayangan halus */
  transition: background 0.3s ease;
}


  .info-box h5 {
    font-weight: bold;
    margin-bottom: 12px;
  }

  .info-box ol {
    padding-left: 18px;
    margin: 0;
  }

  .info-box ol li {
    margin-bottom: 4px;
  }
  .bg-soft-blue {
  background: rgba(0, 123, 255, 0.08); /* Biru lembut */
}

.bg-soft-yellow {
  background: rgba(255, 193, 7, 0.12); /* Kuning lembut */
}

.bg-soft-green {
  background: rgba(40, 167, 69, 0.10); /* Hijau lembut */
}

</style>
@endsection
@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12 col-xxl-8 mt-2">
      <div
        class="card text-white overflow-hidden"
        style="background: linear-gradient(to right, rgba(106,17,203,0.8), rgba(37,117,252,0.8));"
      >
        <div class="d-flex align-items-start row">
          <!-- Kolom kiri: Teks -->
          <div class="col-md-6 order-2 order-md-1">
            <!-- Padding ekstra di sini -->
            <div class="card-body pt-5 pb-5 px-4">
              <!-- (Opsional) overlay semi-transparent -->
              <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 0.5rem;">
                <h3 class="card-title mb-2 mt-4 text-white">
                  Selamat Datang, 
                  <span class="fw-bold">{{ Auth::user()->nama_lengkap }}!</span> 🎉
                </h3>

                @php \Carbon\Carbon::setLocale('id'); @endphp

                <p class="mb-3 text-white">
                  {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </p>

                <p class="fs-5 fw-bold text-white">
                  Anda login sebagai {{ Auth::user()->level_user }}.
                </p>
              </div>
            </div>
          </div>

          <!-- Kolom kanan: Gambar -->
          <div class="col-md-6 text-center text-md-end order-1 order-md-2">
            <div class="card-body pb-0 px-0 pt-3">
              <img
                src="https://demos.pixinvent.com/materialize-html-admin-template/assets/img/illustrations/illustration-john-light.png"
                height="186"
                class="scaleX-n1-rtl"
                alt="View Profile"
                style="visibility: visible;"
              >
            </div>
          </div>
        </div>
      </div>
    </div>
    {{-- Card 1: Nilai Preferensi Tertinggi --}}
    <div class="box-wrapper mt-2">

      {{-- Nilai Preferensi --}}
      <div class="info-box bg-soft-blue mb-4">
  @foreach($kriterias as $k)
    <h5>{{ $k->nama_kriteria }}</h5>
    <ol>
      {{-- Ambil list nilai yang sudah dikelompokkan --}}
      @foreach($nilais[$k->id_kriteria] ?? [] as $n)
        <li>{{ $n->ket_nilai }} ({{ $n->klasifikasi }})</li>
      @endforeach
    </ol>
  @endforeach
</div>

      {{-- Kriteria --}}
      <div class="info-box bg-soft-yellow">
        <h5>Kriteria-Kriteria</h5>
        <ol>
          @foreach ($kriterias as $k)
            <li>{{ $k->nama_kriteria }}</li>
          @endforeach
        </ol>
      </div>

      {{-- Nama Siswa --}}
      <div class="info-box bg-soft-green">
        <h5>Alternatif Produk</h5>
        <ol>
          @foreach ($siswas as $s)
            <li>{{ $s->nama_siswa }}</li>
          @endforeach
        </ol>
      </div>

    </div>

    {{-- Card 2: Grafik Perangkingan --}}
  
    <div class="col-12">
      <div id="chart-container" style="width: 100%; height: 400px; margin-top: 20px;"></div>
      <div id="legend-container" style="margin-top: 20px; display: flex; flex-wrap: wrap; justify-content: center;"></div>

    </div>
  </div>
</div>




@endsection

@section('js')
 
<script src="https://code.highcharts.com/highcharts.js"></script>

<script>
 document.addEventListener('DOMContentLoaded', function () {
  const namaSiswa = @json(array_column($normalisasi, 'nama'));
  const totalNilai = @json(array_column($normalisasi, 'total'));

  const warna = Highcharts.getOptions().colors; // default color array dari Highcharts

  Highcharts.chart('chart-container', {
    chart: { type: 'column' },
    title: { text: 'Grafik Perangkingan' },
    xAxis: {
      labels: { enabled: false }, // sembunyikan label nama siswa di bawah batang
      tickLength: 0,              // hilangkan garis kecil di bawah batang
      title: { text: 'Alternatif' }       // hilangkan label "Alternatif"
    },
    yAxis: {
      min: 0,
      title: { text: 'Jumlah Nilai' }
    },
    tooltip: {
      formatter: function () {
        return `<b>${namaSiswa[this.point.index]}</b><br>Jumlah Nilai: <b>${this.y}</b>`;
      }
    },
    series: [{
      name: 'Jumlah Nilai',
      data: totalNilai,
      colorByPoint: true
    }],
    legend: { enabled: false },
    credits: { enabled: false }
  });

  // Custom Legend
  const legendContainer = document.getElementById('legend-container');
  legendContainer.innerHTML = '';
  namaSiswa.forEach((nama, index) => {
    const colorBox = `<span style="
      display: inline-block;
      width: 15px;
      height: 15px;
      background-color: ${warna[index % warna.length]};
      margin-right: 8px;
      border-radius: 3px;
    "></span>`;
    const label = `<span style="margin-right: 20px; font-weight: 600;">${colorBox}${nama}</span>`;
    legendContainer.innerHTML += label;
  });
});

</script>


@endsection
