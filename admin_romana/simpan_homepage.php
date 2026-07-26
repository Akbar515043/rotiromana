<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require_once "koneksi.php";

/*
-----------------------------------
AMBIL DATA FORM
-----------------------------------
*/

$video_badge =
$_POST['video_badge'] ?? '';

$video_title =
$_POST['video_title'] ?? '';

$video_subtitle =
$_POST['video_subtitle'] ?? '';

$banner1_tag =
$_POST['banner1_tag'] ?? '';

$banner1_title =
$_POST['banner1_title'] ?? '';

$banner1_desc =
$_POST['banner1_desc'] ?? '';


$banner2_tag =
$_POST['banner2_tag'] ?? '';

$banner2_title =
$_POST['banner2_title'] ?? '';

$banner2_desc =
$_POST['banner2_desc'] ?? '';


$banner3_tag =
$_POST['banner3_tag'] ?? '';

$banner3_title =
$_POST['banner3_title'] ?? '';

/* =========================
ABOUT
========================= */

$about_title =
$_POST['about_title'] ?? '';

$about_desc =
$_POST['about_desc'] ?? '';

$about_rating =
$_POST['about_rating'] ?? '';

$about_heading =
$_POST['about_heading'] ?? '';

$about_text =
$_POST['about_text'] ?? '';

$feature1 =
$_POST['feature1'] ?? '';

$feature2 =
$_POST['feature2'] ?? '';

$feature3 =
$_POST['feature3'] ?? '';

$stat1_number =
$_POST['stat1_number'] ?? '';

$stat1_text =
$_POST['stat1_text'] ?? '';

$stat2_number =
$_POST['stat2_number'] ?? '';

$stat2_text =
$_POST['stat2_text'] ?? '';

$stat3_number =
$_POST['stat3_number'] ?? '';

$stat3_text =
$_POST['stat3_text'] ?? '';

/* =========================
PROMO
========================= */

$promo_big_label =
$_POST['promo_big_label'] ?? '';

$promo_big_title =
$_POST['promo_big_title'] ?? '';

$promo_big_desc =
$_POST['promo_big_desc'] ?? '';

$promo_button =
$_POST['promo_button'] ?? '';

$promo_discount =
$_POST['promo_discount'] ?? '';

$promo_discount_title =
$_POST['promo_discount_title'] ?? '';

$promo_discount_subtitle =
$_POST['promo_discount_subtitle'] ?? '';

/* =========================
HERO
========================= */

$hero_badge =
$_POST['hero_badge'] ?? '';

$hero_title =
$_POST['hero_title'] ?? '';

$hero_desc =
$_POST['hero_desc'] ?? '';

$hero_btn1 =
$_POST['hero_btn1'] ?? '';

$hero_btn1_link =
$_POST['hero_btn1_link'] ?? '';

$hero_btn2 =
$_POST['hero_btn2'] ?? '';

$hero_btn2_link =
$_POST['hero_btn2_link'] ?? '';

/* =========================
FOOTER
========================= */

$footer_brand =
$_POST['footer_brand'] ?? '';

$footer_desc =
$_POST['footer_desc'] ?? '';

$footer_address =
$_POST['footer_address'] ?? '';

$footer_phone =
$_POST['footer_phone'] ?? '';

$footer_email =
$_POST['footer_email'] ?? '';

$footer_whatsapp =
$_POST['footer_whatsapp'] ?? '';

$footer_instagram =
$_POST['footer_instagram'] ?? '';

$footer_tiktok =
$_POST['footer_tiktok'] ?? '';

$footer_copyright =
$_POST['footer_copyright'] ?? '';

/*
-----------------------------------
AMBIL DATA LAMA
-----------------------------------
*/

$q = mysqli_query(
    $conn,
    "SELECT * FROM homepage WHERE id='1'"
);

$data = mysqli_fetch_assoc($q);

$video = $data['video'] ?? '';


/*
-----------------------------------
UPLOAD VIDEO BARU
-----------------------------------
*/

if(
    isset($_FILES['video']) &&
    $_FILES['video']['error']==0
){

    if($_FILES['video']['size'] > 30*1024*1024){

        die("Ukuran video maksimal 30MB");

    }


    $ext = strtolower(
        pathinfo(
            $_FILES['video']['name'],
            PATHINFO_EXTENSION
        )
    );


    $allowed = [
        "mp4",
        "webm",
        "ogg"
    ];


    if(in_array($ext,$allowed)){


        $namaVideo =
        time()."_promo.".$ext;

        if(!is_dir("../uploads/profile")){
mkdir("../uploads/profile",0777,true);
}

        if(
            move_uploaded_file(
                $_FILES['video']['tmp_name'],
                "../uploads/".$namaVideo
            )
        ){

            // hapus video lama

            if(
                !empty($video) &&
                file_exists("../uploads/".$video)
            ){

                unlink("../uploads/".$video);

            }


            $video = $namaVideo;


        }

    }

}

