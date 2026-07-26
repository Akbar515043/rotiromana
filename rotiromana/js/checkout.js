/*==================================================
=          CHECKOUT.JS ROTI ROMANA
=          REFACTOR PART 1
==================================================*/


/*===============================
=        LOAD STORAGE
===============================*/

let cart = JSON.parse(localStorage.getItem("cart")) || [];

let packageInfo = JSON.parse(localStorage.getItem("packageInfo")) || {
    totalRoti:0,
    totalHarga:0,
    paket:[]
};

let promo = JSON.parse(localStorage.getItem("promo")) || null;

let total = 0;
let diskon = 0;
let totalBayar = 0;


/*===============================
=        ELEMENT
===============================*/

const summary = document.getElementById("checkoutSummary");
const subtotalElement = document.getElementById("subtotal-price");
const discountElement = document.getElementById("discount-price");
const totalElement = document.getElementById("total-price");


/*===============================
=        FORMAT RUPIAH
===============================*/

function rupiah(value){
    return "Rp " + Number(value).toLocaleString("id-ID");
}


/*===============================
=        LOAD DATA
===============================*/

function loadCheckoutData(){

    cart = JSON.parse(localStorage.getItem("cart")) || [];

    packageInfo = JSON.parse(localStorage.getItem("packageInfo")) || {
        totalRoti:0,
        totalHarga:0,
        paket:[]
    };

    promo = JSON.parse(localStorage.getItem("promo")) || null;

    hitungTotal();
}


/*===============================
=        HITUNG TOTAL
===============================*/

function hitungTotal(){

    total = Number(packageInfo.totalHarga) || 0;

    diskon = 0;

    if(promo && promo.diskon){
        diskon = Math.round(
            total * Number(promo.diskon) / 100
        );
    }

    totalBayar = total - diskon;
}


/*===============================
=        TOAST MESSAGE
===============================*/

function showToast(message,type="success"){

    const old = document.querySelector(".toast-romana");

    if(old) old.remove();

    const toast = document.createElement("div");

    toast.className = "toast-romana " + type;

    toast.innerHTML = message;

    document.body.appendChild(toast);

    setTimeout(()=>{
        toast.classList.add("show");
    },10);

    setTimeout(()=>{

        toast.classList.remove("show");

        setTimeout(()=>{
            toast.remove();
        },300);

    },2500);

}

/*==================================
=     SUCCESS ORDER TOAST
==================================*/

function showOrderSuccessToast(){

    const old =
    document.querySelector(".top-success-toast");

    if(old) old.remove();

    const toast =
    document.createElement("div");

    toast.className =
    "top-success-toast";

    toast.innerHTML = `

        <div class="top-success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <div class="top-success-text">

            <h3>Pesanan Berhasil Dibuat</h3>

            <p>
            Pesanan Anda telah berhasil dikirim.
            </p>

        </div>

    `;

    document.body.appendChild(toast);

    requestAnimationFrame(()=>{

        toast.classList.add("show");

    });

    setTimeout(()=>{

        toast.classList.add("hide");

    },3000);

    setTimeout(()=>{

        toast.remove();

    },3600);

}

 /*==================================================
=          CHECKOUT SUMMARY RENDER
=          REFACTOR PART 2
==================================================*/


