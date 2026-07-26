<?php


require_once "auth.php";

loginCheck();

require_once "koneksi.php";


// data admin

$adminData = mysqli_query(
$conn,
"SELECT * FROM admin_setting 
WHERE username='".$_SESSION['admin']."'
LIMIT 1"
);


$admin = mysqli_fetch_assoc($adminData);


/* TOTAL VARIAN */

$qVarian =
mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM varian"
);

$totalVarian =
mysqli_fetch_assoc($qVarian)['total'];


/* TOTAL PELANGGAN */

$qPelanggan =
mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM pelanggan"
);

$totalPelanggan =
mysqli_fetch_assoc($qPelanggan)['total'];


/* TOTAL PESANAN */

$qPesanan =
mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM pesanan
WHERE status='Pending'"
);

$totalPesanan =
mysqli_fetch_assoc($qPesanan)['total'];


/* TOTAL PENDAPATAN */

$qPendapatan =
mysqli_query(
$conn,
"SELECT SUM(total_bayar) AS total
FROM pesanan
WHERE status='Selesai'
AND DATE(tanggal)=CURDATE()"
);

$dataPendapatan =
mysqli_fetch_assoc($qPendapatan);

$totalPendapatan =
$dataPendapatan['total'] ?? 0;

$qPending = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM pesanan
WHERE status='Pending'"
);

$totalPending =
mysqli_fetch_assoc($qPending)['total'];

/* PRODUK TERLARIS */

$qTerlaris = mysqli_query(
$conn,
"SELECT
nama_varian,
terjual
FROM varian
ORDER BY terjual DESC
LIMIT 5"
);

/* STOK MENIPIS */

$qStok = mysqli_query(
$conn,
"SELECT
nama_varian,
stok
FROM varian
WHERE stok <= 10
ORDER BY stok ASC"
);

/* PESANAN TERBARU */

