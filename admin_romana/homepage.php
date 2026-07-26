<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require "auth.php";


if(!superAdmin()){

die("Akses ditolak");

}

require_once "koneksi.php";

$data = mysqli_query(
    $conn,
    "SELECT * FROM homepage LIMIT 1"
);

$home = mysqli_fetch_assoc($data);

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kelola Homepage</title>

<link rel="stylesheet" href="css/homepage.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<a href="dashboard.php" class="back-btn dashboard-link">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="page-container">

<div class="page-header">

<h1>

<i class="fa-solid fa-display"></i>

Kelola Homepage

</h1>

<?php

if(isset($_GET['success'])){

?>

<div class="success-box">

✅ Homepage berhasil diperbarui.

</div>

<?php } ?>

<p>

Atur seluruh tampilan halaman utama Website Romana.

</p>

</div>

<form

action="simpan_homepage.php"
method="POST"
enctype="multipart/form-data">

<div class="tab-menu">

<button type="button" class="tab active"
onclick="openTab('video',this)">
🎥 Video
</button>

<button type="button" class="tab"
onclick="openTab('banner',this)">
🖼 Banner
</button>

<button type="button" class="tab"
onclick="openTab('about',this)">
🏢 About
</button>

<button type="button" class="tab"
onclick="openTab('promo',this)">
🎁 Promo
</button>

<button type="button" class="tab"
onclick="openTab('hero',this)">
🏠 Hero
</button>

<button type="button" class="tab"
onclick="openTab('footer',this)">
🦶 Footer
</button>

</div>

<div class="tab-content">

<div 
class="card-section tab-panel"
id="video">


<h2>
🎥 Video Promo Homepage
</h2>

<div class="form-group">

<label>
Badge Video
</label>

<input 
type="text"
name="video_badge"
value="<?= htmlspecialchars($home['video_badge'] ?? ''); ?>">

<label>
Judul Video
</label>

<input 
type="text"
name="video_title"
value="<?= htmlspecialchars($home['video_title'] ?? ''); ?>">


<label>
Sub Judul
</label>

<input 
type="text"
name="video_subtitle"
value="<?= htmlspecialchars($home['video_subtitle'] ?? ''); ?>">

<div class="form-group">

<label>

Upload Video Baru

</label>

<input
type="file"
id="videoUpload"
name="video"
accept="video/mp4,video/webm,video/ogg">

</div>

<?php
if(!empty($home['video'])){
?>

<div class="video-preview">

<video 
id="videoPreview"
controls
playsinline>

<source
src="../uploads/<?= $home['video']; ?>"
type="video/mp4">

</video>

</div>

<?php } ?>

<button
class="btn-save"
type="submit">

💾 Simpan Perubahan

</button>

</div>

</div>

<div
class="card-section tab-panel"
id="banner"
style="display:none;">

<h2>🖼 Banner Homepage</h2>


<!-- ========================= -->
<!-- BANNER 1 -->
<!-- ========================= -->

<h3>Banner 1</h3>

<div class="form-group">

<label>Tag</label>

<input
type="text"
name="banner1_tag"
value="<?= htmlspecialchars($home['banner1_tag']); ?>">

<label>Judul</label>

<input
type="text"
name="banner1_title"
value="<?= htmlspecialchars($home['banner1_title']); ?>">

<label>Deskripsi</label>

<textarea
name="banner1_desc"
rows="3"><?= htmlspecialchars($home['banner1_desc']); ?></textarea>

<label>Upload Gambar</label>

<input
type="file"
id="banner1Upload"
name="banner1"
accept="image/*">

<div class="image-preview">

<img
id="banner1Preview"
src="<?= !empty($home['banner1_image'])
?
'../uploads/'.$home['banner1_image']
:
'assets/no-image.png'; ?>">

</div>

</div>

<hr>



<!-- ========================= -->
<!-- BANNER 2 -->
<!-- ========================= -->

<h3>Banner 2</h3>

<div class="form-group">

<label>Tag</label>

