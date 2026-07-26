document.addEventListener("DOMContentLoaded",()=>{


const form =
document.querySelector("form");


if(form){


form.addEventListener("submit",function(e){


const harga =
document.querySelector("[name='harga']").value;


const isi =
document.querySelector("[name='isi_roti']").value;



if(harga <=0){


alert(
"Harga paket tidak boleh kosong"
);


e.preventDefault();

return;


}



if(isi <=0){


alert(
"Jumlah isi roti harus lebih dari 0"
);


e.preventDefault();

return;


}



});


}
