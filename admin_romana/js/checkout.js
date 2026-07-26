document
.getElementById("checkoutForm")
.addEventListener(
"submit",
function(e){

e.preventDefault();

let data = {

nama:
document.getElementById("nama").value,

hp:
document.getElementById("hp").value,

alamat:
document.getElementById("alamat").value,

metode:
document.getElementById("metode").value,

cart:
JSON.parse(
localStorage.getItem("cart")
),

packageInfo:
JSON.parse(
localStorage.getItem("packageInfo")
)

};

fetch(
"simpan_pesanan.php",
{
method:"POST",
headers:{
"Content-Type":
"application/json"
},
body:
JSON.stringify(data)
}
)

.then(res=>res.text())

.then(res=>{

alert(res);

localStorage.removeItem("cart");

localStorage.removeItem(
"packageInfo"
);

window.location.href =
"index.html";

});

});