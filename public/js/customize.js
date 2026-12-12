$(document).ready(function(){
	var header = $('.sticky-bar');
	var logo = $('.logo');
    var win = $(window);
    win.on('scroll', function() {
        var scroll = win.scrollTop();
        if (scroll < 50) {
            header.removeClass('stick');
            logo.removeClass('small');
        } else {
            header.addClass('stick');
            logo.addClass('small');
        }
    });
    
    $('.mobilemenubar').click(function(){
       $('#fbboxdiv3').animate({"margin-right": '+=100%'});
       $(".closemobilecanvas").addClass('fbboxdiv3');
       $("body").css('overflow-y','hidden');
    });
    $('#fbboxdiv4').click(function(){
     $(".closemobilecanvas").removeClass('fbboxdiv3');
     $("body").css('overflow-y','');
     $('#fbboxdiv3').animate({"margin-right": '-=100%'});
     
    });
    
    $('.closemobilecanvas').click(function(){
       $('#fbboxdiv3').animate({"margin-right": '-=100%'});
       $("body").css('overflow-y','');
       $(".closemobilecanvas").removeClass('fbboxdiv3');
    });
    
    
    $('.mobile-menu-body ul li').click(function(){
        $(this).find('ul.submenu').toggle();
    });
    

});