let cart =
JSON.parse(
localStorage.getItem("cart")
) || [];

console.log(cart);

console.log(
"ISI CART = ",
JSON.stringify(cart,null,2)
);

console.log(
"Cart dari LocalStorage:",
cart
);

console.log(
localStorage.getItem("packageInfo")
);

console.log(
localStorage.getItem("cart")
);

let packageInfo =
JSON.parse(
localStorage.getItem("packageInfo")
) || {};

const capacityInfo =
document.getElementById(
"capacityInfo"
);

if(capacityInfo){

capacityInfo.innerHTML =

"Total kapasitas paket : <b>" +
(packageInfo.totalRoti || 0) +
" roti</b>";

}

console.log(
"Package Info:",
packageInfo
);

console.log(
"Cart:",
cart
);

let total = 0;

total +=
(packageInfo.kotakKecil || 0)
* 20000;

total +=
(packageInfo.kotakBesar || 0)
* 35000;

const subtotalPrice =
document.getElementById(
"subtotal-price"
);

if(subtotalPrice){

    subtotalPrice.innerText =
    "Rp " +
    total.toLocaleString(
    "id-ID"
    );

}

const totalPrice =
document.getElementById(
"total-price"
);

if(totalPrice){

    totalPrice.innerText =
    "Rp " +
    total.toLocaleString(
    "id-ID"
    );

}

const packageDetail =
document.getElementById(
"package-detail"
);

if(packageDetail){

packageDetail.innerHTML =

`
<div class="package-detail-card">

<p>
📦 Kotak Kecil :
<strong>
${packageInfo.kotakKecil || 0}
</strong>
</p>

<p>
📦 Kotak Besar :
<strong>
${packageInfo.kotakBesar || 0}
</strong>
</p>

<p>
🥖 Total Kapasitas :
<strong>
${packageInfo.totalRoti || 0}
Roti
</strong>
</p>

</div>
`;

}

const breadList =
document.getElementById("orderSummary");

if(breadList){

    if(cart.length === 0){

        breadList.innerHTML = `

<div class="empty-cart-premium">

    <i class="fa-solid fa-cart-shopping"></i>

    <h3>
        Keranjang Masih Kosong
    </h3>

    <p>
        Silakan pilih varian roti terlebih dahulu
    </p>

</div>

`;

    }else{

        let html = "";

       cart.forEach((item,index)=>{

    if(
        item.name === "Kotak Kecil" ||
        item.name === "Kotak Besar"
    ){
        return;
    }

    html += `

    <div class="bread-card-premium">

        <div class="bread-left">

            <div class="bread-image">

                <i class="fa-solid fa-bread-slice"></i>

            </div>

            <div class="bread-info">

                <h4>${item.name}</h4>

                <span>
                    Varian Roti Romana
                </span>

            </div>

        </div>

        <div class="bread-right">

            <button
class="qty-btn"
onclick="decreaseQty('${item.name}')">

-

</button>

            <div class="qty-badge">

                ${item.qty}

            </div>

            <button
class="qty-btn"
onclick="increaseQty('${item.name}')">

+

</button>

           <button
class="delete-btn"
onclick="removeItem('${item.name}')">

<i class="fa-solid fa-trash"></i>

</button>

        </div>

    </div>

    `;

});

        breadList.innerHTML = html;

    }

}

function goCheckout(){

let packageInfo =
JSON.parse(
localStorage.getItem("packageInfo")
) || {};

const kapasitas =
packageInfo.totalRoti || 0;

const totalDipilih =
getTotalRotiDipilih();

if(totalDipilih < kapasitas){

alert(
"Jumlah roti yang dipilih masih kurang.\n\n" +
"Total kapasitas paket : " +
kapasitas +
"\n" +
"Total roti dipilih : " +
totalDipilih
);

return;

}

if(totalDipilih > kapasitas){

alert(
"Jumlah roti melebihi kapasitas paket."
);

return;

}

window.location.href =
"checkout.html";

}