function renderCheckoutSummary(){

    loadCheckoutData();

    if(!summary) return;


    let breadHTML = "";


    if(cart.length === 0){

        breadHTML = `
        <div class="bread-item-card">
            <div class="bread-info">
                <span>
                Tidak ada varian roti dipilih
                </span>
            </div>
        </div>`;

    }else{

        cart.forEach(item=>{

            breadHTML += `
            <div class="bread-item-card">

                <div class="bread-left">

                    <div class="bread-icon">
                        <i class="fa-solid fa-bread-slice"></i>
                    </div>

                    <div class="bread-info">
                        <h4>${item.name}</h4>
                        <span>
                        Roti Romana Premium
                        </span>
                    </div>

                </div>

                <div class="bread-qty">
                    x${item.qty}
                </div>

            </div>`;

        });

    }



    let paketHTML = "";


    if(packageInfo.paket.length > 0){

        packageInfo.paket.forEach(item=>{

            paketHTML += `

            <div class="package-item">

                <span>
                📦 ${item.nama}
                </span>

                <strong>
                x${item.qty}
                </strong>

                <small>
                Isi ${item.isi} Roti
                </small>

            </div>

            `;

        });

    }else{

        paketHTML = `
        <div class="package-item">
            Belum ada paket dipilih
        </div>`;

    }



    summary.innerHTML = `

    <div class="checkout-summary-grid">


        <div class="checkout-package-card">

            <h3>
            <i class="fa-solid fa-box"></i>
            Paket Dipilih
            </h3>

            ${paketHTML}

        </div>



        <div class="checkout-bread-card">

            <h3>
            <i class="fa-solid fa-bread-slice"></i>
            Isi Roti
            </h3>

            ${breadHTML}

        </div>


    </div>


    <br>


    <div class="checkout-payment-card">


        <h2>
        Total Pembayaran
        </h2>


        <div class="payment-row">

            <span>
            Subtotal
            </span>

            <strong>
            ${rupiah(total)}
            </strong>

        </div>



        ${
            diskon > 0 ?

            `
            <div class="payment-row">

                <span>
                Diskon Promo
                </span>

                <strong style="color:#22c55e">

                - ${rupiah(diskon)}

                </strong>

            </div>
            `
            :
            ""
        }



        <hr>



        <div class="payment-grand-total">

            <span>
            Total Bayar
            </span>


            <h1>
            ${rupiah(totalBayar)}
            </h1>


        </div>


    </div>

    `;


    updateTotalDisplay();

}



/*==================================================
=          UPDATE TOTAL DISPLAY
==================================================*/


function updateTotalDisplay(){

    if(subtotalElement){

        subtotalElement.innerHTML =
        rupiah(total);

    }


    if(discountElement){

        discountElement.innerHTML =
        rupiah(diskon);

    }


    if(totalElement){

        totalElement.innerHTML =
        rupiah(totalBayar);

    }

}

 /*==================================================
=          FORM VALIDATION & PAYMENT
=          REFACTOR PART 3
==================================================*/


/*===============================
=        VALIDASI FORM
===============================*/

function validateForm(){

    const nama =
    document.getElementById("customerName")?.value.trim();


    const wa =
    document.getElementById("customerPhone")?.value.trim();


    const alamat =
    document.getElementById("customerAddress")?.value.trim();


    const delivery =
    document.querySelector(
        "input[name='delivery']:checked"
    )?.value;


    const payment =
    document.querySelector(
        "input[name='payment']:checked"
    )?.value;



    let valid =
    nama &&
    wa &&
    delivery &&
    payment;



    if(delivery === "Diantar"){

        valid =
        valid &&
        alamat;

    }



    if(payment === "QRIS"){

        const proof =
        document.getElementById(
            "paymentProof"
        );

        valid =
        valid &&
        proof &&
        proof.files.length > 0;

    }



    const btn =
    document.getElementById(
        "whatsappBtn"
    );


    if(btn){

        btn.disabled =
        !valid;

    }

}



/*===============================
=        INPUT EVENT
===============================*/


window.addEventListener(
"DOMContentLoaded",
()=>{


    document
    .querySelectorAll(
        "input, textarea"
    )
    .forEach(el=>{


        el.addEventListener(
            "input",
            validateForm
        );


        el.addEventListener(
            "change",
            validateForm
        );


    });


});




/*===============================
=        LOAD QRIS
===============================*/


function loadQRIS(){

    console.log("LOAD QRIS DIPANGGIL");


    fetch(
        "/rotiromana/api/get_qris.php"
    )

    .then(res=>res.json())

    .then(data=>{


        console.log(
            "DATA QRIS:",
            data
        );


        const img =
        document.getElementById(
            "qrisImage"
        );


        if(img){

            img.src =
            "http://localhost/"
            +
            data.gambar;


            img.style.display="block";


            console.log(
                "SRC QRIS:",
                img.src
            );

        }


    })

    .catch(err=>{

        console.error(
            "QRIS ERROR:",
            err
        );

    });

}

