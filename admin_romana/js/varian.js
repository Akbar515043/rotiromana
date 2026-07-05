const search =
document.getElementById(
"searchVarian"
);

search.addEventListener(
"keyup",
function(){

let value =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
"#varianTable tr"
);

rows.forEach(row=>{

let nama =
row.children[2]
.innerText
.toLowerCase();

row.style.display =
nama.includes(value)
? ""
: "none";

});

});