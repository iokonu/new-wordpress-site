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

});

