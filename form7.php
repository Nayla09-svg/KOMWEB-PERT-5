<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Input Nama</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      background: linear-gradient(to right, #74ebd5, #acb6e5); /* gradasi biru */
      min-height: 100vh;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .btn-ungu {
      background-color: #6f42c1; /* ungu */
      border: none;
    }
    .btn-ungu:hover {
      background-color: #5a32a3;
    }
  </style>
</head>
<body>

<?php
$nDepan = $nDepanErr = "";
$nBelakang = $nBelakangErr = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["namadepan"])) {
        $nDepanErr = "Nama Depan wajib diisi!";
    } else {
        $nDepan = bersihkan_input($_POST["namadepan"]);
    }

    if (empty($_POST["namabelakang"])) {
        $nBelakangErr = "Nama Belakang wajib diisi!";
    } else {
        $nBelakang = bersihkan_input($_POST["namabelakang"]);
    }

    if (empty($nDepanErr) && empty($nBelakangErr)) {
        $sukses = true;
    }
}

function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<div class="container d-flex justify-content-center align-items-center py-5">
  <div class="col-md-6">
    <div class="card p-4">
      <h2 class="text-center mb-4 text-primary">
        <i class="bi bi-person-lines-fill"></i> Form Input Nama
      </h2>

      <?php if ($sukses): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>Berhasil!</strong> Data berhasil dikirim.<br>
          Nama Lengkap: <strong><?php echo $nDepan . " " . $nBelakang; ?></strong>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="mb-3">
          <label class="form-label text-primary">Nama Depan</label>
          <input type="text" name="namadepan" class="form-control <?php echo !empty($nDepanErr) ? 'is-invalid' : ''; ?>" value="<?php echo $nDepan; ?>">
          <div class="invalid-feedback"><?php echo $nDepanErr; ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label text-primary">Nama Belakang</label>
          <input type="text" name="namabelakang" class="form-control <?php echo !empty($nBelakangErr) ? 'is-invalid' : ''; ?>" value="<?php echo $nBelakang; ?>">
          <div class="invalid-feedback"><?php echo $nBelakangErr; ?></div>
        </div>

        <button type="submit" name="tombol" class="btn btn-ungu w-100 text-white fw-semibold">
          <i class="bi bi-send"></i> Kirim
        </button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
