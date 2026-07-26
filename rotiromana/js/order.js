/*==================================================
=            ORDER.JS - ROMANA
=            PART 1 : STATE & HELPER
==================================================*/

/*===============================
=            STATE
===============================*/

let cart=JSON.parse(localStorage.getItem("cart"))||[];
let packageInfo=
JSON.parse(localStorage.getItem("orderPackageInfo"))
||
{
    totalRoti:0,
    totalHarga:0,
    paket:[],
    masterPaket:[]
};
let promo=JSON.parse(localStorage.getItem("promo"))||null;

/*===============================
=            ELEMENT
===============================*/

const orderSummary=document.getElementById("orderSummary");
const packageDetail=document.getElementById("package-detail");
const capacityInfo=document.getElementById("capacityInfo");
const subtotalPrice=document.getElementById("subtotal-price");
const discountPrice=document.getElementById("discount-price");
const totalPrice=document.getElementById("total-price");
const promoMessage=document.getElementById("promoMessage");

/*===============================
=            STORAGE
===============================*/

function saveCart(){
    localStorage.setItem("cart",JSON.stringify(cart));
}

function savePackage(){
    localStorage.setItem("packageInfo",JSON.stringify(packageInfo));
}

function savePromo(){
    if(promo){
        localStorage.setItem("promo",JSON.stringify(promo));
    }else{
        localStorage.removeItem("promo");
    }
}

function loadData(){
    cart=JSON.parse(localStorage.getItem("cart"))||[];
    packageInfo=
    JSON.parse(
    localStorage.getItem("orderPackageInfo")
    )
    ||
    {
    totalRoti:0,
    totalHarga:0,
    paket:[],
    masterPaket:[]
};
    promo=JSON.parse(localStorage.getItem("promo"))||null;
}

/*===============================
=       SYNC TOTAL PACKAGE
===============================*/

function syncPackageTotal(){

    loadData();


    let totalRoti=0;
    let totalHarga=0;


    packageInfo.paket.forEach(item=>{

        totalRoti += Number(item.isi) * Number(item.qty);

        totalHarga += 
        Number(item.harga) * Number(item.qty);

    });


    packageInfo.totalRoti=totalRoti;

    packageInfo.totalHarga=totalHarga;

    savePackage();

}

/*===============================
=            HELPER
===============================*/

function rupiah(nominal){
    return "Rp "+Number(nominal).toLocaleString("id-ID");
}

function getTotalBread(){

    return cart.reduce(
        (total,item)=>{
            return total + Number(item.qty);
        },
        0
    );

}

/*===============================
=   SYNC PACKAGE DARI CART
===============================*/

function syncPackageWithCart(){


    loadData();


    const totalRoti=getTotalBread();


    let sisaRoti=totalRoti;


    let paketBaru=[];



    packageInfo.paket.forEach(item=>{


        if(sisaRoti<=0){
            return;
        }


        let jumlahPaket=Math.floor(
            sisaRoti / Number(item.isi)
        );


        if(jumlahPaket>0){


            paketBaru.push({

                id:item.id,
                nama:item.nama,
                isi:item.isi,
                harga:item.harga,
                qty:jumlahPaket

            });



            sisaRoti -= 
            jumlahPaket * Number(item.isi);


        }


    });



    packageInfo.paket=paketBaru;



    packageInfo.totalRoti=
    paketBaru.reduce(
        (total,item)=>
        total+
        (
            item.qty*
            item.isi
        ),
        0
    );



    packageInfo.totalHarga=
    paketBaru.reduce(
        (total,item)=>
        total+
        (
            item.qty*
            item.harga
        ),
        0
    );



    localStorage.setItem(
        "orderPackageInfo",
        JSON.stringify(packageInfo)
    );


}

function getSubtotal(){

    return packageInfo.paket.reduce(
        (total,item)=>
        total+
        (
            Number(item.qty) *
            Number(item.harga)
        ),
        0
    );

}

function getDiscount(){
    if(!promo) return 0;
    return Math.round(getSubtotal()*promo.diskon/100);
}

function getGrandTotal(){
    return getSubtotal()-getDiscount();
}

function updatePackageQty(){

    loadData();

    packageInfo.totalRoti =
    packageInfo.paket.reduce(
        (total,item)=>{
            return total +
            (
                Number(item.qty) *
                Number(item.isi)
            );
        },
        0
    );


    packageInfo.totalHarga =
    packageInfo.paket.reduce(
        (total,item)=>{
            return total +
            (
                Number(item.qty) *
                Number(item.harga)
            );
        },
        0
    );


    localStorage.setItem(
        "orderPackageInfo",
        JSON.stringify(packageInfo)
    );

}

