<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: index.php");
    exit;
}
$id = $_GET['ps'] ?? 0;

$rentalps = [
    ["Playstation 3", "Deskripsi playstation 3", 7000, "ps3.png"],
    ["Playstation 4", "Deskripsi playstation 4", 10000, "ps4.png"],
    ["Playstation 5", "Deskripsi playstation 5", 15000, "ps5.png"],
];

$pilps = $_POST['pilps'] ?? $id;
if (!isset($rentalps[$pilps])) {
    $pilps = 0;
}

$pilharga = $rentalps[$pilps][2]; // harga per jam

$error = "";
$hargatotal = 0;
$snack = isset($_POST['snack']) ? 20000 : 0;

// ambil nama, tanggal, jk, durasi, no identitas
$nama = $_POST['nama'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$jk = $_POST['jk'] ?? '';
$durasi = $_POST['durasi'] ?? '';
$no_identitas = $_POST['no_identitas'] ?? "";

// ambil kode voucher
$kode_voucher = strtoupper(trim($_POST['kode_voucher'] ?? ""));

// Proses hitung total / simpan (validasi jalan di dua tombol)
if (isset($_POST['hitungtotal']) || isset($_POST['simpan'])) {

    // Validasi no identitas harus 16 digit angka
    if (!preg_match('/^[0-9]{16}$/', $no_identitas)) {
        $error = "No identitas harus terdiri dari 16 digit angka (tidak boleh kurang/lebih).";
    }
    // Validasi durasi
    elseif ($durasi === "" || $durasi <= 0) {
        $error = "Durasi sewa harus diisi dan minimal 1 jam.";
    }
    else {
        // total awal
        $hargatotal = $pilharga * $durasi;

        // diskon 10% jika durasi > 5 jam
        if ($durasi > 5) {
            $hargatotal -= 0.10 * $hargatotal;
        }

        // VOUCHER: pesan minimal 3 jam gratis 1 jam
        if ($kode_voucher === "NADIR" && $durasi >= 3) {
            $hargatotal -= $pilharga; 
        }

        // tambah snack (20.000) jika dipilih
        $hargatotal += $snack;

        // kalau klik simpan dan tidak ada error -> simpan
        if (isset($_POST['simpan'])) {
            echo "<script>
                alert('Data berhasil disimpan!');
                window.location.href='landing.php';
            </script>";
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Perawatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-secondary-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Rental Playstation</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="transaksi.php">Transaksi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card bg-secondary-subtle">
            <div class="card-header">
                Detail Transaksi
            </div>

            <div class="card-body">

                <!-- TAMPILKAN ERROR -->
                <?php if ($error) { ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php } ?>

                <form method="post">

                    <!-- input nama pemesan -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap"
                            value="<?= htmlspecialchars($nama) ?>" required>
                    </div>

                    <!-- input jenis kelamin -->
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label><br>
                        <input type="radio" name="jk" value="Laki-laki" <?= ($jk == "Laki-laki") ? 'checked' : '' ?>> Laki-laki
                        <input type="radio" name="jk" value="Perempuan" <?= ($jk == "Perempuan") ? 'checked' : '' ?>> Perempuan
                    </div>

                    <!-- input no indentitas -->
                    <div class="mb-3">
                        <label class="form-label">No Identitas</label>
                        <input type="text" class="form-control" name="no_identitas" maxlength="16"
                            minlength="16" pattern="[0-9]{16}" title="No identitas harus 16 digit angka"
                            value="<?= htmlspecialchars($no_identitas) ?>" required>
                    </div>

                    <select class="form-select mb-3" name="pilps" onchange="this.form.submit()">
                        <?php foreach ($rentalps as $index => $tampil) { ?>
                            <option value="<?= $index ?>" <?= ($index == $pilps) ? 'selected' : '' ?>>
                                <?= $tampil[0] ?>
                            </option>
                        <?php } ?>
                    </select>

                    <!-- input harga ps -->
                    <div class="mb-3">
                        <input type="text" class="form-control" value="<?= $pilharga ?>" readonly>
                    </div>

                    <!-- input tanggal sewa ps -->
                    <div class="mb-3">
                        <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" required>
                    </div>

                    <!-- input durasi sewa ps -->
                    <div class="mb-3">
                        <input type="number" class="form-control" name="durasi" placeholder="Durasi Sewa (jam)"
                            value="<?= htmlspecialchars($durasi) ?>" min="0" step="1" required>
                    </div>

                    <!-- input kode voucher -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="kode_voucher"
                            placeholder="Kode Voucher"
                            value="<?= htmlspecialchars($kode_voucher) ?>">
                    </div>

                    <!-- checkbox jika tambahan snack -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="snack" id="snack"
                            <?= isset($_POST['snack']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="snack">
                            Tambah Snack (+ Rp 20.000)
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Total Bayar</label>
                        <input type="text" class="form-control fw-bold text-success"
                            value="<?= $hargatotal ? 'Rp ' . number_format($hargatotal, 0, ',', '.') : '' ?>" readonly>
                    </div>

                    <!-- tombol hitung total -->
                    <button type="submit" class="btn btn-primary mb-3" name="hitungtotal">Hitung Total</button>

                    <!-- Tombol simpan -->
                    <button type="submit" name="simpan" class="btn btn-success mb-3">Simpan</button>

                    <!-- Tombol cancel -->
                    <a href="landing.php" class="btn btn-danger mb-3">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
