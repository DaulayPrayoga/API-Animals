<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grayscale Bear Generator 🐻</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background: #f5f5f5;
      }
      .card {
        border-radius: 1rem;
        overflow: hidden;
      }
      .bear-title {
        font-weight: bold;
        text-transform: uppercase;
      }
      .tag {
        background: #424242;
        color: white;
        border-radius: 20px;
        padding: 0.3em 0.8em;
        font-size: 0.8em;
        text-transform: capitalize;
      }
    </style>
  </head>

  <body>
    <div class="container py-5">
      <div class="row mb-4">
        <div class="col-md-6 offset-md-3">
          <h1 class="text-center mb-3">Grayscale Bear Generator 🐻</h1>
          <p class="text-center text-muted">
            Masukkan ukuran foto untuk melihat <b>beruang hitam putih</b> dari 
            <a href="https://placebear.com" target="_blank">placebear.com</a>
          </p>

          <form id="bearForm" action="" method="GET" class="d-flex shadow p-2 bg-white rounded">
            <input
              type="text"
              id="bearInput"
              name="bear_size"
              class="form-control"
              placeholder="Masukkan ukuran (contoh: 400x400)"
              value="<?= isset($_GET['bear_size']) ? htmlspecialchars($_GET['bear_size']) : '' ?>"
            >
            <button type="submit" id="searchBtn" class="btn btn-dark ms-2" disabled>Search</button>
          </form>
        </div>
      </div>

<?php
  $bear_url = "";
  $error_message = "";

  if (isset($_GET['bear_size']) && !empty(trim($_GET['bear_size']))) {
    // Jika user mengetik ukuran tertentu (contoh: 300x400)
    $size = strtolower(trim($_GET['bear_size']));
    if (preg_match('/^(\d{2,4})x(\d{2,4})$/', $size, $matches)) {
      $width = $matches[1];
      $height = $matches[2];
      // versi grayscale: gunakan /g/ di URL
      $bear_url = "https://placebear.com/g/$width/$height";
    } else {
      $error_message = "Format ukuran salah! Gunakan format seperti 400x400.";
    }
  }

  // Jika ada error
  if (!empty($error_message)) {
    echo "<div class='alert alert-danger text-center'>$error_message</div>";
  }

  // Jika ada foto untuk ditampilkan
  if (!empty($bear_url)) {
?>
      <div class="d-flex justify-content-center">
        <div class="card shadow" style="width: 22rem;">
          <img src="<?= htmlspecialchars($bear_url) ?>" class="card-img-top" alt="Bear Image (Grayscale)">
          <div class="card-body text-center">
            <h5 class="bear-title">Grayscale Bear</h5>
            <p class="card-text text-muted">Ukuran: <?= htmlspecialchars(basename($bear_url)) ?> px</p>
            <span class="tag">Black & White</span>
          </div>
        </div>
      </div>
<?php
  } else {
    echo "<div class='alert alert-info text-center'>
      Masukkan ukuran (contoh: <b>400x400</b>) lalu klik tombol <b>Search</b> untuk melihat foto beruang hitam putih.
    </div>";
  }
?>
    </div>

    <script>
      const input = document.getElementById('bearInput');
      const searchBtn = document.getElementById('searchBtn');

      // Validasi input hanya angka dan 'x'
      input.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9x]/g, '');
        searchBtn.disabled = this.value.trim() === '';
      });
    </script>
  </body>
</html>
