
const slider = document.querySelector("#slider");
let sliderSection = document.querySelectorAll(".slider__section");
let sliderSectionLast = sliderSection[sliderSection.length -1];

const btnLeft = document.querySelector("#btn-left");
const btnRight = document.querySelector("#btn-right");

slider.insertAdjacentElement('afterbegin', sliderSectionLast);

function Next() {

    let sliderSectionFirst = document.querySelectorAll(".slider__section")[0];
    slider.style.marginLeft = "-200%";
    slider.style.transition = "all 0.5s";
    btnRight.style.display = "none";
    setTimeout(function(){

        
        slider.style.transition = "none";
        slider.insertAdjacentElement('beforeend', sliderSectionFirst);
        slider.style.marginLeft = "-100%";
        btnRight.style.display = "block";
    }, 500);
}

btnRight.addEventListener('click', function(){
Next();

});




function Auto() {

    let sliderSectionFirst = document.querySelectorAll(".slider__section")[0];
    slider.style.marginLeft = "-200%";
    slider.style.transition = "all 0.3s";
    setTimeout(function(){

        
        slider.style.transition = "none";
        slider.insertAdjacentElement('beforeend', sliderSectionFirst);
        slider.style.marginLeft = "-100%";
    }, 500);
}


function Prev() {
    let sliderSection = document.querySelectorAll(".slider__section");
    let sliderSectionLast = sliderSection[sliderSection.length -1];

    slider.style.marginLeft = "0";
    slider.style.transition = "all 0.3s";
    btnLeft.style.display = "none";
    setTimeout(function(){

        slider.style.transition = "none";
        slider.insertAdjacentElement('afterbegin', sliderSectionLast);
        slider.style.marginLeft = "-100%";
        btnLeft.style.display = "block";
    }, 500);
}

btnRight.addEventListener('click', function(){
Next();

});


btnLeft.addEventListener('click', function(){
    Prev();
    
    });
setInterval(function(){

Auto();

}, 5000);


    




