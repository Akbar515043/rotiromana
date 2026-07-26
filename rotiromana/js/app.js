/*==================================================
=                APP.JS ROTI ROMANA
==================================================*/

/*======================
  WHATSAPP ORDER
======================*/

function orderNow(product,price){
    const url=`https://wa.me/${CONFIG.WA_NUMBER}?text=${encodeURIComponent(`Halo Roti Romana, saya ingin memesan:

Produk : ${product}
Harga : Rp ${price}`)}`;
    window.open(url,"_blank");
}

/*======================
  SLIDER
======================*/

const slides=document.querySelectorAll(".slide");
const dots=document.querySelectorAll(".dot");
let currentSlide=0;

function showSlide(index){
    if(!slides.length)return;

    slides.forEach(s=>s.classList.remove("active"));
    dots.forEach(d=>d.classList.remove("active"));

    slides[index]?.classList.add("active");
    dots[index]?.classList.add("active");

    currentSlide=index;
}

function nextSlide(){
    if(!slides.length)return;
    showSlide((currentSlide+1)%slides.length);
}

if(slides.length){
    setInterval(nextSlide,5000);
}

document.querySelector(".next")?.addEventListener("click",nextSlide);

document.querySelector(".prev")?.addEventListener("click",()=>{
    showSlide((currentSlide-1+slides.length)%slides.length);
});

dots.forEach((dot,index)=>{
    dot.addEventListener("click",()=>showSlide(index));
});

/*======================
  STORAGE
======================*/

let cart=JSON.parse(localStorage.getItem("cart"))||[];

let packageInfo=JSON.parse(localStorage.getItem("packageInfo"))||{
    totalRoti:0,
    totalHarga:0,
    paket:[]
};

let orderPackageInfo=JSON.parse(localStorage.getItem("orderPackageInfo"))||{
    totalRoti:0,
    totalHarga:0,
    paket:[],
    masterPaket:[]
};

let totalAllowed=packageInfo.totalRoti||0;
let totalSelected=0;

function saveCart(){
    localStorage.setItem("cart",JSON.stringify(cart));
}

/*======================
  PREMIUM TOAST
======================*/


function showTopToast(message,type="warning"){


    const old=
    document.querySelector(
        ".toast-romana-top"
    );


    if(old){
        old.remove();
    }



    const toast=
    document.createElement("div");


    toast.className=
    "toast-romana-top";



    let icon=
    "fa-triangle-exclamation";


    let title=
    "Perhatian";



    if(type==="success"){

        icon="fa-circle-check";

        title="Berhasil";

    }



    if(type==="error"){

        icon="fa-circle-xmark";

        title="Gagal";

    }



    toast.innerHTML=`

        <div class="toast-icon">

            <i class="fa-solid ${icon}"></i>

        </div>


        <div class="toast-text">


            <div class="toast-title">

                ${title}

            </div>


            <div class="toast-message">

                ${message}

            </div>


        </div>


    `;



    document.body.appendChild(toast);



    setTimeout(()=>{

        toast.classList.add("show");

    },50);




    setTimeout(()=>{


        toast.classList.remove("show");

        toast.classList.add("hide");


        setTimeout(()=>{

            toast.remove();

        },500);



    },3000);


}

function savePackage(){
    localStorage.setItem("packageInfo",JSON.stringify(packageInfo));
}

function saveOrderPackage(){

    localStorage.setItem(
        "orderPackageInfo",
        JSON.stringify(orderPackageInfo)
    );

}

function clearCart(){
    localStorage.removeItem("cart");
    cart=[];
}

function clearPackage(){
    localStorage.removeItem("packageInfo");
    packageInfo={
        totalRoti:0,
        totalHarga:0,
        paket:[]
    };
}

function syncCartState(){
    cart=JSON.parse(localStorage.getItem("cart"))||[];
    packageInfo=JSON.parse(localStorage.getItem("packageInfo"))||{
        totalRoti:0,
        totalHarga:0,
        paket:[]
    };
    totalAllowed=packageInfo.totalRoti||0;
}

/*======================
  TAMBAH PRODUK
======================*/

