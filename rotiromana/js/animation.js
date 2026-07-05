window.addEventListener('load',()=>{

document.querySelector('.loader').style.display='none';

});

const hiddenElements = document.querySelectorAll('.hidden');

const observer = new IntersectionObserver((entries)=>{
    entries.forEach((entry)=>{
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
});

hiddenElements.forEach((el)=>observer.observe(el));