function getTotalRotiDipilih(){

let cart =
JSON.parse(
localStorage.getItem("cart")
) || [];

let total = 0;

cart.forEach(item=>{

if(
item.name !== "Kotak Kecil" &&
item.name !== "Kotak Besar"
){

total += item.qty;

}

});

return total;

}

function increaseQty(name){

let cart =
JSON.parse(
localStorage.getItem("cart")
);

let packageInfo =
JSON.parse(
localStorage.getItem("packageInfo")
) || {};

const kapasitas =
packageInfo.totalRoti || 0;

const totalSaatIni =
getTotalRotiDipilih();

if(totalSaatIni >= kapasitas){

alert(
"Jumlah roti sudah mencapai kapasitas paket (" +
kapasitas +
" roti)"
);

return;

}

const item =
cart.find(
i => i.name === name
);

if(item){

item.qty++;

}

localStorage.setItem(
"cart",
JSON.stringify(cart)
);

location.reload();

}

function decreaseQty(name){

let cart =
JSON.parse(
localStorage.getItem("cart")
);

const item =
cart.find(
i => i.name === name
);

if(item && item.qty > 1){

item.qty--;

}

localStorage.setItem(
"cart",
JSON.stringify(cart)
);

location.reload();

}

function removeItem(name){

let cart =
JSON.parse(
localStorage.getItem("cart")
);

cart =
cart.filter(
i => i.name !== name
);

localStorage.setItem(
"cart",
JSON.stringify(cart)
);

location.reload();

}

function applyPromo(){


const kode =
document
.getElementById("promoCode")
.value
.trim()
.toUpperCase();


const message =
document.getElementById("promoMessage");


if(kode===""){

message.innerHTML =
"⚠ Masukkan kode promo";

return;

}



fetch(
CONFIG.API+
"/cek_promo.php?kode="+
encodeURIComponent(kode)
)

.then(res=>res.json())


.then(data=>{


if(!data.success){

message.innerHTML =
"❌ "+data.message;

message.style.color="red";

return;

}



// HITUNG SUBTOTAL

let subtotal = 0;



subtotal +=
(packageInfo.kotakKecil || 0)
*20000;



subtotal +=
(packageInfo.kotakBesar || 0)
*35000;



cart.forEach(item=>{


if(
item.name !== "Kotak Kecil" &&
item.name !== "Kotak Besar"
){

subtotal +=
20000 *
item.qty;

}

});





const potongan =
Math.round(
subtotal *
data.diskon /100
);



const totalAkhir =
subtotal-potongan;




document
.getElementById("subtotal-price")
.innerHTML =
"Rp "+
subtotal.toLocaleString("id-ID");



document
.getElementById("discount-price")
.innerHTML =
"Rp "+
potongan.toLocaleString("id-ID");



document
.getElementById("total-price")
.innerHTML =
"Rp "+
totalAkhir.toLocaleString("id-ID");





message.innerHTML =
`
<div class="promo-success">

🎉 Promo berhasil digunakan

<br>

<b>${data.kode}</b>

<br>

Diskon ${data.diskon}%

</div>
`;



document
.getElementById("promoDetail")
.innerHTML =

`
<div class="promo-detail-card">

<h3>🎁 Detail Promo</h3>

<p>
Kode:
<b>${data.kode}</b>
</p>

<p>
Diskon:
<b>${data.diskon}%</b>
</p>

<p>
Potongan:
<b>
Rp ${potongan.toLocaleString("id-ID")}
</b>
</p>

<p>
Total:
<b>
Rp ${totalAkhir.toLocaleString("id-ID")}
</b>
</p>

</div>
`;



// SIMPAN

localStorage.setItem(
"promo",
JSON.stringify({

kode:data.kode,

diskon:data.diskon,

potongan:potongan,

subtotal:subtotal,

total:totalAkhir

})

);



})

.catch(err=>{

console.log(err);

message.innerHTML =
"Server promo gagal";

});


}

document.addEventListener(
"DOMContentLoaded",
()=>{


const btn =
document.getElementById(
"applyPromoBtn"
);


if(btn){

btn.addEventListener(
"click",
()=>{

console.log(
"TOMBOL PROMO DITEKAN"
);

applyPromo();

});

}


});