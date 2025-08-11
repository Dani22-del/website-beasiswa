{{-- resources/views/report_ranking.blade.php --}}
@extends('components.app')

@section('css')
<style>
  /* ===================== */
  /* STYLING UNTUK SCREEN  */
  /* ===================== */
  tbody tr:nth-child(odd) {
    background-color: #f0f0f0;
  }
  tbody tr:nth-child(even) {
    background-color: #ffffff;
  }
    .print-title {
    display: none;
  }

  /* ===================== */
  /* STYLING UNTUK PRINT   */
  /* ===================== */
  @media print {
    /* 1. Pakai kertas A4 landscape, margin 10mm */
    @page {
      size: A4 landscape;
      margin: 10mm;
    }
    .print-title {
    display: block;
    font-size: 18pt;
    font-weight: bold;
    margin-bottom: 0.5rem;
  }

    /* 2. Sembunyikan semua kecuali #printArea */
    body * {
      visibility: hidden;
    }
    #printArea, 
    #printArea * {
      visibility: visible;
    }

    /* 3. Sembunyikan tombol di area cetak */
    #printArea .btn {
      display: none !important;
    }

    /* 4. Posisikan #printArea agar mengisi halaman */
    #printArea {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
    }

    /* 5. Buat tabel lebar penuh dan padding kecil */
    #printArea table {
      width: 100% !important;
      table-layout: auto !important;
      border-collapse: collapse;
    }
    #printArea th,
    #printArea td {
      padding: 4px !important;
      font-size: 10pt !important;
      border: 1px solid #333 !important;
    }

    /* 6. Hilangkan styling card untuk cetak */
    #printArea .card {
      box-shadow: none !important;
      border: none !important;
      margin-bottom: 0 !important;
    }
  }
</style>
@endsection

@section('content')
<div class="row gy-4">
  <!-- Tombol Aksi -->
  <div class="col-12 mb-2">
    <div class="d-flex flex-wrap justify-content-start gap-2">
      <button type="button" onclick="window.location.reload()" class="btn btn-white">
        Laporan Perangkingan
      </button>
      <button type="button" onclick="printReport()" class="btn btn-white">
        Cetak Laporan
      </button>
    </div>
  </div>

  <!-- Area yang akan dicetak -->
  <div id="printArea" class="col-12">
     <h2 class="print-title text-center mb-4">Laporan Perangkingan</h2>
    {{-- 1. Tabel Nilai Awal --}}
    <div class="card p-3 mt-3">
      <h5 class="mb-3">1. Nilai Alternatif Kriteria</h5>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th rowspan="2" class="text-center align-middle">Alternatif</th>
            <th colspan="{{ count($kriterias) }}" class="text-center">Kriteria</th>
          </tr>
          <tr>
            @foreach($kriterias as $k)
              <th class="text-center">{{ strtoupper($k->nama_kriteria) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($awal as $row)
            <tr>
              <td class="align-middle">{{ $row['nama'] }}</td>
              @foreach($kriterias as $k)
                <td class="text-center">
                  {{ number_format($row['kriteria'][$k->nama_kriteria] ?? 0, 2) }}
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- 2. Tabel Nilai Normalisasi --}}
    {{-- 2. Tabel Nilai Normalisasi --}}
{{-- 2. Tabel Nilai Normalisasi --}}
<div class="card p-3 mt-3">
  <h5 class="mb-3">2. Nilai Normalisasi R</h5>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th rowspan="2" class="text-center align-middle">Alternatif</th>
        @foreach($kriterias as $k)
          <th class="text-center">
            <div>{{ strtoupper($k->nama_kriteria) }}</div>
            <div><small class="text-muted">({{ strtoupper($k->tipe_kriteria) }})</small></div>
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach($normalisasi as $row)
        <tr>
          <td class="align-middle">{{ $row['nama'] }}</td>
          @foreach($kriterias as $k)
            <td class="text-center">
              {{ number_format($row['kriteria'][$k->nama_kriteria] ?? 0, 2) }}
            </td>
          @endforeach
        </tr>
      @endforeach
      <tr class="fw-bold bg-light">
        <td class="text-center">Bobot</td>
        @foreach($kriterias as $k)
          <td class="text-center">{{ number_format($k->bobot_kriteria) }}</td>
        @endforeach
      </tr>
    </tbody>
  </table>
</div>




    {{-- 3. Tabel Hasil Akhir --}}
     {{-- 3. Tabel Hasil Akhir --}}
    <div class="card p-3 mt-3">
      <h5 class="mb-3">3. Hasil Akhir</h5>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th rowspan="2" class="text-center align-middle">Alternatif</th>
            <th colspan="{{ count($kriterias) }}" class="text-center">Kriteria</th>
            <th rowspan="2" class="text-center align-middle">Keterangan</th>
            <th rowspan="2" class="text-center align-middle">Total</th>
          </tr>
          <tr>
            @foreach($kriterias as $k)
              <th class="text-center">{{ strtoupper($k->nama_kriteria) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($bobot as $row)
            <tr>
              <td class="align-middle">{{ $row['nama'] }}</td>

              {{-- Bobot ternormalisasi per kriteria --}}
              @foreach($kriterias as $k)
                <td class="text-center">
                  {{ number_format($row['kriteria'][$k->nama_kriteria] ?? 0, 2) }}
                </td>
              @endforeach

              {{-- Keterangan berdasarkan total raw --}}
              <td class="text-center">
                @if($row['total'] >= $threshold)
                  <span class="badge bg-success">Lulus</span>
                @else
                  <span class="badge bg-danger">Tidak Lulus</span>
                @endif
              </td>

              {{-- Total bobot raw --}}
              <td class="text-center">
                {{ number_format($row['total'], 2) }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="mt-2">
        <small class="text-muted">
          * Keterangan “Lulus” diberikan jika total ≥ {{ $threshold }}
        </small>
      </div>
    </div>


 
  </div>
</div>
@endsection

@section('js')
<script>
  function printReport() {
    window.print();
  }
</script>
@endsection
