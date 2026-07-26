// ==============================
// Preview Foto Profil
// ==============================

const fotoInput = document.getElementById("fotoInput");
const previewFoto = document.getElementById("previewFoto");

if (fotoInput && previewFoto) {

    fotoInput.addEventListener("change", function () {

        const file = this.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {

            previewFoto.src = e.target.result;

        }

        reader.readAsDataURL(file);

    });

}

// ==============================
// Validasi Form
// ==============================

const form = document.getElementById("settingForm");

if (form) {

    form.addEventListener("submit", function () {

        const btn = this.querySelector("button");

        btn.disabled = true;

        btn.innerHTML = "⏳ Menyimpan...";

    });

}

// ==========================
// SHOW PASSWORD
// ==========================

const togglePassword = document.getElementById("togglePassword");

const password = document.getElementById("password");

if(togglePassword){

togglePassword.addEventListener("click",()=>{

if(password.type==="password"){

password.type="text";

togglePassword.innerHTML=
'<i class="fa-solid fa-eye-slash"></i>';

}else{

password.type="password";

togglePassword.innerHTML=
'<i class="fa-solid fa-eye"></i>';

}

});

}