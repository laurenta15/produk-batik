<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Saran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container my-5">
    <h2 class="mb-4 text-center">Data Saran Pengunjung</h2>

    <table class="table table-striped table-bordered shadow">
      <thead class="table-dark">
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th>Pesan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($_POST['nama'] ?? '-') ?></td>
          <td><?= htmlspecialchars($_POST['email'] ?? '-') ?></td>
          <td><?= htmlspecialchars($_POST['pesan'] ?? '-') ?></td>
        </tr>
      </tbody>
    </table>

    <div class="text-center mt-4">
      <a href="kontak.html" class="btn btn-primary">Kembali ke Form</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>