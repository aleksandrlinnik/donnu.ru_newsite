var slider_list = document.querySelectorAll('.home_slider_list .item_list');
var slider = document.querySelectorAll('.home_slider_main .item');
var currentSlide = -1;
//var slideInterval = addEventSliderList();
var slideInterval = nextSlide();
var slideInterval = setInterval(nextSlide, 3000);

function heightSliderList() {
    $('.home_slider_list').height($('.home_slider_main').height());
    //$('.home_aboutUniversity').css('min-height', $('.home_rector').height());
    $('.home_aboutUniversity').height($('.home_rector').height());
}

function addEventSliderList() {
    var list = document.getElementsByClassName('item_list');
    for (var i = 0; i < list.length; i++) {
        list[i].addEventListener('click', function () {

        }, false);
    }
}

function nextSlide() {
    if (currentSlide != -1) {
        slider_list[currentSlide].className = 'item_list';
        slider[currentSlide].className = 'item';
    }
    currentSlide = (currentSlide + 1) % slider_list.length;
    slider_list[currentSlide].className = 'item_list showing';
    slider[currentSlide].className = 'item showing';

    heightSliderList();
}

$('.global_hello_block .lang').eq(0).addClass('active').fadeIn(1000);
setInterval('blockAnimate();', 5000);

function blockAnimate() {
    var length = $('.global_hello_block .lang').length - 1;
    $('.global_hello_block .lang').each(function (index) {
        if ($(this).hasClass('active') && index != length) {
            $(this).removeClass('active').fadeOut(1000).next('.lang').addClass('active').fadeIn(1000);
            return false;
        } else if (index == length) {
            $(this).removeClass('active').fadeOut(1000);
            $('.global_hello_block .lang').eq(0).addClass('active').fadeIn(1000);
            return false;
        }
    });
};