/*===============================
=            TOAST
===============================*/

function showToast(msg,type="success"){

    const old=document.querySelector(".toast-romana");
    if(old) old.remove();

    const toast=document.createElement("div");
    toast.className="toast-romana-modern "+type;

    let icon="fa-circle-check";

    if(type==="error"){
        icon="fa-circle-exclamation";
    }

    if(type==="warning"){
        icon="fa-triangle-exclamation";
    }

    toast.innerHTML=`
        <div class="toast-icon">
            <i class="fa-solid ${icon}"></i>
        </div>

        <div class="toast-content">
            <div class="toast-title">
                ${type==="error"?"Perhatian":"Berhasil"}
            </div>

            <div class="toast-message">
                ${msg}
            </div>
        </div>
    `;

    document.body.appendChild(toast);

    requestAnimationFrame(()=>{
        toast.classList.add("show");
    });

    setTimeout(()=>{
        toast.classList.remove("show");

        setTimeout(()=>{
            toast.remove();
        },600);

    },3000);

}

/*===============================
=      UPDATE CAPACITY INFO
===============================*/

function updateCapacityInfo(){

    if(!capacityInfo) return;

    capacityInfo.innerHTML=
    `
    Roti dipilih :
    <b>${getTotalBread()}</b>
    /
    <b>${packageInfo.totalRoti}</b>
    roti
    `;

}

/*==================================================
=            PART 2 : RENDER SYSTEM
==================================================*/


/*===============================
=        RENDER PACKAGE
===============================*/

function renderPackage(){

    if(!packageDetail) return;

    loadData();

    if(packageInfo.paket.length===0){

        packageDetail.innerHTML=`
        <div class="empty-cart-premium">
            <i class="fa-solid fa-box"></i>
            <h3>Belum Ada Paket</h3>
        </div>`;

        return;
    }


    let html="";


    packageInfo.paket.forEach((item,index)=>{

        html+=`

        <div class="package-item">

            <p>
            📦 Paket ${index+1}
            </p>

            <p>
            ${item.nama}
            <br>
            Jumlah :
            <b>${item.qty}</b>

            <br>

            Isi :
            ${item.isi} Roti

            </p>

        </div>

        `;

    });



    html+=`

    <hr>

    <p>
    🥖 Total Roti :
    <b>${getTotalBread()}</b>
    /
    <b>${packageInfo.totalRoti}</b>
    </p>

    `;


    packageDetail.innerHTML=html;

}



/*===============================
=          RENDER CART
===============================*/


