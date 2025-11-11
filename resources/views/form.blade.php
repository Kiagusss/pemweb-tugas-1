<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <x-navbar></x-navbar>
  <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4 rounded-4" style="width: 420px;">
      <h3 class="text-center fw-bold mb-4">Input Data Mahasiswa</h3>

      <form>
        <div class="mb-3">
          <label class="form-label fw-semibold">NIM</label>
          <input type="text" class="form-control form-control-lg rounded-3" placeholder="Masukkan NIM">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Nama</label>
          <input type="text" class="form-control form-control-lg rounded-3" placeholder="Masukkan nama lengkap">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Kelas</label>
          <input type="text" class="form-control form-control-lg rounded-3" placeholder="Masukkan kelas">
        </div>

        <button class="btn btn-dark w-100 py-2 rounded-3 fw-semibold mt-2">Simpan</button>
      </form>
    </div>
  </div>

</body>
</html>