function addProduct(){

    console.log("ADD PRODUCT DIPANGGIL");

    syncCartState();

    let oldCart=[...cart];
    let newCart=[];

    document.querySelectorAll(".product-card").forEach(card=>{

        const name=card.querySelector("h3").innerText;
        const qty=parseInt(card.querySelector(".bread-qty").innerText);

        if(qty>0){
            newCart.push({
                name,
                qty
            });
        }

    });

    if(!newCart.length){
        alert("Pilih minimal 1 roti");
        return;
    }

    newCart.forEach(item=>{

        const exist=oldCart.find(x=>x.name===item.name);

        if(exist){
            exist.qty+=item.qty;
        }else{
            oldCart.push(item);
        }

    });

    const rotiBaru=newCart.reduce((a,b)=>a+Number(b.qty),0);

    if(rotiBaru>packageInfo.totalRoti){
    alert("Jumlah roti melebihi kapasitas paket");
    return;
    }

    cart=oldCart;
    saveCart();
    console.log(cart);

    window.location.href="order.html";
}

/*======================
  PACKAGE QTY
======================*/

function packagePlus(btn){
    const qty=btn.parentElement.querySelector(".qty");
    if(qty)qty.innerText=Number(qty.innerText)+1;
}

function packageMinus(btn){
    const qty=btn.parentElement.querySelector(".qty");
    if(!qty)return;

    const value=Number(qty.innerText);

    if(value>0){
        qty.innerText=value-1;
    }
}

/*==================================================
=             PILIH PAKET
==================================================*/

function choosePackage(){

    const cards=document.querySelectorAll(".package-card");

    // Paket baru (jangan mengambil paket lama)
    let packageData = {

    totalRoti:0,
    totalHarga:0,
    paket:[],
    masterPaket:[]

    };

    cards.forEach(card=>{

        const qty=parseInt(card.querySelector(".qty").innerText);

        if(qty<=0) return;

        const item={
            id:card.dataset.id,
            nama:card.dataset.nama,
            isi:parseInt(card.dataset.isi),
            harga:parseInt(card.dataset.harga),
            qty:qty
        };

        packageData.masterPaket.push({
        id:item.id,
        nama:item.nama,
        isi:item.isi,
        harga:item.harga
        });

    // cek apakah paket sudah pernah ada
    const paketLama=packageData.paket.find(p=>p.id===item.id);

    if(paketLama){

    paketLama.qty+=item.qty;

    }else{

    packageData.paket.push(item);

    }

    });

    // Hitung ulang total paket
    packageData.totalRoti=0;
    packageData.totalHarga=0;

    packageData.paket.forEach(p=>{

    packageData.totalRoti+=p.isi*p.qty;

    packageData.totalHarga+=p.harga*p.qty;

    });

    if(packageData.paket.length===0){
        alert("Pilih minimal satu paket.");
        return;
    }

    /* ===========================
    packageInfo
    hanya untuk pembelian sekarang
    =========================== */

    packageInfo=structuredClone(packageData);

    savePackage();


    /* ===========================
   orderPackageInfo
   akumulasi semua pembelian
    =========================== */

    packageData.paket.forEach(item=>{

    const lama=
    orderPackageInfo.paket.find(
        p=>p.id===item.id
    );

    if(lama){

        lama.qty+=item.qty;

    }else{

        orderPackageInfo.paket.push({...item});

    }

    });


    packageData.masterPaket.forEach(item=>{

    if(
        !orderPackageInfo.masterPaket.find(
            p=>p.id===item.id
        )
    ){

        orderPackageInfo.masterPaket.push({...item});

    }

    });


    orderPackageInfo.totalRoti=
    orderPackageInfo.paket.reduce(
    (t,p)=>t+(p.qty*p.isi),
    0);


    orderPackageInfo.totalHarga=
    orderPackageInfo.paket.reduce(
    (t,p)=>t+(p.qty*p.harga),
    0);


    saveOrderPackage();

    /* cart lama jangan dihapus */
    cart=JSON.parse(localStorage.getItem("cart"))||[];
    totalAllowed=packageData.totalRoti;
    totalSelected=0;

    document.querySelectorAll(".bread-qty")
    .forEach(el=>el.innerText=0);

    updateBreadCounter();

    document.getElementById("productGrid")
    ?.classList.remove("products-locked");

    ["maxBread","maxBread2","maxBreadInfo"].forEach(id=>{
        const el=document.getElementById(id);
        if(el) el.innerText=totalAllowed;
    });

    const info=document.getElementById("selectedPackageInfo");

    if(info){
        info.innerHTML=`✅ Anda dapat memilih maksimal ${totalAllowed} roti.`;
    }

    const tujuan=document.getElementById("varian-roti");

    if(tujuan){
        window.scrollTo({
            top:tujuan.offsetTop-90,
            behavior:"smooth"
        });
    }

}