function uploadBanner($name,$lama){

if(
isset($_FILES[$name]) &&
$_FILES[$name]['error']==0
){


$nama =
time()."_".$name."_".
basename($_FILES[$name]['name']);


if(
move_uploaded_file(
$_FILES[$name]['tmp_name'],
"../uploads/".$nama
)
){

return $nama;

}

}


return $lama;

}

$banner1 =
uploadBanner(
"banner1",
$data['banner1_image'] ?? ''
);

$banner2 =
uploadBanner(
"banner2",
$data['banner2_image'] ?? ''
);

$banner3 =
uploadBanner(
"banner3",
$data['banner3_image'] ?? ''
);

$aboutImage =
uploadBanner(
"about_image",
$data['about_image'] ?? ''
);

$promoBig =
uploadBanner(
"promo_big_image",
$data['promo_big_image'] ?? ''
);


$promoSmall1 =
uploadBanner(
"promo_small1",
$data['promo_small1'] ?? ''
);


$promoSmall2 =
uploadBanner(
"promo_small2",
$data['promo_small2'] ?? ''
);

/* HERO */

$heroImage1 =
uploadBanner(
"hero_image1",
$data['hero_image1'] ?? ''
);

$heroImage2 =
uploadBanner(
"hero_image2",
$data['hero_image2'] ?? ''
);

$heroImage3 =
uploadBanner(
"hero_image3",
$data['hero_image3'] ?? ''
);

/* FOOTER */

$footerLogo =
uploadBanner(
"footer_logo",
$data['footer_logo'] ?? ''
);

/*
-----------------------------------
UPDATE DATABASE
-----------------------------------
*/

$update = mysqli_query(
$conn,
"UPDATE homepage SET

video='$video',

video_badge='$video_badge',
video_title='$video_title',
video_subtitle='$video_subtitle',

banner1_image='$banner1',
banner1_tag='$banner1_tag',
banner1_title='$banner1_title',
banner1_desc='$banner1_desc',

banner2_image='$banner2',
banner2_tag='$banner2_tag',
banner2_title='$banner2_title',
banner2_desc='$banner2_desc',

banner3_image='$banner3',
banner3_tag='$banner3_tag',
banner3_title='$banner3_title',

about_title='$about_title',
about_desc='$about_desc',
about_image='$aboutImage',
about_rating='$about_rating',
about_heading='$about_heading',
about_text='$about_text',

feature1='$feature1',
feature2='$feature2',
feature3='$feature3',

stat1_number='$stat1_number',
stat1_text='$stat1_text',

stat2_number='$stat2_number',
stat2_text='$stat2_text',

stat3_number='$stat3_number',
stat3_text='$stat3_text',


promo_big_image='$promoBig',
promo_big_label='$promo_big_label',
promo_big_title='$promo_big_title',
promo_big_desc='$promo_big_desc',

promo_button='$promo_button',

promo_discount='$promo_discount',
promo_discount_title='$promo_discount_title',
promo_discount_subtitle='$promo_discount_subtitle',

promo_small1='$promoSmall1',
promo_small2='$promoSmall2',

hero_badge='$hero_badge',
hero_title='$hero_title',
hero_desc='$hero_desc',

hero_btn1='$hero_btn1',
hero_btn1_link='$hero_btn1_link',

hero_btn2='$hero_btn2',
hero_btn2_link='$hero_btn2_link',

hero_image1='$heroImage1',
hero_image2='$heroImage2',
hero_image3='$heroImage3',

footer_logo='$footerLogo',

footer_brand='$footer_brand',
footer_desc='$footer_desc',

footer_address='$footer_address',
footer_phone='$footer_phone',
footer_email='$footer_email',

footer_whatsapp='$footer_whatsapp',
footer_instagram='$footer_instagram',
footer_tiktok='$footer_tiktok',

footer_copyright='$footer_copyright'

WHERE id='1'"
);


if(!$update){

die(mysqli_error($conn));

}


header(

"location:homepage.php?success=1"

);

exit;

?>