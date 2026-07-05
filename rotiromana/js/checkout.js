// Pastikan objek CONFIG sudah didefinisikan di file HTML atau script lain sebelum ini

let cart = JSON.parse(localStorage.getItem("cart")) || [];
console.log(cart);

if(cart.length === 0){

alert(
"Keranjang masih kosong"
);

window.location.href="index.html";

}

window.addEventListener("DOMContentLoaded", function () {
    console.log("Checkout Loaded");
    // Jalankan validasi awal saat halaman selesai dimuat
    validateForm();
});

let packageInfo = JSON.parse(localStorage.getItem("packageInfo")) || {};
console.log(packageInfo);

let total = 0;
total += (packageInfo.kotakKecil || 0) * 20000;
total += (packageInfo.kotakBesar || 0) * 35000;

/* ====================
RINGKASAN PESANAN
==================== */
let breadHTML = "";
cart.forEach(item => {
    breadHTML += `
    <div class="bread-grid-item">
        <span class="bread-name">🍞 ${item.name}</span>
        <span class="bread-qty">x${item.qty}</span>
    </div>`;
});

let html = `
<div class="summary-grid">
    <div class="summary-column">
        <h3>📦 Paket Dipilih</h3>
        <div class="package-item">
            <span>📦 Kotak Kecil</span>
            <b>x${packageInfo.kotakKecil || 0}</b>
        </div>
        <div class="package-item">
            <span>🎁 Kotak Besar</span>
            <b>x${packageInfo.kotakBesar || 0}</b>
        </div>
    </div>
    <div class="summary-column">
        <h3>🍞 Varian Dipilih</h3>
        ${breadHTML}
    </div>
</div>
<div class="premium-total">
    <p>TOTAL PEMBAYARAN</p>
    <h1>Rp ${total.toLocaleString("id-ID")}</h1>
</div>`;

const summaryBox = document.getElementById("checkoutSummary");
if (summaryBox) {
    summaryBox.innerHTML = html;
}

console.log("summaryBox:", summaryBox);
console.log("cart:", cart);
console.log("packageInfo:", packageInfo);

/* ====================
QRIS & PAYMENT EVENT
==================== */
const qris = document.getElementById("qrisBox") || document.getElementById("qris"); // Ambil elemen QRIS
const proof = document.getElementById("proofBox");

document.querySelectorAll('input[name="payment"]').forEach(radio => {
    radio.addEventListener("change", () => {
        if (radio.checked && radio.value === "QRIS") {
            if (qris) qris.style.display = "block";
            if (proof) proof.style.display = "block";
        } else {
            if (qris) qris.style.display = "none";
            if (proof) proof.style.display = "none";
        }
        validateForm();
    });
});

/* ====================
VALIDASI FORM
==================== */
document.querySelectorAll("input, textarea").forEach(el => {
    el.addEventListener("input", validateForm);
    el.addEventListener("change", validateForm);
});

function validateForm() {
    const namaEl = document.getElementById("customerName");
    const waEl = document.getElementById("customerPhone");
    const alamatEl = document.getElementById("customerAddress");

    if (!namaEl || !waEl || !alamatEl) return;

    const nama = namaEl.value.trim();
    const wa = waEl.value.trim();
    const alamat = alamatEl.value.trim();

    const deliveryRadio = document.querySelector('input[name="delivery"]:checked');
    const paymentRadio = document.querySelector('input[name="payment"]:checked');

    const delivery = deliveryRadio ? deliveryRadio.value : "";
    const payment = paymentRadio ? paymentRadio.value : "";

    let valid = nama !== "" && wa !== "" && delivery !== "" && payment !== "";

    // Alamat wajib jika diantar
    if (delivery === "Diantar") {
        valid = valid && alamat !== "";
    }

    // QRIS wajib upload bukti
    if (payment === "QRIS") {
        const proofFile = document.getElementById("paymentProof");
        valid = valid && proofFile && proofFile.files.length > 0;
    }

    const waBtn = document.getElementById("whatsappBtn");
    if (waBtn) {
        waBtn.disabled = !valid;
    }

    const warningBox = document.getElementById("warningBox");
    if (warningBox) {
        warningBox.style.display = valid ? "none" : "block";
    }
}

