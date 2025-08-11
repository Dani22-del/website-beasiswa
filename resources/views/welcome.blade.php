<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Use Case Diagram</title>
  <!-- Mermaid.js for diagram rendering -->
  <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
  <script>
    mermaid.initialize({ startOnLoad: true });
  </script>
</head>
<body>
  <h2>Use Case Diagram: Siswa & Admin</h2>
  <div class="mermaid">
    usecaseDiagram
      actor Siswa
      actor Admin

      Siswa --> (Login)
      Siswa --> (Akses Data Siswa)

      Admin --> (Login)
      Admin --> (Kelola Nilai)
      Admin --> (Kelola Absen)
      Admin --> (Kelola Tanggungan)
      Admin --> (Kelola Penghasilan)
      Admin --> (Lihat Laporan)
      Admin --> (Kelola Data Pengguna)
  </div>
</body>
</html>