<input
type="text"
name="banner2_tag"
value="<?= htmlspecialchars($home['banner2_tag']); ?>">

<label>Judul</label>

<input
type="text"
name="banner2_title"
value="<?= htmlspecialchars($home['banner2_title']); ?>">

<label>Deskripsi</label>

<textarea
name="banner2_desc"
rows="3"><?= htmlspecialchars($home['banner2_desc']); ?></textarea>

<label>Upload Gambar</label>

<input
type="file"
id="banner2Upload"
name="banner2"
accept="image/*">

<div class="image-preview">

<img
id="banner2Preview"
src="<?= !empty($home['banner2_image'])
?
'../uploads/'.$home['banner2_image']
:
'assets/no-image.png'; ?>">

</div>

</div>

<hr>



<!-- ========================= -->
<!-- BANNER 3 -->
<!-- ========================= -->

<h3>Banner Flash Sale</h3>

<div class="form-group">

<label>Tag</label>

<input
type="text"
name="banner3_tag"
value="<?= htmlspecialchars($home['banner3_tag']); ?>">

<label>Judul</label>

<input
type="text"
name="banner3_title"
value="<?= htmlspecialchars($home['banner3_title']); ?>">

<label>Upload Gambar</label>

<input
type="file"
id="banner3Upload"
name="banner3"
accept="image/*">

<div class="image-preview">

<img
id="banner3Preview"
src="<?= !empty($home['banner3_image'])
?
'../uploads/'.$home['banner3_image']
:
'assets/no-image.png'; ?>">

</div>

</div>


<button
class="btn-save"
type="submit">

💾 Simpan Banner

</button>

</div>

<!-- ABOUT PANEL -->

<div
class="card-section tab-panel"
id="about"
style="display:none;">

<h2>
🏢 About Homepage
</h2>


<div class="form-group">


<label>Judul About</label>

<input
type="text"
name="about_title"
value="<?= htmlspecialchars($home['about_title'] ?? '') ?>">



<label>Deskripsi About</label>

<textarea
name="about_desc"
rows="4"><?= htmlspecialchars($home['about_desc'] ?? '') ?></textarea>



<label>Foto About</label>

<input
type="file"
id="aboutUpload"
name="about_image"
accept="image/*">



<div class="image-preview landscape">

<img
id="aboutPreview"
src="<?= 
!empty($home['about_image'])
?
'../uploads/'.$home['about_image']
:
'assets/no-image.png'
?>">

</div>



<label>Rating</label>

<input
type="text"
name="about_rating"
value="<?= htmlspecialchars($home['about_rating'] ?? '') ?>">



<label>Heading</label>

<input
type="text"
name="about_heading"
value="<?= htmlspecialchars($home['about_heading'] ?? '') ?>">



<label>Teks About</label>

<textarea
name="about_text"
rows="5"><?= htmlspecialchars($home['about_text'] ?? '') ?></textarea>



<label>Feature 1</label>

<input
type="text"
name="feature1"
value="<?= htmlspecialchars($home['feature1'] ?? '') ?>">



<label>Feature 2</label>

<input
type="text"
name="feature2"
value="<?= htmlspecialchars($home['feature2'] ?? '') ?>">



<label>Feature 3</label>

<input
type="text"
name="feature3"
value="<?= htmlspecialchars($home['feature3'] ?? '') ?>">



<hr>


<h3>Statistik</h3>


<label>Stat 1</label>

<input
type="text"
name="stat1_number"
value="<?= htmlspecialchars($home['stat1_number'] ?? '') ?>">


<input
type="text"
name="stat1_text"
value="<?= htmlspecialchars($home['stat1_text'] ?? '') ?>">



<label>Stat 2</label>

<input
type="text"
name="stat2_number"
value="<?= htmlspecialchars($home['stat2_number'] ?? '') ?>">


<input
type="text"
name="stat2_text"
value="<?= htmlspecialchars($home['stat2_text'] ?? '') ?>">



<label>Stat 3</label>