/* ====================
WHATSAPP & SUBMIT PESANAN
==================== */
const whatsappBtn = document.getElementById("whatsappBtn");
if (whatsappBtn) {
    whatsappBtn.addEventListener("click", () => {
        const nama = document.getElementById("customerName").value;
        const wa = document.getElementById("customerPhone").value;
        const alamat = document.getElementById("customerAddress").value;
        const catatan = document.getElementById("customerNote") ? document.getElementById("customerNote").value : "";
        const delivery = document.querySelector('input[name="delivery"]:checked').value;
        const payment = document.querySelector('input[name="payment"]:checked').value;

        const now = new Date();
        const tanggal = now.toLocaleDateString("id-ID", { day: "2-digit", month: "long", year: "numeric" });
        const jam = now.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" });

        const kodePesanan = "ROM-" + new Date().toISOString().slice(2, 10).replace(/-/g, "") + "-" + Math.floor(100 + Math.random() * 900);

        let detailRoti = "";
        cart.forEach(item => {
            detailRoti += `• ${item.name} x${item.qty}\n`;
        });

        let pesan = `★ *PEMESANAN ROTI ROMANA*\n━━━━━━━━━━━━━━━━━━\n\n*Kode Pesanan*\n${kodePesanan}\n\n*Tanggal Pemesanan*\n${tanggal}\n\n*Jam Pemesanan*\n${jam}\n\n━━━━━━━━━━━━━━━━━━\n► *DATA PEMESAN*\n━━━━━━━━━━━━━━━━━━\n\nNama :\n${nama}\n\nWhatsApp :\n${wa}\n\nAlamat :\n${alamat}\n\n━━━━━━━━━━━━━━━━━━\n► *DETAIL PESANAN*\n━━━━━━━━━━━━━━━━━━\n\nKotak Kecil :\n${packageInfo.kotakKecil || 0}\n\nKotak Besar :\n${packageInfo.kotakBesar || 0}\n\nTotal Kapasitas :\n${packageInfo.totalRoti || 0} Roti\n\nVarian Roti :\n\n${detailRoti}\n\n━━━━━━━━━━━━━━━━━━\n► *PENGIRIMAN*\n━━━━━━━━━━━━━━━━━━\n\n${delivery}\n\n━━━━━━━━━━━━━━━━━━\n► *PEMBAYARAN*\n━━━━━━━━━━━━━━━━━━\n\n${payment}\n\n━━━━━━━━━━━━━━━━━━\n► *CATATAN*\n━━━━━━━━━━━━━━━━━━\n\n${catatan.trim() || "Tidak ada catatan"}\n\n━━━━━━━━━━━━━━━━━━\n✓ *RINGKASAN BIAYA*\n━━━━━━━━━━━━━━━━━━\n\nTotal Pembayaran :\nRp ${total.toLocaleString("id-ID")}\n\n━━━━━━━━━━━━━━━━━━\n■ *BUKTI PEMESANAN*\n━━━━━━━━━━━━━━━━━━\n\nKode :\n${kodePesanan}\n\nStatus :\nMenunggu Konfirmasi Admin\n\nTerima kasih telah memesan\ndi *Roti Romana*`;

        // Proses AJAX Fetch ke PHP API
        if (typeof CONFIG !== "undefined" && CONFIG.API) {
           console.log("DATA DIKIRIM", {
    nama: nama,
    telepon: wa,
    alamat: alamat,
    catatan: catatan,
    pengiriman: delivery,
    total: total,
    metode: payment,
    cart: cart
});
            fetch(CONFIG.API + "/simpan_pesanan.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
    nama: nama,
    telepon: wa,
    alamat: alamat,
    catatan: catatan,
    pengiriman: delivery,
    total: total,
    diskon: 0,
    total_bayar: total,
    metode: payment,
    cart: cart
})
            })
            .then(async response => {

    const text = await response.text();

    console.log("SERVER RESPONSE:",text);


    let data;

    try{

        data = JSON.parse(text);

    }catch(e){

        throw new Error(text);

    }


    return data;

})
            .then(data => {
                if (data.success) {
                    alert("Pesanan berhasil disimpan!");
                    
                    // Redirect ke WhatsApp
                    // SESUDAH (Ganti CONFIG.WA_NUMBER dengan string nomor Anda):
const nomorWA = "6282174851520";

const url =
`https://wa.me/${nomorWA}?text=` +
encodeURIComponent(pesan);

window.open(url, "_blank");
                    // Bersihkan Keranjang
                    localStorage.removeItem("cart");
                    localStorage.removeItem("packageInfo");
                    window.location.href = "index.html"; // Opsional: tendang ke index setelah sukses
                } else {
                    alert("Gagal menyimpan ke server: " + (data.message || "Terjadi kesalahan"));
                }
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi gangguan koneksi ke server, tapi Anda tetap bisa melanjutkan ke WhatsApp.");
                window.open(`https://wa.me/${CONFIG.WA_NUMBER}?text=` + encodeURIComponent(pesan), "_blank");
            });
        } else {
            // Fallback jika objek CONFIG lupa diset
            window.open(`https://wa.me/6282174851520?text=` + encodeURIComponent(pesan), "_blank");
        }
    });
}

/* ====================
PREVIEW UPLOAD BUKTI
==================== */
const paymentProof = document.getElementById("paymentProof");
if (paymentProof) {
    paymentProof.addEventListener("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const uploadTitle = document.querySelector(".upload-content h3");
                if (uploadTitle) uploadTitle.innerHTML = "✅ Bukti Pembayaran Berhasil Dipilih";

                const prevImg = document.getElementById("previewImage");
                if (prevImg) prevImg.src = e.target.result;

                const prevCont = document.getElementById("previewContainer");
                if (prevCont) prevCont.style.display = "block";
            };
            reader.readAsDataURL(file);
        }
    });
}

/* ====================
TOGGLE PENGIRIMAN
==================== */
document.querySelectorAll('input[name="delivery"]').forEach(radio => {
    radio.addEventListener("change", toggleAddressField);
});

function toggleAddressField() {
    const delivery = document.querySelector('input[name="delivery"]:checked')?.value;
    const alamat = document.getElementById("customerAddress");
    const addressGroup = document.getElementById("addressGroup");

    if (!alamat) return;

    if (delivery === "Ambil Sendiri") {
        alamat.removeAttribute("required");
        alamat.placeholder = "Alamat tidak diperlukan untuk ambil sendiri";
        alamat.style.opacity = ".7";
        if (addressGroup) addressGroup.style.display = "none";
    } else {
        alamat.setAttribute("required", "required");
        alamat.placeholder = "Masukkan alamat lengkap";
        alamat.style.opacity = "1";
        if (addressGroup) addressGroup.style.display = "block";
    }

    validateForm();
}