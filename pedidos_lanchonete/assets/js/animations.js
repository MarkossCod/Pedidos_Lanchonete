document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".card").forEach(el=>{
        el.style.opacity=0;
        setTimeout(()=>el.style.opacity=1,100);
    });
});