/*===============================
=        PAYMENT TOGGLE
===============================*/


document
.querySelectorAll(
    "input[name='payment']"
)
.forEach(input=>{


    input.addEventListener(
    "change",
    ()=>{


        const box =
        document.getElementById(
            "qrisPreview"
        );


        if(!box)
            return;



        if(
            input.value==="QRIS" &&
            input.checked
        ){

            box.style.display =
            "block";

        }else{


            box.style.display =
            "none";


        }


    });


});




/*===============================
=        PREVIEW BUKTI QRIS
===============================*/


const proofInput =
document.getElementById(
    "paymentProof"
);



if(proofInput){


    proofInput
    .addEventListener(
    "change",
    function(){


        const file =
        this.files[0];


        if(!file)
            return;



        const reader =
        new FileReader();



        reader.onload =
        function(){


            const img =
            document.getElementById(
                "previewImage"
            );


            const container =
            document.getElementById(
                "previewContainer"
            );



            if(img){

                img.src =
                reader.result;

            }



            if(container){

                container.style.display =
                "block";

            }


        };



        reader.readAsDataURL(
            file
        );


    });


}

/*==================================================
=          WHATSAPP + DATABASE
=          REFACTOR PART 4
==================================================*/


const whatsappBtn =
document.getElementById(
    "whatsappBtn"
);



if(whatsappBtn){

    whatsappBtn.addEventListener(
    "click",
    ()=>{


        loadCheckoutData();


        const nama =
        document.getElementById(
            "customerName"
        ).value;


        const wa =
        document.getElementById(
            "customerPhone"
        ).value;


        const alamat =
        document.getElementById(
            "customerAddress"
        ).value;


        const catatan =
        document.getElementById(
            "customerNote"
        )?.value || "-";



        const delivery =
        document.querySelector(
            "input[name='delivery']:checked"
        ).value;



        const payment =
        document.querySelector(
            "input[name='payment']:checked"
        ).value;




        const kodePesanan =
        "ROM-" +
        new Date()
        .toISOString()
        .slice(2,10)
        .replace(/-/g,"")
        +
        "-" +
        Math.floor(
            100 +
            Math.random()*900
        );



        const sekarang =
        new Date();



        const tanggal =
        sekarang.toLocaleDateString(
            "id-ID",
            {
                day:"2-digit",
                month:"long",
                year:"numeric"
            }
        );



        const jam =
        sekarang.toLocaleTimeString(
            "id-ID",
            {
                hour:"2-digit",
                minute:"2-digit"
            }
        );



        let detailPaket = "";



        packageInfo.paket
        .forEach(item=>{


            detailPaket +=
`
• ${item.nama}
Jumlah : ${item.qty}
Isi : ${item.isi} Roti

`;


        });





        let detailRoti = "";



        cart.forEach(item=>{


            detailRoti +=
`
• ${item.name}
Qty : ${item.qty}

`;


        });






        const pesan =

`★ PESANAN ROTI ROMANA
━━━━━━━━━━━━━━

Kode Pesanan :
${kodePesanan}

Tanggal :
${tanggal}

Jam :
${jam}


━━━━━━━━━━━━━━
DATA PEMESAN
━━━━━━━━━━━━━━

Nama :
${nama}

WhatsApp :
${wa}

Alamat :
${alamat || "-"}


━━━━━━━━━━━━━━
DETAIL PESANAN
━━━━━━━━━━━━━━

PAKET

${detailPaket}


VARIAN ROTI

${detailRoti}



━━━━━━━━━━━━━━
PENGIRIMAN
━━━━━━━━━━━━━━

${delivery}



━━━━━━━━━━━━━━
PEMBAYARAN
━━━━━━━━━━━━━━

Metode :
${payment}



${
promo && promo.kode

?

`
━━━━━━━━━━━━━━
PROMO

Kode :
${promo.kode}

Diskon :
${promo.diskon}%

Potongan :
${rupiah(diskon)}
`

:""

}



━━━━━━━━━━━━━━
CATATAN

${catatan}



━━━━━━━━━━━━━━
TOTAL BAYAR

${rupiah(totalBayar)}



Terima kasih telah memesan
di Roti Romana.
`;





        const kirimWA = ()=>{


            window.open(

            "https://wa.me/"
            +
            CONFIG.WA_NUMBER
            +
            "?text="
            +
            encodeURIComponent(
                pesan
            ),

            "_blank"

            );


        };





        const proof =
        document.getElementById(
            "paymentProof"
        );





        if(
            payment==="QRIS" &&
            proof &&
            proof.files.length > 0
        ){


            const formData =
            new FormData();


            formData.append(
                "bukti",
                proof.files[0]
            );


            formData.append(
                "kode_pesanan",
                kodePesanan
            );



            fetch(
                CONFIG.API+
                "/upload_bukti.php",
                {
                    method:"POST",
                    body:formData
                }
            )


            .then(res=>res.json())


            .then(data=>{


                simpanPesanan(

                    nama,
                    wa,
                    alamat,
                    catatan,
                    delivery,
                    payment,
                    kodePesanan,
                    data.file || "",
                    kirimWA

                );


            })


            .catch(()=>{


                simpanPesanan(

                    nama,
                    wa,
                    alamat,
                    catatan,
                    delivery,
                    payment,
                    kodePesanan,
                    "",
                    kirimWA

                );


            });


        }
        else{


            simpanPesanan(

                nama,
                wa,
                alamat,
                catatan,
                delivery,
                payment,
                kodePesanan,
                "",
                kirimWA

            );


        }



    });


}





