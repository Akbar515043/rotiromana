let cart = CartManager.getCart();

console.log("Cart ditemukan:", cart);

/* =========================
UPDATE AWAL
========================= */

updateCartCount();
loadCart();

/* =========================
TAMBAH KE CART
========================= */

function addToCart(name){

    let found =
    cart.find(item => item.name === name);

    if(found){

        found.qty += 1;

    }else{

        cart.push({

            name: name,
            qty: 1,
        });
    }

    saveCart();

    showNotification(name + " ditambahkan");
}

function loadCart(){

    let summaryHTML = "";

    cart.forEach(item => {

        summaryHTML += `
        <div class="bread-item">

            <span>${item.name}</span>

            <strong>x${item.qty}</strong>

        </div>
        `;

    });

    const summary =
document.getElementById(
    "orderSummary"
);

if(summary){

    summary.innerHTML =
    summaryHTML;

}

}

/* =========================
SIMPAN CART
========================= */

function saveCart(){

    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );

    updateCartCount();

    loadCart();

}

/* =========================
UPDATE CART BADGE
========================= */

function updateCartCount(){

    let total = 0;

    cart.forEach(item=>{

        total += item.qty;
    });

    let badge =
    document.getElementById("cart-count");

    if(badge){

        badge.innerText = total;
    }
}

/* =========================
NOTIFIKASI
========================= */

function showNotification(text){

    let notif =
    document.createElement("div");

    notif.classList.add("toast");

    notif.innerText = text;

    document.body.appendChild(notif);

    setTimeout(()=>{

        notif.classList.add("show");

    },100);

    setTimeout(()=>{

        notif.remove();

    },3000);
}

let discount = 0;
let promoCode = "";

function applyPromo(){

    const code =
    document
    .getElementById("promoCode")
    .value
    .toUpperCase();

    const promoMessage =
    document.getElementById(
        "promoMessage"
    );

    if(code === "ROMANA10"){

        discount = 10;
        promoCode = code;

            localStorage.setItem(
        "discount",
        discount
    );


    localStorage.setItem(
        "promoCode",
        promoCode
    );

        if(promoMessage){

            promoMessage.innerHTML =
            "✅ Promo 10% berhasil digunakan";

        }

    }else{

        discount = 0;
        promoCode = "";

        if(promoMessage){

            promoMessage.innerHTML =
            "❌ Kode promo tidak valid";

        }

    }

}

function checkout(){

    let packageInfo =
    JSON.parse(
    localStorage.getItem(
    "packageInfo"
    )
    ) || {};

    let subtotal = 0;

    subtotal +=
    (packageInfo.kotakKecil || 0)
    * 20000;

    subtotal +=
    (packageInfo.kotakBesar || 0)
    * 35000;

    let discountAmount =
    subtotal * discount / 100;

    let totalBayar =
    subtotal - discountAmount;

    let message =

`🍞 *PESANAN ROTI ROMANA*

Halo Admin Roti Romana,

Saya ingin melakukan pemesanan.

━━━━━━━━━━━━━━
📦 DETAIL PAKET
━━━━━━━━━━━━━━

${detailPaketWA}

Total Kapasitas :
${packageInfo.totalRoti || 0} Roti

━━━━━━━━━━━━━━
🍞 VARIAN ROTI
━━━━━━━━━━━━━━

`;

    cart.forEach(item=>{

        message +=
`${item.name} x${item.qty}
`;

    });

    message +=

`
━━━━━━━━━━━━━━
💰 PEMBAYARAN
━━━━━━━━━━━━━━

Subtotal :
Rp ${subtotal.toLocaleString("id-ID")}

Diskon :
Rp ${discountAmount.toLocaleString("id-ID")}

Total Bayar :
Rp ${totalBayar.toLocaleString("id-ID")}

━━━━━━━━━━━━━━
🎁 PROMO
━━━━━━━━━━━━━━

${promoCode || "-"}

Terima kasih.
`;

    window.open(
`https://wa.me/${CONFIG.WA_NUMBER}?text=` +
encodeURIComponent(message),
"_blank"
);

}

function addProduct() {
    window.location.href = "order.html";
}