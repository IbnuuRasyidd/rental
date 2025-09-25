<?php
include 'data.php';

// ambil mobil dari indexarray (GET)
$mobil = null;
if (isset($_GET['indexarray'])) {
    $id = (int) $_GET['indexarray'];
    if (isset($rentals[$id])) {
        $mobil = $rentals[$id];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Pemesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Form Pemesanan</h5>
    </div>
    <div class="card-body">
      <form id="formPesan" method="post" action="simpan.php">
        <div class="mb-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama Pemesan" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label><br>
          <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
          <input type="radio" name="jk" value="Perempuan"> Perempuan
        </div>

        <div class="mb-3">
          <input type="text" name="noid" class="form-control" placeholder="Nomor Identitas (KTP/SIM)" required>
        </div>

        <div class="mb-3">
          <select name="mobil" id="mobil" class="form-select" required>
            <?php foreach ($rentals as $i => $r) { ?>
              <option value="<?= $i ?>" <?= ($mobil && $mobil[0] == $r[0]) ? 'selected' : '' ?>>
                <?= $r[0] ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <input type="text" id="harga" name="harga" class="form-control" value="<?= $mobil ? number_format($mobil[1], 0, ',', '.') : '' ?>" readonly>
        </div>

        <div class="mb-3">
          <input type="date" name="tglsewa" class="form-control" required>
        </div>

        <div class="mb-3">
          <input type="number" id="lama" name="lama" class="form-control" placeholder="Lama sewa (hari)" required>
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="supir" name="supir" value="100000">
          <label for="supir" class="form-check-label">Termasuk Supir (Rp 100.000/hari)</label>
        </div>

        <div class="mb-3">
          <input type="text" id="total" name="total" class="form-control" placeholder="Total Bayar" readonly>
        </div>

        <div class="d-flex justify-content-between">
          <button type="button" class="btn btn-primary" onclick="hitungTotal()">Hitung Total</button>
          <button type="submit" class="btn btn-success">Simpan</button>
          <a href="index.php" class="btn btn-danger">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function hitungTotal() {
    let harga = parseInt(document.getElementById("harga").value.replace(/\./g,'')) || 0;
    let lama = parseInt(document.getElementById("lama").value) || 0;
    let supir = document.getElementById("supir").checked ? parseInt(document.getElementById("supir").value) : 0;

    let total = (harga * lama) + (supir * lama);
    document.getElementById("total").value = total.toLocaleString("id-ID");
}
</script>

</body>
</html>
