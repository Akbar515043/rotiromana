document.addEventListener("DOMContentLoaded",()=>{


const harga =
document.getElementById("harga");


const isi =
document.getElementById("isi_roti");


const nama =
document.getElementById("nama_paket");


const form =
document.getElementById("formTambahPaket");



if(harga){

harga.addEventListener("input",()=>{

harga.value =
harga.value.replace(/\D/g,"");

});

}



if(form){

form.addEventListener("submit",(e)=>{


if(nama.value.trim()==""){


alert("Nama paket wajib diisi");

nama.focus();

e.preventDefault();

return;


}



if(parseInt(isi.value)<=0){


alert("Isi roti minimal 1");

isi.focus();

e.preventDefault();

return;


}



if(parseInt(harga.value)<=0){


alert("Harga tidak valid");

harga.focus();

e.preventDefault();

return;


}


});


}



});