/*==================================================
=          SIMPAN DATABASE
==================================================*/


function simpanPesanan(
nama,
wa,
alamat,
catatan,
delivery,
payment,
kodePesanan,
bukti,
callback
){


    fetch(

    CONFIG.API+
    "/simpan_pesanan.php",

    {

        method:"POST",

        headers:{
            "Content-Type":
            "application/json"
        },


        body:
        JSON.stringify({

            nama:nama,

            telepon:wa,

            alamat:alamat,

            catatan:catatan,

            pengiriman:
            delivery,


            paket:
            packageInfo.paket,


            cart:
            cart,


            subtotal:
            total,


            diskon:
            diskon,


            total_bayar:
            totalBayar,


            kode_promo:
            promo
            ?
            promo.kode
            :
            "",


            metode:
            payment,


            kode_pesanan:
            kodePesanan,


            bukti_pembayaran:
            bukti


        })


    })



    .then(res=>res.json())


    .then(data=>{


        if(!data.success){

            console.log(
            "Database gagal"
            );

        }

        showOrderSuccessToast();

    sessionStorage.setItem("orderCompleted","true");

    clearRomanaOrder();

    setTimeout(()=>{

    callback();

    },700);


    })



    .catch(err=>{


        console.log(
            err
        );


        callback();


    });



}

function clearRomanaOrder(){

    localStorage.removeItem("cart");

    localStorage.removeItem("packageInfo");

    localStorage.removeItem("orderPackageInfo");

    localStorage.removeItem("checkoutData");

    localStorage.removeItem("promo");

}


/*==================================
=       RESET SEMUA PESANAN
==================================*/

function resetOrderData(){

    localStorage.removeItem("cart");
    localStorage.removeItem("packageInfo");
    localStorage.removeItem("orderPackageInfo");
    localStorage.removeItem("promo");
    localStorage.removeItem("checkoutData");

    sessionStorage.removeItem(
        "checkout_active"
    );

}

/*==================================================
=          FINAL LOAD
==================================================*/


window.addEventListener(
"DOMContentLoaded",
()=>{


    loadCheckoutData();


    renderCheckoutSummary();


    validateForm();


    loadQRIS();


});