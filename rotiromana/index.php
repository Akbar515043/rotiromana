<?php

require_once "koneksi.php";

$query =
mysqli_query(
$conn,
"SELECT * FROM homepage LIMIT 1"
);

$home =
mysqli_fetch_assoc($query);

$qVarian = mysqli_query(
$conn,
"SELECT *
FROM varian
WHERE status='Aktif'
ORDER BY nama_varian ASC"
);

$qPaket = mysqli_query(
    $conn,
    "SELECT *
     FROM paket
     WHERE status='Aktif'
     ORDER BY id_paket ASC"
);

$paketList = [];

while($row = mysqli_fetch_assoc($qPaket)){
    $paketList[] = $row;
}

mysqli_data_seek($qPaket,0);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Roti Romana</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/animation.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

</head>

<body>

<!-- LOADER -->

<div class="loader">

<div class="loader-logo">
ROTI ROMANA
</div>

</div>

<!-- HEADER -->

<header class="navbar">

<div class="logo">

<img src="images/Logo.png">

<h2>Roti Romana</h2>

</div>

<nav>

<a href="#home">Home</a>
<a href="#menu">Shop</a>
<a href="#about">About</a>
<a href="#contact">Contact</a>

</nav>

<div class="nav-icons">

<a href="order.html" class="cart-icon">

<i class="fa-solid fa-cart-shopping"></i>

<span id="cart-count">
0
</span>

</a>
</div>

</header>

<!-- HERO -->

<section class="hero" id="home">


<div class="hero-text">


<span class="badge">

<?= htmlspecialchars($home['hero_badge']); ?>

</span>


<h1>

<?= htmlspecialchars($home['hero_title']); ?>

</h1>


<p>

<?= htmlspecialchars($home['hero_desc']); ?>

</p>


<?php

$heroBtn1Link =
!empty($home['hero_btn1_link'])
?
$home['hero_btn1_link']
:
"#menu";


$heroBtn2Link =
!empty($home['hero_btn2_link'])
?
$home['hero_btn2_link']
:
"#varian-roti";

?>

<div class="hero-buttons">


<a 
href="<?= $heroBtn1Link; ?>"
class="btn-primary">

<?= htmlspecialchars($home['hero_btn1']); ?>

</a>


<a 
href="<?= $heroBtn2Link; ?>"
class="btn-secondary">

<?= htmlspecialchars($home['hero_btn2']); ?>

</a>


</div>


</div>





<div class="hero-slider">


<div class="slides">



<div class="slide active">

<img 
src="../uploads/<?= $home['hero_image1']; ?>">

</div>



<div class="slide">

<img 
src="../uploads/<?= $home['hero_image2']; ?>">

</div>



<div class="slide">

<img 
src="../uploads/<?= $home['hero_image3']; ?>">

</div>



</div>



<button class="slider-btn prev">

<i class="fa-solid fa-chevron-left"></i>

</button>



<button class="slider-btn next">

<i class="fa-solid fa-chevron-right"></i>

</button>



<div class="slider-dots">


<span class="dot active"></span>

<span class="dot"></span>

<span class="dot"></span>


</div>


</div>



</section>

<!-- FEATURES -->

<section class="features">

<div class="feature-box">

<i class="fa-solid fa-bread-slice"></i>

<h3>Fresh Everyday</h3>

<p>
Diproduksi fresh setiap hari.
</p>

</div>

<div class="feature-box">

<i class="fa-solid fa-heart"></i>

<h3>Premium Quality</h3>

<p>
Bahan premium berkualitas tinggi.
</p>

</div>

<div class="feature-box">

<i class="fa-solid fa-truck-fast"></i>

<h3>Fast Delivery</h3>

<p>
Pengiriman cepat dan aman.
</p>

</div>

</section>

<section class="promo-modern-section">

<div class="promo-header">

    <span class="promo-section-badge">

        ✨ Promo Spesial Romana

    </span>

    <h2>

        Penawaran Terbaik Untuk
        Pecinta Roti Romana

    </h2>

    <p>

        Nikmati berbagai promo menarik,
        diskon spesial, gratis ongkir,
        dan penawaran terbatas yang hanya
        tersedia untuk pelanggan setia kami.

    </p>

</div>

<div class="promo-glow glow1"></div>
<div class="promo-glow glow2"></div>

