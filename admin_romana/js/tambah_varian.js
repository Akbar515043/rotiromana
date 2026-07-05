const gambar =
document.getElementById("gambar");

if(gambar){

gambar.addEventListener(
"change",
function(){

const file =
this.files[0];

if(file){

document
.getElementById("previewImage")
.src =
URL.createObjectURL(file);

}

});

}