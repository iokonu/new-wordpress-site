$(document).ready(function() {
    $(".menu_toggle").click(function() {
        $("body").toggleClass("nav_open")
    }); $(".menu_overlay, .close_menu_btn").click(function() {
        $("body").removeClass("nav_open")
    });
    // Mobile menu toggle

    $('.accordion_toggle').on('click', function() {
        const $content = $(this).next('.footer_acc_content');
        const isActive = $content.hasClass('active');
        $('.footer_acc_content').removeClass('active');
        $('.accordion_toggle').removeClass('active');
        if (!isActive) {
            $content.addClass('active');
            $(this).addClass('active');
        }
    });
    // Footer Accordion on Mobile ends

    $(".hero_banner").slick({
        fade: true,
        infinite: 1,
        slidesToShow: 1,
        // speed: 1500, // duration of animation in ms
        cssEase: 'ease-in-out',
        autoplay: true,
        autoplaySpeed: 6000,
        arrows: false,
        dots: true
    });
    // Hero banner slider animation

    $('.primary_cta').each(function() {
        var $this = $(this);

        // Only wrap if it doesn't already contain a span
        if ($this.find('span').length === 0) {
            $this.wrapInner('<span></span>');
        }
    });

    $('.about_nav a').on('click', function (e) {
        e.preventDefault();
        var linkEl   = $(this);
        var targetId = linkEl.attr('href');
        var targetEl = $(targetId);
        $('.about_nav a').removeClass('active');
        linkEl.addClass('active');
        if (targetEl.length) {
            $('html, body').animate({
                scrollTop: targetEl.offset().top
            }, 700);
        }
        history.replaceState(null, null, ' ');
    });
    // About scroll to effect


    $(".values_ssaslider").slick({
        arrows: false,
        dots: true,
        infinite: false,
        speed: 300,
        slidesToShow: 1,
    });


});

$(window).on('scroll', function () {
    var scrollPos = $(window).scrollTop();
    var windowHeight = $(window).height();

    $('.about_nav a').each(function () {

        var linkEl = $(this);
        var targetId = linkEl.attr('href');
        var targetEl = $(targetId);

        if (targetEl.length) {
            var sectionTop    = targetEl.offset().top;
            var sectionHeight = targetEl.outerHeight();

            // 50% of the section height
            var halfwayPoint = sectionTop + (sectionHeight / 2);

            // If halfway point enters viewport, mark active
            if (scrollPos + windowHeight / 2 >= halfwayPoint &&
                scrollPos < sectionTop + sectionHeight) {

                $('.about_nav a').removeClass('active');
                linkEl.addClass('active');
            }
        }
    });
});
