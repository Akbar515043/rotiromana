function openTab(name,btn){

let panels =
document.querySelectorAll(".tab-panel");


let buttons =
document.querySelectorAll(".tab");


panels.forEach(panel=>{
panel.style.display="none";
});


buttons.forEach(button=>{
button.classList.remove("active");
});


document
.getElementById(name)
.style.display="block";


btn.classList.add("active");

}



// PREVIEW VIDEO


const videoInput =
document.getElementById("videoUpload");


const videoPreview =
document.getElementById("videoPreview");


if(videoInput){


videoInput.addEventListener(
"change",
function(){


let file=this.files[0];


if(file){


videoPreview.src =
URL.createObjectURL(file);


}


});


}

// KONFIRMASI SIMPAN

const form =
document.querySelector(
"form"
);


if(form){

form.addEventListener(
"submit",
function(){

const yakin =
confirm(
"Yakin ingin menyimpan perubahan homepage?"
);


if(!yakin){

event.preventDefault();

}

});


}

/* ===========================
IMAGE PREVIEW UNIVERSAL
=========================== */

function bindImagePreview(inputId, previewId){

const input =
document.getElementById(inputId);

const preview =
document.getElementById(previewId);

if(!input || !preview) return;

input.addEventListener("change",function(){

const file=this.files[0];

if(file){

preview.src=URL.createObjectURL(file);

}

});

}

/* ABOUT */

bindImagePreview(
"aboutUpload",
"aboutPreview"
);

bindImagePreview(
"banner1Upload",
"banner1Preview"
);

bindImagePreview(
"banner2Upload",
"banner2Preview"
);

bindImagePreview(
"banner3Upload",
"banner3Preview"
);

/* HERO */

bindImagePreview(
"hero1Upload",
"hero1Preview"
);

bindImagePreview(
"hero2Upload",
"hero2Preview"
);

bindImagePreview(
"hero3Upload",
"hero3Preview"
);

/* FOOTER */

bindImagePreview(
"footerLogoUpload",
"footerLogoPreview"
);

/* PROMO */

bindImagePreview(
"promoBigUpload",
"promoBigPreview"
);

bindImagePreview(
"promoSmall1Upload",
"promoSmall1Preview"
);

bindImagePreview(
"promoSmall2Upload",
"promoSmall2Preview"
);