<input
type="text"
name="stat3_number"
value="<?= htmlspecialchars($home['stat3_number'] ?? '') ?>">


<input
type="text"
name="stat3_text"
value="<?= htmlspecialchars($home['stat3_text'] ?? '') ?>">



</div>


<button
class="btn-save"
type="submit">

💾 Simpan About

</button>

</div>

<!-- PROMO PANEL -->


<div
class="card-section tab-panel"
id="promo"
style="display:none;">


<h2>
🎁 Promo Homepage
</h2>



<div class="promo-preview-grid">



<div class="promo-preview-card big">

<img
id="promoBigPreview"
src="<?= !empty($home['promo_big_image']) 
? '../uploads/'.$home['promo_big_image'] : 
'assets/no-image.png'; ?>">


<span>
Promo Utama
</span>

</div>



<div class="promo-preview-card">

<img
id="promoSmall1Preview"
src="<?= 
!empty($home['promo_small1'])
?
'../uploads/'.$home['promo_small1']
:
'assets/no-image.png'
?>">


<span>
Promo Mini 1
</span>

</div>



<div class="promo-preview-card">

<img
id="promoSmall2Preview"
src="<?= 
!empty($home['promo_small2'])
?
'../uploads/'.$home['promo_small2']
:
'assets/no-image.png'
?>">


<span>
Promo Mini 2
</span>

</div>


</div>




<div class="form-group">


<label>
Upload Promo Utama
</label>


<input
type="file"
id="promoBigUpload"
name="promo_big_image"
accept="image/*">


<label>
Label Promo
</label>

<input
type="text"
name="promo_big_label"
value="<?= htmlspecialchars($home['promo_big_label'] ?? '') ?>">



<label>
Judul Promo
</label>

<input
type="text"
name="promo_big_title"
value="<?= htmlspecialchars($home['promo_big_title'] ?? '') ?>">



<label>
Deskripsi Promo
</label>

<textarea
name="promo_big_desc"
rows="4"><?= htmlspecialchars($home['promo_big_desc'] ?? '') ?></textarea>




<label>
Tombol
</label>

<input
type="text"
name="promo_button"
value="<?= htmlspecialchars($home['promo_button'] ?? '') ?>">



<hr>


<h3>
🔥 Diskon
</h3>


<label>
Nominal Diskon
</label>


<input
type="text"
name="promo_discount"
value="<?= htmlspecialchars($home['promo_discount'] ?? '') ?>">



<label>
Judul Diskon
</label>


<input
type="text"
name="promo_discount_title"
value="<?= htmlspecialchars($home['promo_discount_title'] ?? '') ?>">



<label>
Subjudul Diskon
</label>


<input
type="text"
name="promo_discount_subtitle"
value="<?= htmlspecialchars($home['promo_discount_subtitle'] ?? '') ?>">



<hr>


<label>
Promo Kecil 1
</label>

<input
type="file"
id="promoSmall1Upload"
name="promo_small1"
accept="image/*">



<label>
Promo Kecil 2
</label>

<input
type="file"
id="promoSmall2Upload"
name="promo_small2"
accept="image/*">



</div>



<button
class="btn-save"
type="submit">

💾 Simpan Promo

</button>


</div>

<div
class="card-section tab-panel"
id="hero"
style="display:none;">

<h2>🏠 Hero Website</h2>

<div class="form-group">

<label>Badge</label>

<input
type="text"
name="hero_badge"
value="<?= htmlspecialchars($home['hero_badge'] ?? '') ?>">

<label>Judul Hero</label>

<input
type="text"
name="hero_title"
value="<?= htmlspecialchars($home['hero_title'] ?? '') ?>">

<label>Deskripsi</label>

<textarea
rows="4"
name="hero_desc"><?= htmlspecialchars($home['hero_desc'] ?? '') ?></textarea>

<label>Tombol 1</label>

<input
type="text"
name="hero_btn1"
value="<?= htmlspecialchars($home['hero_btn1'] ?? '') ?>">

<label>Link Tombol 1</label>

