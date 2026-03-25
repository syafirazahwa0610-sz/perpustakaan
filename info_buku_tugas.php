<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Buku Perpustakaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h1 class="mb-4">Informasi Buku Perpustakaan</h1>

<?php
// Buku 1
$judul1 = "Pemrograman PHP Modern";
$pengarang1 = "Rudi Hartono";
$penerbit1 = "Informatika";
$tahun1 = 2022;
$isbn1 = "978-602-1111-22-3";
$harga1 = 120000;
$stok1 = 7;
$kategori1 = "Programming";
$bahasa1 = "Indonesia";
$halaman1 = 450;
$berat1 = 500;

// Buku 2
$judul2 = "MySQL Database Administration";
$pengarang2 = "Andi Pratama";
$penerbit2 = "Elex Media";
$tahun2 = 2021;
$isbn2 = "978-602-3333-44-5";
$harga2 = 110000;
$stok2 = 5;
$kategori2 = "Database";
$bahasa2 = "Inggris";
$halaman2 = 380;
$berat2 = 480;

// Buku 3
$judul3 = "Modern Web Design";
$pengarang3 = "John Carter";
$penerbit3 = "TechPress";
$tahun3 = 2023;
$isbn3 = "978-111-2222-33-4";
$harga3 = 135000;
$stok3 = 6;
$kategori3 = "Web Design";
$bahasa3 = "Inggris";
$halaman3 = 320;
$berat3 = 450;

// Buku 4
$judul4 = "Laravel untuk Pemula";
$pengarang4 = "Budi Raharjo";
$penerbit4 = "Informatika";
$tahun4 = 2023;
$isbn4 = "978-602-5555-66-7";
$harga4 = 125000;
$stok4 = 8;
$kategori4 = "Programming";
$bahasa4 = "Indonesia";
$halaman4 = 400;
$berat4 = 520;

// fungsi badge kategori
function badgeKategori($kategori){
if($kategori == "Programming"){
return "bg-success";
}elseif($kategori == "Database"){
return "bg-warning";
}else{
return "bg-info";
}
}
?>

<div class="row">

<!-- Buku 1 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-primary text-white d-flex justify-content-between">
<h5 class="mb-0"><?php echo $judul1; ?></h5>
<span class="badge <?php echo badgeKategori($kategori1); ?>"><?php echo $kategori1; ?></span>
</div>

<div class="card-body">
<table class="table table-borderless">
<tr><th>Pengarang</th><td>: <?php echo $pengarang1; ?></td></tr>
<tr><th>Penerbit</th><td>: <?php echo $penerbit1; ?></td></tr>
<tr><th>Tahun Terbit</th><td>: <?php echo $tahun1; ?></td></tr>
<tr><th>ISBN</th><td>: <?php echo $isbn1; ?></td></tr>
<tr><th>Bahasa</th><td>: <?php echo $bahasa1; ?></td></tr>
<tr><th>Halaman</th><td>: <?php echo $halaman1; ?> halaman</td></tr>
<tr><th>Berat</th><td>: <?php echo $berat1; ?> gram</td></tr>
<tr><th>Harga</th><td>: Rp <?php echo number_format($harga1,0,",","."); ?></td></tr>
<tr><th>Stok</th><td>: <?php echo $stok1; ?> buku</td></tr>
</table>
</div>
</div>
</div>

<!-- Buku 2 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-primary text-white d-flex justify-content-between">
<h5 class="mb-0"><?php echo $judul2; ?></h5>
<span class="badge <?php echo badgeKategori($kategori2); ?>"><?php echo $kategori2; ?></span>
</div>

<div class="card-body">
<table class="table table-borderless">
<tr><th>Pengarang</th><td>: <?php echo $pengarang2; ?></td></tr>
<tr><th>Penerbit</th><td>: <?php echo $penerbit2; ?></td></tr>
<tr><th>Tahun Terbit</th><td>: <?php echo $tahun2; ?></td></tr>
<tr><th>ISBN</th><td>: <?php echo $isbn2; ?></td></tr>
<tr><th>Bahasa</th><td>: <?php echo $bahasa2; ?></td></tr>
<tr><th>Halaman</th><td>: <?php echo $halaman2; ?> halaman</td></tr>
<tr><th>Berat</th><td>: <?php echo $berat2; ?> gram</td></tr>
<tr><th>Harga</th><td>: Rp <?php echo number_format($harga2,0,",","."); ?></td></tr>
<tr><th>Stok</th><td>: <?php echo $stok2; ?> buku</td></tr>
</table>
</div>
</div>
</div>

<!-- Buku 3 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-primary text-white d-flex justify-content-between">
<h5 class="mb-0"><?php echo $judul3; ?></h5>
<span class="badge <?php echo badgeKategori($kategori3); ?>"><?php echo $kategori3; ?></span>
</div>

<div class="card-body">
<table class="table table-borderless">
<tr><th>Pengarang</th><td>: <?php echo $pengarang3; ?></td></tr>
<tr><th>Penerbit</th><td>: <?php echo $penerbit3; ?></td></tr>
<tr><th>Tahun Terbit</th><td>: <?php echo $tahun3; ?></td></tr>
<tr><th>ISBN</th><td>: <?php echo $isbn3; ?></td></tr>
<tr><th>Bahasa</th><td>: <?php echo $bahasa3; ?></td></tr>
<tr><th>Halaman</th><td>: <?php echo $halaman3; ?> halaman</td></tr>
<tr><th>Berat</th><td>: <?php echo $berat3; ?> gram</td></tr>
<tr><th>Harga</th><td>: Rp <?php echo number_format($harga3,0,",","."); ?></td></tr>
<tr><th>Stok</th><td>: <?php echo $stok3; ?> buku</td></tr>
</table>
</div>
</div>
</div>

<!-- Buku 4 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-primary text-white d-flex justify-content-between">
<h5 class="mb-0"><?php echo $judul4; ?></h5>
<span class="badge <?php echo badgeKategori($kategori4); ?>"><?php echo $kategori4; ?></span>
</div>

<div class="card-body">
<table class="table table-borderless">
<tr><th>Pengarang</th><td>: <?php echo $pengarang4; ?></td></tr>
<tr><th>Penerbit</th><td>: <?php echo $penerbit4; ?></td></tr>
<tr><th>Tahun Terbit</th><td>: <?php echo $tahun4; ?></td></tr>
<tr><th>ISBN</th><td>: <?php echo $isbn4; ?></td></tr>
<tr><th>Bahasa</th><td>: <?php echo $bahasa4; ?></td></tr>
<tr><th>Halaman</th><td>: <?php echo $halaman4; ?> halaman</td></tr>
<tr><th>Berat</th><td>: <?php echo $berat4; ?> gram</td></tr>
<tr><th>Harga</th><td>: Rp <?php echo number_format($harga4,0,",","."); ?></td></tr>
<tr><th>Stok</th><td>: <?php echo $stok4; ?> buku</td></tr>
</table>
</div>
</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>