/*==================================================
=              PILIH ROTI
==================================================*/

function breadMinus(btn){

    if(btn.disabled){
        alert("Maaf, varian roti ini sedang habis stok.");
        return;
    }

    const qty=btn.parentElement.querySelector(".bread-qty");

    const value=parseInt(qty.innerText);

    if(value<=0) return;

    qty.innerText=value-1;

    totalSelected--;

    updateBreadCounter();

}

function stokHabis(){

    alert("Maaf, varian roti ini sedang habis stok.");

}


/*==================================================
=                 PILIH ROTI
==================================================*/

function breadPlus(btn){

    if(btn.disabled){
        alert("Maaf, varian roti ini sedang habis stok.");
        return;
    }

    if(totalAllowed<=0){

    showTopToast(
        "Silakan pilih paket terlebih dahulu.",
        "warning"
    );

    return;

}

    if(totalSelected>=totalAllowed){

    showTopToast(
        "Jumlah roti sudah mencapai batas paket.",
        "warning"
    );

    return;

}

    const qty=btn.parentElement.querySelector(".bread-qty");
    qty.textContent=Number(qty.textContent)+1;

    totalSelected++;
    updateBreadCounter();

}

function breadMinus(btn){

    if(btn.disabled){
        alert("Maaf, varian roti ini sedang habis stok.");
        return;
    }

    const qty=btn.parentElement.querySelector(".bread-qty");
    const value=Number(qty.textContent);

    if(value<=0) return;

    qty.textContent=value-1;
    totalSelected--;

    updateBreadCounter();

}

function stokHabis(){
    alert("Maaf, varian roti ini sedang habis stok.");
}

/*==================================================
=              UPDATE COUNTER
==================================================*/

function updateBreadCounter(){

    ["selectedBread","selectedBread2"].forEach(id=>{
        const el=document.getElementById(id);
        if(el) el.textContent=totalSelected;
    });

    const percent=totalAllowed?((totalSelected/totalAllowed)*100):0;

    const progress=document.getElementById("progressBar");
    if(progress) progress.style.width=percent+"%";

}

/*==================================================
=                RESET PESANAN
==================================================*/

function resetOrder(){

    cart=[];
    packageInfo={totalRoti:0,totalHarga:0,paket:[]};

    totalAllowed=0;
    totalSelected=0;

    document.querySelectorAll(".qty").forEach(el=>el.textContent=0);
    document.querySelectorAll(".bread-qty").forEach(el=>el.textContent=0);

    updateBreadCounter();

    document.getElementById("productGrid")?.classList.add("products-locked");

    ["maxBread","maxBread2","maxBreadInfo"].forEach(id=>{
        const el=document.getElementById(id);
        if(el) el.textContent="0";
    });

    const info=document.getElementById("selectedPackageInfo");
    if(info) info.innerHTML="Silakan pilih paket terlebih dahulu.";

}

/*==================================================
=              RESTORE SAAT LOAD
==================================================*/

document.addEventListener("DOMContentLoaded",()=>{

    updateBreadCounter();

});

/*==================================================
=              GLOBAL FUNCTION
==================================================*/

window.orderNow=orderNow;
window.showSlide=showSlide;
window.nextSlide=nextSlide;

window.packagePlus=packagePlus;
window.packageMinus=packageMinus;
window.choosePackage=choosePackage;

window.breadPlus=breadPlus;
window.breadMinus=breadMinus;
window.stokHabis=stokHabis;

window.addProduct=addProduct;
window.resetOrder=resetOrder;