<input
type="text"
name="hero_btn1_link"
value="<?= htmlspecialchars($home['hero_btn1_link'] ?? '') ?>">

<label>Tombol 2</label>

<input
type="text"
name="hero_btn2"
value="<?= htmlspecialchars($home['hero_btn2'] ?? '') ?>">

<label>Link Tombol 2</label>

<input
type="text"
name="hero_btn2_link"
value="<?= htmlspecialchars($home['hero_btn2_link'] ?? '') ?>">

</div>

<div class="hero-preview-grid">


<div class="preview-upload">

<label>Hero 1</label>

<input
type="file"
id="hero1Upload"
name="hero_image1"
accept="image/*">


<div class="preview-wrapper">

<img
class="hero-preview-img"
id="hero1Preview"
src="<?= !empty($home['hero_image1']) 
? '../uploads/'.$home['hero_image1'] 
: 'assets/no-image.png'; ?>">


</div>

</div>




<div class="preview-upload">

<label>Hero 2</label>

<input
type="file"
id="hero2Upload"
name="hero_image2"
accept="image/*">


<div class="preview-wrapper">

<img
class="hero-preview-img"
id="hero2Preview"
src="<?= !empty($home['hero_image2']) 
? '../uploads/'.$home['hero_image2'] 
: 'assets/no-image.png'; ?>">


</div>

</div>





<div class="preview-upload">

<label>Hero 3</label>

<input
type="file"
id="hero3Upload"
name="hero_image3"
accept="image/*">


<div class="preview-wrapper">

<img
class="hero-preview-img"
id="hero3Preview"
src="<?= !empty($home['hero_image3']) 
? '../uploads/'.$home['hero_image3'] 
: 'assets/no-image.png'; ?>">


</div>

</div>


</div>
<button
class="btn-save"
type="submit">

💾 Simpan Hero

</button>

</div>

<div
class="card-section tab-panel"
id="footer"
style="display:none;">

<h2>🦶 Footer Website</h2>

<div class="form-group">

<label>Logo Footer</label>

<input
type="file"
id="footerLogoUpload"
name="footer_logo"
accept="image/*">

<div class="preview-wrapper">

<img
class="preview-image"
id="footerLogoPreview"
src="<?= !empty($home['footer_logo']) ? '../uploads/'.$home['footer_logo'] : 'assets/no-image.png'; ?>">

</div>

<label>Nama Brand</label>

<input
type="text"
name="footer_brand"
value="<?= htmlspecialchars($home['footer_brand'] ?? '') ?>">

<label>Deskripsi</label>

<textarea
rows="4"
name="footer_desc"><?= htmlspecialchars($home['footer_desc'] ?? '') ?></textarea>

<label>Alamat</label>

<input
type="text"
name="footer_address"
value="<?= htmlspecialchars($home['footer_address'] ?? '') ?>">

<label>No HP</label>

<input
type="text"
name="footer_phone"
value="<?= htmlspecialchars($home['footer_phone'] ?? '') ?>">

<label>Email</label>

<input
type="text"
name="footer_email"
value="<?= htmlspecialchars($home['footer_email'] ?? '') ?>">

<hr>

<h3>🌐 Sosial Media</h3>

<label>WhatsApp</label>

<input
type="text"
name="footer_whatsapp"
value="<?= htmlspecialchars($home['footer_whatsapp'] ?? '') ?>">

<label>Instagram</label>

<input
type="text"
name="footer_instagram"
value="<?= htmlspecialchars($home['footer_instagram'] ?? '') ?>">

<label>TikTok</label>

<input
type="text"
name="footer_tiktok"
value="<?= htmlspecialchars($home['footer_tiktok'] ?? '') ?>">

<hr>

<label>Copyright</label>

<input
type="text"
name="footer_copyright"
value="<?= htmlspecialchars($home['footer_copyright'] ?? '') ?>">

</div>

<button
class="btn-save"
type="submit">

💾 Simpan Footer

</button>

</div>

</form>

</div>

<script src="js/homepage.js"></script>

</body>

</html>