<div class="promo-layout">

    <!-- VIDEO PROMO -->

    <div class="promo-video-card">

        <span class="promo-badge">
            <?= $home['video_badge']; ?>
        </span>

        <video autoplay muted loop playsinline>

            <source
src="../uploads/<?= $home['video']; ?>"
type="video/mp4">

        </video>

        <div class="video-overlay">

            <h3>
<?= $home['video_title']; ?>
</h3>

            <p>
<?= $home['video_subtitle']; ?>
</p>

        </div>

    </div>

    <!-- BANNER -->

    <div class="promo-banner-grid">

        <div class="promo-banner-card">

            <span class="banner-tag">

<?= $home['banner1_tag']; ?>

</span>


<h2>

<?= $home['banner1_title']; ?>

</h2>


<p>

<?= $home['banner1_desc']; ?>

</p>

        </div>

        <div class="promo-banner-card">

            <span class="banner-tag">
                <?= $home['banner2_tag']; ?>
            </span>

            <h2><?= $home['banner2_title']; ?></h2>

            <p>
                <?= $home['banner2_desc']; ?>
            </p>


        </div>

        <div class="promo-banner-card full-width">

            <span class="banner-tag">
                <?= $home['banner3_tag']; ?>
            </span>

            <h2>
                <?= $home['banner3_title']; ?>
            </h2>


        </div>

    </div>

</div>

</section>

<!-- ABOUT -->

<section class="about-modern" id="about">

<div class="about-bg-glow"></div>

<div class="section-title-center">

<span>Tentang Kami</span>

<h2>
Roti Romana
</h2>

<p>

Menghadirkan roti berkualitas premium
dengan bahan pilihan dan proses produksi
yang higienis setiap hari.

</p>

</div>

<div class="about-content">

<div class="about-image">

<img 
src="../uploads/<?= $home['about_image']; ?>">

<div class="about-floating-card">

<?= $home['about_rating']; ?>

</div>

</div>

<div class="about-info">

<h3>

<?= $home['about_heading']; ?>

</h3>

<p>

<?= $home['about_text']; ?>

</p>

<div class="about-feature-list">

<div class="feature-item">

<i class="fa-solid fa-bread-slice"></i>

<span>
<?= $home['about_desc']; ?>
</span>

</div>

<div class="feature-item">

<i class="fa-solid fa-award"></i>

<span>
<?= $home['feature1']; ?>
</span>

</div>

<div class="feature-item">

<i class="fa-solid fa-heart"></i>

<span>
<?= $home['feature2']; ?>
</span>

</div>

<div class="feature-item">

<i class="fa-solid fa-heart"></i>

<span>
<?= $home['feature3']; ?>
</span>

</div>

</div>

</div>

<div class="about-stats">

<div class="stat-card">
    <h3>
<?= $home['stat1_number']; ?>
</h3>

<p>
<?= $home['stat1_text']; ?>
</p>
</div>

<div class="stat-card">
    <?= $home['stat2_number']; ?>

<?= $home['stat2_text']; ?>
</div>

<div class="stat-card">
    <?= $home['stat3_number']; ?>

<?= $home['stat3_text']; ?>
</div>

</div>

<div class="about-shape shape1"></div>
<div class="about-shape shape2"></div>
<div class="about-shape shape3"></div>

</section>

<!-- PROMO SECTION -->

<section class="promo-section" id="promo">

<div class="promo-title">

<span>PENAWARAN SPESIAL</span>

<h2>Rasa Manis yang Tak Terlupakan</h2>

<p>
Setiap gigitan dibuat dengan bahan premium,
lembut, fresh, dan penuh cinta.
</p>

</div>

<div class="promo-grid">

<!-- LEFT BIG BANNER -->

<div class="promo-big card-hover">

<img 
src="../uploads/<?= $home['promo_big_image']; ?>">

<div class="promo-overlay">

<span class="promo-label">
<?= $home['promo_big_label']; ?>
</span>

<h3>
<?= $home['promo_big_title']; ?>
</h3>

<p>
<?= $home['promo_big_desc']; ?>
</p>

<a href="#menu" class="promo-btn">
    <?= htmlspecialchars($home['promo_button']); ?>
</a>

</div>

</div>

<!-- RIGHT SIDE -->

<div class="promo-right">

<div class="discount-box glow-box">

<h1>

