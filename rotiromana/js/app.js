function orderNow(product, price){

const phone = CONFIG.WA_NUMBER;

const message =
`Halo Roti Romana, saya ingin memesan:

Produk : ${product}
Harga : Rp ${price}`;

const url =
`https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

window.open(url,'_blank');

}

const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

let currentSlide = 0;

function showSlide(index){

    slides.forEach(slide =>
        slide.classList.remove("active")
    );

    dots.forEach(dot =>
        dot.classList.remove("active")
    );

    slides[index].classList.add("active");
    dots[index].classList.add("active");

    currentSlide = index;
}

function nextSlide(){

    let next =
    (currentSlide + 1) %
    slides.length;

    showSlide(next);
}

if(slides.length > 0){

    setInterval(
    nextSlide,
    5000
    );

}

/* BUTTON */

const nextBtn =
document.querySelector(".next");

if(nextBtn){

    nextBtn.addEventListener(
    "click",
    nextSlide
    );

}

const prevBtn =
document.querySelector(".prev");

if(prevBtn){

    prevBtn.addEventListener(
    "click",
    ()=>{
            let prev =
            (currentSlide - 1 + slides.length)
            %
            slides.length;

            showSlide(prev);
        }
    );

}

/* DOT CLICK */

dots.forEach((dot,index)=>{

    dot.addEventListener("click",()=>{

        showSlide(index);

    });

});

let cart =
JSON.parse(localStorage.getItem("cart")) || [];

let totalAllowed = 0;
let totalSelected = 0;

const savedPackage =
JSON.parse(
localStorage.getItem("packageInfo")
);

if(savedPackage){

    totalAllowed =
    savedPackage.totalRoti || 0;

}

function addProduct(){

    let cart = [];

    document
    .querySelectorAll(".product-card")
    .forEach(card=>{

        const name =
        card.querySelector("h3").innerText;

        const qty =
        parseInt(
        card.querySelector(".bread-qty").innerText
        );

        if(qty > 0){

            cart.push({
                name: name,
                qty: qty
            });

        }

    });

    if(cart.length === 0){

        alert("Pilih minimal 1 roti");
        return;

    }

    if(totalSelected !== totalAllowed){

        alert(
        "Jumlah roti harus tepat "
        + totalAllowed +
        " buah"
        );

        return;
    }

    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );

    window.location.href =
    "order.html";
}

function packagePlus(btn){

    let qty =
    btn.parentElement.querySelector(".qty");

    qty.innerText =
    parseInt(qty.innerText) + 1;
}

function packageMinus(btn){

    let qty =
    btn.parentElement.querySelector(".qty");

    let value =
    parseInt(qty.innerText);

    if(value > 0){
        qty.innerText = value - 1;
    }
}

function choosePackage(){

    let packageCards =
    document.querySelectorAll(".package-card");

    let kotakKecil = parseInt(
        packageCards[0]
        .querySelector(".qty")
        .innerText
    );

    let kotakBesar = parseInt(
        packageCards[1]
        .querySelector(".qty")
        .innerText
    );

    totalAllowed =
    (kotakKecil * 5) +
    (kotakBesar * 10);
    totalSelected = 0;

 document
.querySelectorAll(".bread-qty")
.forEach(qty=>{
    qty.innerText = 0;
});

    localStorage.setItem(
"packageInfo",
JSON.stringify({

    kotakKecil:kotakKecil,
    kotakBesar:kotakBesar,
    totalRoti:totalAllowed

})
);

   if(totalAllowed <= 0){


        alert(
        "Pilih minimal 1 paket terlebih dahulu"
        );

        return;
    }

    document.getElementById(
    "productGrid"
    ).classList.remove(
    "products-locked"
    );

    const maxBread =
document.getElementById(
"maxBread"
);

if(maxBread){

    maxBread.innerText =
    totalAllowed;

}

   const maxBread2 =
document.getElementById(
"maxBread2"
);

if(maxBread2){

    maxBread2.innerText =
    totalAllowed;

}

const maxBreadInfo =
document.getElementById(
"maxBreadInfo"
);

if(maxBreadInfo){

    maxBreadInfo.innerText =
    totalAllowed;

}

    document.getElementById(
    "selectedPackageInfo"
    ).innerHTML =
    "✅ Anda dapat memilih maksimal "
    + totalAllowed +
    " roti.";

    updateBreadCounter();

    document.getElementById(
    "productGrid"
    ).scrollIntoView({
        behavior:"smooth"
    });

}

function breadPlus(btn){

     if(btn.disabled){

        alert("Maaf, varian roti ini sedang habis stok.");

        return;
    }


    if(totalAllowed <= 0){

        alert(
        "Pilih paket terlebih dahulu"
        );

        return;
    }

    if(totalSelected >= totalAllowed){

        alert(
        "Jumlah roti sudah mencapai batas"
        );

        return;
    }

    let qty =
btn.parentElement.querySelector(".bread-qty");

    qty.innerText =
    parseInt(qty.innerText) + 1;

    totalSelected++;

    updateBreadCounter();
}

function breadMinus(btn){

    if(btn.disabled){

        alert("Maaf, varian roti ini sedang habis stok.");

        return;
    }

    let qty =
btn.parentElement.querySelector(".bread-qty");

    let value =
    parseInt(qty.innerText);

    if(value > 0){

        qty.innerText = value - 1;

        totalSelected--;

        updateBreadCounter();
    }
}

function stokHabis(){

    alert(
        "Maaf, varian roti ini sedang habis stok."
    );

}

function updateBreadCounter(){

   const selectedBread =
document.getElementById(
"selectedBread"
);

if(selectedBread){

    selectedBread.innerText =
    totalSelected;

}
    const selectedBread2 =
document.getElementById(
"selectedBread2"
);

if(selectedBread2){

    selectedBread2.innerText =
    totalSelected;

}

    let percent = 0;

    if(totalAllowed > 0){

        percent =
        (totalSelected /
        totalAllowed) * 100;
    }

  const progressBar =
document.getElementById(
"progressBar"
);

if(progressBar){

    progressBar.style.width =
    percent + "%";

}
}
