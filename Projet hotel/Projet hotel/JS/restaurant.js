function toggleMenu() {
    const nav = document.querySelector('.navigation');
    nav.classList.toggle('menu_actif');
}
window.addEventListener('scroll', function() {
            
    var introductionSection = document.querySelector('.introduction');

    
    var scrollPosition = window.scrollY;

    
    var colorValue = Math.min(scrollPosition / 9 + 201, 255); // Tăng dần giá trị từ 0 đến 255

    introductionSection.style.backgroundColor = `rgb(${colorValue}, ${colorValue}, ${colorValue})`;
});

window.addEventListener('scroll', function() {
    var chef1 = document.querySelector('.chef1');
    
    var introductionchef2 = document.querySelector('.introduction-chef2');
    var photochef2 = document.querySelector('.photo-chef2');
    
    var equipe =document.querySelector('.equipe')
    var introductionequipe =document.querySelector('.introduction-equipe')

    var chef1Position = chef1.getBoundingClientRect();
    
    var introductionchef2Position = introductionchef2.getBoundingClientRect();
    var photochef2Position = photochef2.getBoundingClientRect();

    var equipePosition = equipe.getBoundingClientRect();
    var introductionequipePosition = introductionequipe.getBoundingClientRect();

    if (window.innerWidth > 600 && chef1Position.top <= window.innerHeight * 0.7 && chef1Position.bottom >= 0) {
        chef1.classList.add('visible');
    } else {
        chef1.classList.remove('visible');  
    }

    if (window.innerWidth > 600 && introductionchef2Position.top <= window.innerHeight * 0.68 && introductionchef2Position.bottom >= 0) {
        introductionchef2.classList.add('visible');  
    } else {
        introductionchef2.classList.remove('visible');  
    }

    
    if (window.innerWidth > 600 && photochef2Position.top <= window.innerHeight * 0.8 && photochef2Position.bottom >= 0) {
        photochef2.classList.add('visible');  
    } else {
        photochef2.classList.remove('visible');  
    }


    if (window.innerWidth > 600 && equipePosition.top <= window.innerHeight * 1.4 && equipePosition.bottom >= 0) {
        equipe.classList.add('visible');  
    } else {
        equipe.classList.remove('visible');  
    }

    if (window.innerWidth > 600 && introductionequipePosition.top <= window.innerHeight * 1.2 && introductionequipePosition.bottom >= 0) {
        introductionequipe.classList.add('visible');  
    } else {
        introductionequipe.classList.remove('visible');  
    }
});

