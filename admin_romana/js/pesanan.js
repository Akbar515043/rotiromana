const modal =
document.getElementById("modalDetail");

document
.querySelectorAll(".btn-detail")
.forEach(btn=>{

btn.addEventListener("click",()=>{

let id = btn.dataset.id;

fetch(
"detail_pesanan.php?id="+id
)

.then(res=>res.text())

.then(html=>{

document
.getElementById("detailContent")
.innerHTML = html;

modal.style.display="block";

});

});

});

document
.querySelector(".close")
.onclick=function(){

modal.style.display="none";

}

window.onclick=function(e){

if(e.target===modal){

modal.style.display="none";

}

}

function updateStatus(id){

let status = document.getElementById(
"statusPesanan"
).value;

fetch(
"update_status.php",
{
method:"POST",

headers:{
"Content-Type":
"application/x-www-form-urlencoded"
},

body:
"id="+id+
"&status="+status
}
)

.then(res=>res.text())

.then(data=>{

if(data=="success"){

alert(
"Status berhasil diubah"
);

location.reload();

}

});

}

// SEARCH PELANGGAN

const searchInput =
document.getElementById("searchInput");

searchInput.addEventListener(
"keyup",
function(){

let keyword =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
"tbody tr"
);

rows.forEach(row=>{

let nama =
row.children[1]
.innerText
.toLowerCase();

let hp =
row.children[2]
.innerText
.toLowerCase();

if(
nama.includes(keyword) ||
hp.includes(keyword)
){

row.style.display = "";

}else{

row.style.display = "none";

}

});

});

function showImage(src){

const modal =
document.getElementById("imgPreviewModal");

const img =
document.getElementById("bigPreview");


img.src = src;

modal.style.display="flex";

}


document
.getElementById("imgPreviewModal")
?.addEventListener(
"click",
function(){

this.style.display="none";

});