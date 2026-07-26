const kode=document.getElementById("kode");

const previewKode=document.getElementById("previewKode");

const diskon=document.getElementById("diskon");

const diskonText=document.getElementById("diskonText");

const previewDiskon=document.getElementById("previewDiskon");

if(kode){

kode.onkeyup=function(){

previewKode.innerHTML=this.value.toUpperCase();

}

}

if(diskon){

diskon.oninput=function(){

diskonText.innerHTML=this.value;

previewDiskon.innerHTML=this.value;

}

}