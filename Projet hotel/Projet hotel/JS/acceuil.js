let images = document.getElementsByClassName('images');
let imageActuelle = 0;
let precedent = document.getElementById('bouton_precedent');
precedent.addEventListener('click', function avant(){
    changement (imageActuelle-1);
});
let suivant = document.getElementById('bouton_suivant');
suivant.addEventListener('click', function apres(){
    changement (imageActuelle+1);
});
function changement(position){
    if (position >= images.length){
        position=0;
    }
    if (position < 0){
        position=images.length-1;
    }
    images[imageActuelle].classList.toggle("actif");
    images[position].classList.toggle("actif");
    imageActuelle = position;
}
let acc = document.getElementsByClassName("bouton_section");
for (let i = 0; i < acc.length; i++) {
    acc[i].addEventListener("click", function() {
        let changement = document.getElementsByClassName("bouton_section");
        for (let j = 0; j<changement.length; j++){
            if (changement[j].nextElementSibling.style.display==="block"){
                changement[j].nextElementSibling.style.display="none";
            }
        };
        this.classList.toggle("actif");
            var panel = this.nextElementSibling;
            if (panel.style.display === "block") {
                panel.style.display = "none";
            } 
            else {
                panel.style.display = "block";
            }
})};
let menuHamburger = document.getElementsByClassName("menu_hamburger")[0];
let navigation = document.getElementsByClassName("navigation")[0];
menuHamburger.addEventListener("click", function (){
    navigation.classList.toggle("menu_actif");
    if (navigation.classList.contains("menu_actif")){
    document.body.style.overflow="hidden";
    }
    else{
        document.body.style.overflowY="scroll";
    }
});
const ANGLE = 50;
let card = document.querySelectorAll(".carte");
card.forEach((element) => {
    floatable(element);
});
function floatable (targetElement) {
    let content = targetElement.querySelector(".cartes");
    console.log(content);
    targetElement.addEventListener('mouseout', e => {
    content.style.transform = 'perspective(400px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) translateZ(40px)';
    content.style.transition = 'all 0.25s linear';
});
function floatable (targetElement) {
    let content = targetElement.querySelector(".cartes");
targetElement.addEventListener('mousemove', e => {
    let w = targetElement.clientWidth;
    let h = targetElement.clientHeight;
    let y = (e.offsetX - w * 0.5) / w * ANGLE;
    let x = (1 - (e.offsetY - h * 0.5)) / h * ANGLE;
    content.style.transform = 'perspective(600px) rotateX(${x}deg) rotateY(${y}deg)';
});
}
}
document.addEventListener("mousemove", function(e) {
    let sparkle = document.createElement("div");
    sparkle.classList.add("sparkle");
    document.getElementById("sparkle-container").appendChild(sparkle);

    sparkle.style.left = e.clientX + "px";
    sparkle.style.top = e.clientY + "px";

    setTimeout(() => {
        sparkle.remove();
    }, 500);
});










window.addEventListener('scroll', function() {
    
    var introduction1 = document.querySelector('.introduction1');
    var introduction2 = document.querySelector('.introduction2');
    var introduction3 = document.querySelector('.introduction3');

    var img1 = document.querySelector('.img1');
    var img2 = document.querySelector('.img2');
    var img3 = document.querySelector('.img3');

    var introduction1Position = introduction1.getBoundingClientRect();
    var introduction2Position = introduction2.getBoundingClientRect();
    var introduction3Position = introduction3.getBoundingClientRect();

    var img1Position = img1.getBoundingClientRect();
    var img2Position = img2.getBoundingClientRect();
    var img3Position = img3.getBoundingClientRect();

    


    if ( introduction1Position.top <= window.innerHeight * 0.55 && introduction1Position.bottom >= 0) {
        introduction1.classList.add('visible');
    } else {
        introduction1.classList.remove('visible');  
    }

    if ( img1Position.top <= window.innerHeight * 0.8 && img1Position.bottom >= 0) {
        img1.classList.add('visible');
    } else {
        img1.classList.remove('visible');  
    }

    if ( img2Position.top <= window.innerHeight * 0.8 && img2Position.bottom >= 0) {
        img2.classList.add('visible');
    } else {
        img2.classList.remove('visible');  
    }

    if ( introduction2Position.top <= window.innerHeight * 0.55 && introduction2Position.bottom >= 0) {
        introduction2.classList.add('visible');
    } else {
        introduction2.classList.remove('visible');  
    }

    if ( introduction3Position.top <= window.innerHeight * 0.55&& introduction3Position.bottom >= 0) {
        introduction3.classList.add('visible');
    } else {
        introduction3.classList.remove('visible');  
    }

    if ( img3Position.top <= window.innerHeight * 0.8 && img3Position.bottom >= 0) {
        img3.classList.add('visible');
    } else {
        img3.classList.remove('visible');  
    }

});










let circle = document.querySelector('.circle');
let slider = document.querySelector('.slider');
let list = document.querySelector('.list');
let prev = document.getElementById('prev');
let next = document.getElementById('next');
let items = document.querySelectorAll('.list .item');
let count = items.length;
let active = 1;
let leftTransform = 0;
let width_item = items[active].offsetWidth;

next.onclick = () => {
    active = active >= count - 1 ? count - 1 : active + 1;
    runCarousel();
}
prev.onclick = () => {
    active = active <= 0 ? active : active - 1;
    runCarousel();
}
function runCarousel() {
    prev.style.display = (active == 0) ? 'none' : 'block';
    next.style.display = (active == count - 1) ? 'none' : 'block';


    let old_active = document.querySelector('.item.active');
    if(old_active) old_active.classList.remove('active');
    items[active].classList.add('active');

     leftTransform = width_item * (active - 1) * -1;
    list.style.transform = `translateX(${leftTransform}px)`;
}
runCarousel();


// Set Text on a Circle
let textCircle = circle.innerText.split('');
circle.innerText = '';
textCircle.forEach((value, key) => {
    let newSpan =  document.createElement("span");
    newSpan.innerText = value;
    let rotateThisSpan = (360 / textCircle.length) * (key + 1);
    newSpan.style.setProperty('--rotate', rotateThisSpan + 'deg');
    circle.appendChild(newSpan); 
});


document.querySelector('.see-more').addEventListener('click', function() {
 
    const section = document.querySelector('.logo');
    
    section.scrollIntoView({
        behavior: 'smooth',  
        block: 'start'      
    });
});

document.querySelector('.message').addEventListener('click', function() {
    const footer = document.querySelector('.footer');
    
    footer.scrollIntoView({
        behavior: 'smooth',  
        block: 'start'      
    });
});