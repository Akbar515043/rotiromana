document.addEventListener("DOMContentLoaded", () => {

const input = document.getElementById("search");

if(!input) return;

input.addEventListener("keyup", function(){

let keyword = this.value.toLowerCase();

document.querySelectorAll("tbody tr")
.forEach(row=>{

row.style.display =
row.innerText.toLowerCase().includes(keyword)
? ""
: "none";

});

});

});