function renderCart(){

    if(!orderSummary) return;


    loadData();


    if(cart.length===0){

        orderSummary.innerHTML=`

        <div class="empty-cart-premium">

            <i class="fa-solid fa-cart-shopping"></i>

            <h3>
            Keranjang Kosong
            </h3>

            <p>
            Silakan pilih paket terlebih dahulu
            </p>

        </div>

        `;

        return;

    }



    let html="";


    cart.forEach((item,index)=>{


        html+=`

        <div 
        class="bread-card-premium"
        data-name="${item.name}">


            <div class="bread-left">


                <div class="bread-image">

                <i class="fa-solid fa-bread-slice"></i>

                </div>



                <div class="bread-info">

                    <h4>
                    ${item.name}
                    </h4>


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


    orderSummary.innerHTML=html;

}



/*===============================
=          RENDER TOTAL
===============================*/


function renderTotal(){

    loadData();

     syncPackageWithCart();

    const subtotal=getSubtotal();

    const diskon=getDiscount();

    const total=getGrandTotal();



    if(subtotalPrice){

        subtotalPrice.innerHTML=
        rupiah(subtotal);

    }



    if(discountPrice){

        discountPrice.innerHTML=
        rupiah(diskon);

    }



    if(totalPrice){

        totalPrice.innerHTML=
        rupiah(total);

    }


}


/*===============================
=          MASTER RENDER
===============================*/

function renderOrder(){

    loadData();

    syncPackageTotal();

    renderPackage();

    renderCart();

    renderTotal();

    updateCapacityInfo();

}

/*==================================================
=            PART 3 : CART ACTION & PROMO
==================================================*/


/*===============================
=          TAMBAH QTY
===============================*/


function increaseQty(name){

    loadData();


    const item=
    cart.find(
        i=>i.name===name
    );


    if(!item) return;



    const jumlahSekarang=
    getTotalBread();



    if(jumlahSekarang>=packageInfo.totalRoti){

        showToast(
        "Jumlah roti sudah mencapai kapasitas",
        "error"
        );

        return;

    }


    item.qty++;

    saveCart();

    updatePackageQty();

    renderOrder();

}

/*===============================
=          KURANG QTY
===============================*/


function decreaseQty(name){

    loadData();


    const item=
    cart.find(
        i=>i.name===name
    );


    if(!item) return;

item.qty--;

if(item.qty<=0){

    cart = cart.filter(i=>i.name!==name);

}

saveCart();

syncPackageWithCart();

renderOrder();

}

/*===============================
=          HAPUS ITEM
===============================*/


function removeItem(name){


    loadData();



    cart =
    cart.filter(
        item=>item.name!==name
    );



    saveCart();



    // UPDATE PAKET SESUAI JUMLAH ROTI TERBARU
    syncPackageWithCart();



    renderOrder();



    showToast(
        "Roti berhasil dihapus"
    );


}

/*===============================
=          RESTORE PROMO
===============================*/


function restorePromo(){

    if(!promoMessage)
    return;


    loadData();



    if(!promo){


        promoMessage.innerHTML="";

        return;

    }




    promoMessage.innerHTML=`

    <div class="promo-card active">


        <div class="promo-header">

        🎉 Promo Aktif

        </div>



        <div class="promo-code">

        ${promo.kode}

        </div>



        <div class="promo-discount">

        Diskon 
        <b>${promo.diskon}%</b>

        </div>



        <button
        class="promo-remove-btn"
        onclick="removePromo()">

        Hapus Promo

        </button>


    </div>

    `;


}





/*===============================
=          HAPUS PROMO
===============================*/


function removePromo(){


    promo=null;


    savePromo();


    renderTotal();


    restorePromo();



    showToast(
    "Promo berhasil dihapus"
    );

}




/*===============================
=          APPLY PROMO
===============================*/


function applyPromo(){


    const input=
    document.getElementById(
        "promoCode"
    );


    if(!input)
    return;



    const kode=
    input.value
    .trim()
    .toUpperCase();



    if(kode===""){


        showToast(
        "Masukkan kode promo",
        "error"
        );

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


            showToast(
            data.message,
            "error"
            );


            return;

        }




        promo={

            kode:data.kode,

            diskon:data.diskon

        };



        savePromo();


        renderTotal();


        restorePromo();



        showToast(
        "Promo berhasil digunakan"
        );


    })

    .catch(()=>{


        showToast(
        "Server promo gagal",
        "error"
        );


    });


}





/*===============================
=          PROMO BUTTON
===============================*/


const promoBtn=
document.getElementById(
    "applyPromoBtn"
);



if(promoBtn){

    promoBtn.onclick=
    applyPromo;

}

/*==================================================
=            PART 4 : CHECKOUT & INIT
==================================================*/


/*===============================
=          CHECKOUT
===============================*/


function goCheckout(){


    loadData();



    const jumlahRoti=
    getTotalBread();



    const kapasitas=
    packageInfo.totalRoti;



    if(jumlahRoti!==kapasitas){


        showToast(
        "Jumlah roti belum memenuhi paket",
        "error"
        );


        return;

    }



    const checkoutData={


        cart:cart,


        packageInfo:packageInfo,


        promo:promo,


        subtotal:getSubtotal(),


        discount:getDiscount(),


        total:getGrandTotal()


    };



    localStorage.setItem(

        "checkoutData",

        JSON.stringify(
            checkoutData
        )

    );

    sessionStorage.setItem(
    "checkout_active",
    "1"
    );

    window.location.href=
    "checkout.html";


}

/*===============================
=        CHECKOUT BUTTON
===============================*/


const checkoutBtn=
document.querySelector(
    ".checkout-btn"
);



if(checkoutBtn){


    checkoutBtn.onclick=
    goCheckout;


}




/*===============================
=          LOAD PAGE
===============================*/


window.addEventListener(
"DOMContentLoaded",
()=>{

    loadData();

    syncPackageTotal();

    renderOrder();

    restorePromo();

});

function continueShopping(){
    window.location.href="index.php#varian-roti";
}

window.continueShopping=continueShopping;





/*===============================
=        GLOBAL ACCESS
===============================*/


window.increaseQty=
increaseQty;


window.decreaseQty=
decreaseQty;


window.removeItem=
removeItem;


window.removePromo=
removePromo;


window.applyPromo=
applyPromo;


window.goCheckout=
goCheckout;

/*==================================
=      HAPUS KERANJANG SAAT TAB DITUTUP
==================================*/

window.addEventListener("beforeunload",()=>{

    if(sessionStorage.getItem("checkout_active")==="1"){
        return;
    }

    localStorage.removeItem("cart");
    localStorage.removeItem("packageInfo");
    localStorage.removeItem("orderPackageInfo");
    localStorage.removeItem("checkoutData");
    localStorage.removeItem("promo");

});