<?= $home['promo_discount']; ?>

</h1>

<p><?= $home['promo_discount_title']; ?></p>

<span><?= $home['promo_discount_subtitle']; ?></span>

</div>

<div class="food-box card-hover">

<img 
src="../uploads/<?= $home['promo_small1']; ?>">

</div>

<a href="#menu" class="order-box">

    <i class="fas fa-bag-shopping"></i>

    <h4>PESAN SEKARANG</h4>

</a>

<div class="food-box card-hover">

<img 
src="../uploads/<?= $home['promo_small2']; ?>"> 

</div>

</div>

</div>

<!-- INFO BAR -->

<div class="promo-info">

<div>🥐 100% Bahan Premium</div>

<div>🚚 Pengiriman Cepat</div>

<div>💖 Fresh Setiap Hari</div>

<div>⭐ 500+ Pelanggan Puas</div>

</div>

</section>

<!-- PRODUCTS -->

<section class="products" id="menu">

<div class="order-notice">

    <div class="notice-icon">
        <i class="fa-solid fa-circle-info"></i>
    </div>

    <div class="notice-content">

        <h3>Cara Pemesanan</h3>

        <p>
            Pilih paket terlebih dahulu dan tentukan jumlah paket yang ingin dibeli.
            Setelah itu klik tombol <b>Pilih Roti</b> untuk memilih varian roti yang diinginkan.
        </p>

    </div>

</div>

    <!-- PACKAGE SECTION -->

<section class="package-section">

<div class="section-title">

<h2>Pilih Paket Pembelian</h2>

<p>
Semua roti dijual dalam bentuk paket premium.
</p>

</div>

<div class="package-grid">

<?php

$no = 1;

foreach($paketList as $paket){

?>

<div class="package-card
<?= $paket['nama_paket']=="Kotak Besar" ? "premium-package" : ""; ?>"

data-id="<?= $paket['id_paket']; ?>"
data-nama="<?= htmlspecialchars($paket['nama_paket']); ?>"
data-isi="<?= $paket['isi_roti']; ?>"
data-harga="<?= $paket['harga']; ?>">

<?php if($no==2){ ?>
<div class="best-badge">
BEST SELLER
</div>
<?php } ?>

<div class="package-icon">
<?= $no==1 ? "📦" : "🎁"; ?>
</div>

<h3>
<?= htmlspecialchars($paket['nama_paket']); ?>
</h3>

<h1>
Rp <?= number_format($paket['harga'],0,",","."); ?>
</h1>

<ul>

<li>
Isi <?= $paket['isi_roti']; ?> Roti
</li>

<li>Kemasan Premium</li>

<li>Fresh Setiap Hari</li>

<li>
<?= $no==1 ? "Cocok Untuk Cemilan" : "Cocok Untuk Keluarga"; ?>
</li>

</ul>

<div class="package-bottom">

<div class="package-qty">

<button onclick="packageMinus(this)">-</button>

<span
class="qty"
data-isi="<?= $paket['isi_roti']; ?>"
data-id="<?= $paket['id_paket']; ?>">
0
</span>

<button onclick="packagePlus(this)">+</button>

</div>

</div>

</div>

<?php
$no++;
}
?>

</div>

<div class="package-action">

    <button class="choose-bread-btn"
    onclick="choosePackage()">

        Pilih Roti

    </button>

</div>

</section>

<div class="section-title" id="varian-roti">

<h2>Varian Roti Romana</h2>

<p class="product-desc">
Produk bakery premium pilihan pelanggan.
</p>

</div>

<div class="bread-limit-info">

    <h3>🍞 Informasi Pemesanan</h3>

    <p>
        Anda dapat memilih maksimal
        <b id="maxBread">0</b> roti
    </p>

    <p>
        Dipilih:
        <b id="selectedBread">0</b>
        /
        <b id="maxBread2">0</b>
    </p>

    <div class="progress-wrapper">

        <div class="progress-bar"
        id="progressBar">

        </div>

    </div>

</div>

<div class="selected-package-info"
id="selectedPackageInfo">

📦 Silakan pilih paket terlebih dahulu untuk membuka daftar produk.

<p>
Roti dipilih:
<span id="selectedBread2">0</span>
/
<span id="maxBreadInfo">0</span>
</p>

<div class="progress">
    <div id="progressBar"></div>
</div>