$qPesananBaru = mysqli_query(
$conn,
"SELECT *
FROM pesanan
ORDER BY id_pesanan DESC
LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin Romana</title>

<link rel="stylesheet" href="css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div id="sidebarOverlay"></div>

<!-- FLOATING BLOBS -->

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="dashboard-container">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">

            <img src="assets/Logo.png" alt="Romana">

            <div>

                <h2>ROMANA</h2>
                <p>Admin Panel</p>

            </div>

        </div>

        <nav class="sidebar-menu">

<?php if(superAdmin()){ ?>

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

<span>
Dashboard
</span>

</a>

<?php } ?>


<a href="varian.php">

<i class="fa-solid fa-bread-slice"></i>

<span>
Kelola Varian
</span>

</a>

<?php if(superAdmin()){ ?>

<a href="paket.php">

<i class="fa-solid fa-box-open"></i>

<span>
Kelola Paket
</span>

</a>

<?php } ?>


<?php if(superAdmin()){ ?>

<a href="homepage.php">

<i class="fa-solid fa-display"></i>

<span>
Kelola Homepage
</span>

</a>

<?php } ?>


<?php if(superAdmin()){ ?>

<a href="pesanan.php">

<i class="fa-solid fa-cart-shopping"></i>

<span>
Kelola Pesanan
</span>

</a>

<a href="promo.php">

<i class="fa-solid fa-ticket"></i>

<span>
Kelola Promo
</span>

</a>

<?php } ?>


<?php if(superAdmin()){ ?>

<a href="laporan.php">

<i class="fa-solid fa-chart-line"></i>

<span>
Laporan
</span>

</a>

<?php } ?>


<a href="pengaturan.php">

<i class="fa-solid fa-gear"></i>

<span>
Pengaturan
</span>

</a>


<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

<span>
Logout
</span>

</a>


</nav>

    </aside>

    <!-- CONTENT -->

    <main class="main-content">

        <button class="mobile-toggle"
onclick="toggleSidebar()">

<i class="fa-solid fa-bars"></i>

</button>

        <!-- HEADER -->

        <header class="topbar">

<div class="welcome">

<h1>
Selamat Datang 👋
</h1>

<p>
Dashboard Administrasi Roti Romana
</p>

</div>


<div class="topbar-right">


<!-- NOTIFIKASI -->

<div class="notification-wrapper">


<button
class="notif-btn"
id="notifBtn">

<i class="fa-solid fa-bell"></i>

<span>
<?= $totalPending ?>
</span>

</button>



<div class="notification-box"
id="notifBox">


<h4>
Notifikasi Baru
</h4>



<?php

$qNotif=mysqli_query(
$conn,
"
SELECT nama_pelanggan
FROM pesanan
WHERE status='Pending'
ORDER BY id_pesanan DESC
LIMIT 7
"
);


while(
$n=mysqli_fetch_assoc($qNotif)
){

?>

<div>

<i class="fa-solid fa-cart-shopping"></i>

Pesanan dari

<b>
<?= htmlspecialchars($n['nama_pelanggan']); ?>
</b>

</div>


<?php } ?>



<?php

$qNotifStok=mysqli_query(
$conn,
"
SELECT nama_varian,stok
FROM varian
WHERE stok <= 10
ORDER BY stok ASC
"
);


while(
$s=mysqli_fetch_assoc($qNotifStok)
){

?>


<div>

<i class="fa-solid fa-box"></i>

Stok

<b>
<?= htmlspecialchars($s['nama_varian']); ?>
</b>

tersisa

<?= $s['stok']; ?>


</div>


<?php } ?>


</div>


</div>




<!-- PROFILE ADMIN -->


<div class="profile-wrapper">


<div class="profile-box"
onclick="toggleProfile()">



<img
src="<?= !empty($admin['foto'])
? '../uploads/profile/'.$admin['foto']
: 'assets/no-image.png'; ?>"
alt="Profile">


<div>

<h4>

<?= htmlspecialchars(
$admin['username']
); ?>

</h4>


<p>

<?= superAdmin() 
? 
"Super Admin"
:
"Admin Staff"
?>

</p>

</div>



<i class="fa-solid fa-chevron-down"></i>


</div>




<div class="profile-dropdown"
id="profileMenu">


<h4>
<?= htmlspecialchars($admin['username']); ?>
</h4>


<p>

<?= superAdmin() 
? 
"Super Admin"
:
"Admin Staff"
?>

</p>


<hr>


<a href="pengaturan.php">

<i class="fa-solid fa-gear"></i>

Pengaturan

</a>


<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>


</div>



</div>


</div>

        </header>

        <!-- HERO -->

        <section class="dashboard-hero">

            <div class="hero-content">

                <h2>
                    Kelola Toko Lebih Mudah
                </h2>

                <p>
                    Pantau penjualan, stok,
                    pelanggan dan promo
                    secara real-time.
                </p>

            </div>

        </section>

        <!-- STATISTIK -->

        <section class="stats-grid">

            <div class="stat-card revenue">

                <i class="fa-solid fa-sack-dollar"></i>

                <div>

                    <span>
                        Pendapatan Hari Ini
                    </span>

                    <h3>
Rp <?= number_format($totalPendapatan,0,",","."); ?>
</h3>

                </div>

            </div>

            <div class="stat-card orders">

                <i class="fa-solid fa-cart-shopping"></i>

                <div>

                    <span>
                        Pesanan Baru
                    </span>

                    <h3>
<?= $totalPesanan ?>
</h3>

                </div>

            </div>

            <a href="varian.php" class="stat-link">

<div class="stat-card products">

    <i class="fa-solid fa-bread-slice"></i>

    <div>

        <span>Produk Aktif</span>

        <h3><?= $totalVarian ?></h3>

    </div>

</div>

</a>

            <div class="stat-card customers">

                <i class="fa-solid fa-users"></i>

                <div>

                    <span>
                        Pelanggan
                    </span>

                   <h3>
<?= $totalPelanggan ?>
</h3>

                </div>

            </div>

        </section>

        <!-- GRAFIK -->

        <section class="chart-card">

            <div class="section-header">

                <h3>
                    Grafik Penjualan
                </h3>

            </div>

            <canvas id="salesChart"></canvas>

        </section>

        <section class="dashboard-extra">


<!-- PESANAN PREMIUM -->

<div class="premium-card">


<h3>
Pesanan Terbaru
</h3>


<table>


<tr>

<th>ID</th>
<th>Pelanggan</th>
<th>Status</th>
<th>Total</th>

</tr>


<?php while($pesanan = mysqli_fetch_assoc($qPesananBaru)){ ?>

<tr>

<td>
#RM<?= $pesanan['id_pesanan']; ?>
</td>

<td>
<?= $pesanan['nama_pelanggan']; ?>
</td>

<td>

<?php

$status = $pesanan['status'];

if($status == "Selesai"){

    echo '<span class="success">Selesai</span>';

}elseif($status == "Diproses"){

    echo '<span class="pending">Diproses</span>';

}else{

    echo '<span class="pending">'.$status.'</span>';

}

?>

</td>

<td>
Rp <?= number_format(
$pesanan['total_bayar'],
0,
",",
"."
); ?>
</td>

</tr>

<?php } ?>


</table>

</div>



<!-- PRODUK TERLARIS -->


<div class="premium-card">


<h3>
Produk Terlaris
</h3>


<ul class="product-list">

<?php

while(
$row =
mysqli_fetch_assoc(
$qTerlaris
)
){

?>

<li>

🍞
<?= $row['nama_varian']; ?>

<b>

<?= $row['terjual']; ?>

Terjual

</b>

</li>

<?php } ?>

</ul>

</div>

<!-- STOK -->


<div class="premium-card stock-warning">


<h3>
Stok Menipis
</h3>


<ul>

<?php

while(
$row =
mysqli_fetch_assoc(
$qStok
)
){

?>

<li>

<?= $row['nama_varian']; ?>

<span>

<?= $row['stok']; ?>
pcs

</span>

</li>

<?php } ?>

</ul>

</div>



<!-- KALENDER -->


<div class="premium-card">


<?php

$qHariIni = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM pesanan
WHERE DATE(tanggal)=CURDATE()"
);

$hariIni =
mysqli_fetch_assoc($qHariIni)['total'];

?>

<h3>
Aktivitas Hari Ini
</h3>

<p>
<?php

$bulan = [
1=>"Januari",
"Februari",
"Maret",
"April",
"Mei",
"Juni",
"Juli",
"Agustus",
"September",
"Oktober",
"November",
"Desember"
];

$tanggal =
date('d')
.' '.
$bulan[date('n')]
.' '.
date('Y');

?>
</p>

<p>
✔ <?= $hariIni; ?> Pesanan Masuk
</p>

<p>
✔ Sistem Berjalan Normal
</p>


</div>

</section>

    </main>

</div>

<script src="js/dashboard.js"></script>

</body>
</html>