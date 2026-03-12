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