</div>

<div class="limit-warning">

⚠ Jumlah roti sudah mencapai batas paket yang Anda pesan.

</div>

<div
class="product-grid products-locked"
id="productGrid">

<?php
while($roti =
mysqli_fetch_assoc($qVarian)){
?>

<div class="product-card <?= $roti['stok'] <= 0 ? 'out-stock' : ''; ?>">

<img
src="../uploads/<?= htmlspecialchars($roti['gambar']); ?>"
alt="<?= htmlspecialchars($roti['nama_varian']); ?>">

<div class="product-content">

<h3>
<?= $roti['nama_varian']; ?>
</h3>

<p class="product-desc">

<?= $roti['deskripsi']; ?>

</p>

<?php if($roti['stok'] > 0){ ?>

<div class="stock available">

<i class="fa-solid fa-circle-check"></i>

Stok
<?= $roti['stok']; ?>

</div>

<?php }else{ ?>

<div class="stock unavailable">

<i class="fa-solid fa-circle-xmark"></i>

Stok Habis

</div>

<?php } ?>

</div>

<div class="product-bottom">

<?php if($roti['stok'] > 0){ ?>

<div class="qty-control">

<button onclick="breadMinus(this)">−</button>

<span class="bread-qty">0</span>

<button onclick="breadPlus(this)">+</button>

</div>

<button
class="add-cart"
onclick="addProduct()">

<i class="fa-solid fa-cart-shopping"></i>
Cek Keranjang

</button>

<?php } else { ?>

<div class="qty-control disabled">

<button
type="button"
onclick="stokHabis()"
disabled>-</button>

<span class="bread-qty">0</span>

<button
type="button"
onclick="stokHabis()"
disabled>+</button>

</div>

<button
class="add-cart disabled"
type="button"
onclick="stokHabis()">

<i class="fa-solid fa-ban"></i>
Stok Habis

</button>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="footer" id="contact">


<div class="footer-container">



<div class="footer-col">


<div class="footer-logo">


<img 
src="../uploads/<?= $home['footer_logo']; ?>">



<h2>

<?= htmlspecialchars($home['footer_brand']); ?>

</h2>


</div>




<p>

<?= htmlspecialchars($home['footer_desc']); ?>

</p>



</div>





<div class="footer-col">


<h3>
Hubungi Kami
</h3>



<ul>


<li>

<i class="fa-solid fa-location-dot"></i>

<?= $home['footer_address']; ?>

</li>



<li>

<i class="fa-solid fa-phone"></i>

<?= $home['footer_phone']; ?>

</li>



<li>

<i class="fa-solid fa-envelope"></i>

<?= $home['footer_email']; ?>

</li>


</ul>


</div>





<div class="footer-col">


<h3>
Ikuti Kami
</h3>



<div class="social-icons">


<a href="<?= $home['footer_whatsapp']; ?>">

<i class="fa-brands fa-whatsapp"></i>

</a>



<a href="<?= $home['footer_instagram']; ?>">

<i class="fa-brands fa-instagram"></i>

</a>



<a href="<?= $home['footer_tiktok']; ?>">

<i class="fa-brands fa-tiktok"></i>

</a>



</div>


</div>




</div>



<div class="footer-bottom">


<?= htmlspecialchars($home['footer_copyright']); ?>


</div>



</footer>

<!-- SCRIPT -->

<script src="js/config.js"></script>

<script>

const PACKAGE_DATA =
<?= json_encode($paketList, JSON_UNESCAPED_UNICODE); ?>;

</script>

<script src="js/app.js"></script>
<script src="js/cart.js"></script>
<script src="js/animation.js"></script>

<script>

function updateCartCount(){

    let cart =
    JSON.parse(
        localStorage.getItem("cart")
    ) || [];


    let total = 0;


    cart.forEach(item=>{


        // abaikan data paket
        if(
            item.name !== "Kotak Kecil" &&
            item.name !== "Kotak Besar"
        ){

            total += item.qty;

        }


    });


    const cartCount =
    document.getElementById(
        "cart-count"
    );


    if(cartCount){

        cartCount.innerText = total;

    }


}


// jalankan saat halaman dibuka
updateCartCount();


// update otomatis ketika kembali dari halaman order
window.addEventListener(
"storage",
function(){

    updateCartCount();

});

</script>

</body>
</html>