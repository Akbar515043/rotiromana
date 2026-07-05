const input = document.getElementById("gambar");
const preview = document.getElementById("preview");

input.addEventListener("change", function(){

    if(!this.files.length) return;

    const file = this.files[0];

    preview.src = URL.createObjectURL(file);

});