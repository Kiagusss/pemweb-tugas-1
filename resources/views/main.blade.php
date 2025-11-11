<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tabel Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <x-navbar></x-navbar>
  <div class="container mt-5">
    
    <h2 class="fw-bold mb-4 text-center">Daftar Data Mahasiswa</h2>

    <div class="card shadow-lg rounded-4 p-3">
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th scope="col" width="60">#</th>
              <th scope="col">NIM</th>
              <th scope="col">Nama</th>
              <th scope="col">Kelas</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">1</th>
              <td>23010102</td>
              <td>Farhan Aziz</td>
              <td>TI-2A</td>
            </tr>

            <tr>
              <th scope="row">2</th>
              <td>23010103</td>
              <td>Nadia Putri</td>
              <td>TI-2B</td>
            </tr>

            <tr>
              <th scope="row">3</th>
              <td>23010104</td>
              <td>Rafi Pratama</td>
              <td>TI-2A</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</body>
</html>
