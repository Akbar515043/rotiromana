// ==========================
// GRAFIK
// ==========================

fetch("api/grafik_penjualan.php")
.then(response=>response.json())
.then(data=>{

console.log("DATA GRAFIK :",data);


const labels=[];
const totals=[];

data.forEach(item=>{

labels.push(item.tanggal);
totals.push(parseInt(item.total));

});

const ctx=document.getElementById("salesChart");

if(ctx){

new Chart(ctx,{

type:"bar",

data:{

labels:labels,

datasets:[{

label:"Penjualan",

data:totals,

borderWidth:1

}]

},

options:{

responsive:true,

maintainAspectRatio:false,

scales:{

y:{
beginAtZero:true
}

}

}

});

}

})

.catch(error=>console.log(error));


// ==========================
// SIDEBAR
// ==========================

// ==========================
// SIDEBAR
// ==========================


window.toggleSidebar = function(){

const sidebar =
document.getElementById("sidebar");


const overlay =
document.getElementById("sidebarOverlay");


if(sidebar){

classList.toggle("open")

}


if(overlay){

overlay.classList.toggle("show");

}


};


// ==========================
// NOTIFIKASI
// ==========================

/* ============================
   NOTIFICATION DROPDOWN
============================ */


const notifBtn =
document.getElementById("notifBtn");


const notifBox =
document.getElementById("notifBox");


if(notifBtn && notifBox){


notifBtn.onclick=function(e){

e.stopPropagation();

notifBox.classList.toggle("show");

};



notifBox.onclick=function(e){

e.stopPropagation();

};


document.onclick=function(){

notifBox.classList.remove("show");

};


}


// ==========================
// PROFILE
// ==========================

function toggleProfile(){

document
.getElementById("profileMenu")
.classList.toggle("show");

}

document.addEventListener("click",function(e){

const profile=document.querySelector(".profile-wrapper");

if(profile && !profile.contains(e.target)){

const menu=document.getElementById("profileMenu");

if(menu){

menu.classList.remove("show");

}

}

});

console.log(window);
console.log(window.toggleSidebar);