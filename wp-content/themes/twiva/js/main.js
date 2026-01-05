$(document).ready(function () {
    $(".menu_toggle").click(function () {
        $("body").toggleClass("nav_open")
    }); $(".menu_overlay, .close_menu_btn").click(function () {
        $("body").removeClass("nav_open")
    });
    // Mobile menu toggle

    $('.accordion_toggle').on('click', function () {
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

    $('.about_nav a, .segments_nav a').on('click', function (e) {
        e.preventDefault();
        var linkEl = $(this);
        var targetId = linkEl.attr('href');
        var targetEl = $(targetId);
        $('.about_nav a, .segments_nav a').removeClass('active');
        linkEl.addClass('active');
        if (targetEl.length) {
            $('html, body').animate({
                scrollTop: targetEl.offset().top
            }, 700);
        }
        history.replaceState(null, null, ' ');
    });
    // About scroll to effect


    $(".values_slider").slick({
        arrows: true,
        dots: true,
        speed: 300,
        slidesToShow: 1,
        infinite:false,
        adaptiveHeight: true,
        responsive: [
            {
                breakpoint: 768,
                settings: {
                    arrows: false,
                }
            },
        ]
    });

    $(".testimonial_slider").slick({
        slidesToShow: 6,
        slidesToScroll: 2,
        dots: false,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
                breakpoint: 1600,
                settings: {
                    slidesToShow: 4,
                }
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 3,
                }
            },
            {
                breakpoint: 960,
                settings: {
                    slidesToShow: 3,
                    dots: true,
                    arrows: false,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    dots: true,
                    arrows: false,
                }
            },
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots: true,
                    arrows: false,
                }
            },
        ]
    });

    // Contact Form Validation
    $.validator.addMethod("phoneUS", function(phone_number, element) {
        phone_number = phone_number.replace(/\s+/g, "");
        return this.optional(element) || phone_number.length > 9 &&
            phone_number.match(/^[\d\+\-\(\)\s]+$/);
    }, "Please enter a valid phone number");

    $("#contactForm").validate({
        rules: {
            name: { required: true, minlength: 2 },
            email: { required: true, email: true },
            phone_number: { required: true, phoneUS: true },
            message: { required: true, minlength: 10 }
        },
        messages: {
            name: { required: "Please enter your name", minlength: "Name must be at least 2 characters" },
            email: { required: "Please enter your email", email: "Please enter a valid email" },
            phone_number: { required: "Please enter your phone number" },
            message: { required: "Please enter your message", minlength: "Message must be at least 10 characters" }
        },
        errorElement: "span",
        errorClass: "error_message",
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        },
        highlight: function(element) {
            $(element).addClass("error_field");
        },
        unhighlight: function(element) {
            $(element).removeClass("error_field");
        }
    });


    $("#bookDemoForm").validate({
        rules: {
            first_name: {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            last_name: {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            email: {
                required: true,
                email: true,
                maxlength: 100
            },
            phone_number: {
                required: true,
                phoneUS: true
            }
        },
        messages: {
            first_name: {
                required: "Please enter your first name",
                minlength: "First name must be at least 2 characters",
                maxlength: "First name cannot exceed 50 characters"
            },
            last_name: {
                required: "Please enter your last name",
                minlength: "Last name must be at least 2 characters",
                maxlength: "Last name cannot exceed 50 characters"
            },
            email: {
                required: "Please enter your email address",
                email: "Please enter a valid email address",
                maxlength: "Email cannot exceed 100 characters"
            },
            phone_number: {
                required: "Please enter your phone number",
                phoneUS: "Please enter a valid phone number"
            }
        },
        errorElement: "span",
        errorClass: "error_message",
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        },
        highlight: function(element) {
            $(element).addClass("error_field");
        },
        unhighlight: function(element) {
            $(element).removeClass("error_field");
        },
        submitHandler: function(form) {
            // If using reCAPTCHA, trigger it
            if (typeof grecaptcha !== 'undefined') {
                grecaptcha.execute();
            } else {
                form.submit();
            }
        }
    });

    var urlParams = new URLSearchParams(window.location.search);

    if (urlParams.has('book-success') || urlParams.has('error')) {
        // Open the modal
        $('#bookDemoModal').modal('show');

        // Remove the parameter from URL without reloading (optional, keeps URL clean)
        if (window.history.replaceState) {
            var cleanUrl = window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        }
    }

    // Reset form when modal is closed
    $('#bookDemoModal').on('hidden.bs.modal', function () {
        $('#bookDemoForm')[0].reset();
        $('#demoSuccessMessage').hide();
        $('#demoErrorMessage').hide();
    });

});

$(window).on('scroll', function () {
    var scrollPos = $(window).scrollTop();
    var windowHeight = $(window).height();
    var headerOffset = 80;

    $('.about_nav a, .segments_nav a').each(function () {
        var linkEl = $(this);
        var targetId = linkEl.attr('href');
        var targetEl = $(targetId);

        if (targetEl.length) {
            var sectionTop = targetEl.offset().top - headerOffset;
            var sectionHeight = targetEl.outerHeight();
            var halfwayPoint = sectionTop + (sectionHeight / 2);

            if (scrollPos + windowHeight / 2 >= halfwayPoint &&
                scrollPos < sectionTop + sectionHeight) {
                $('.about_nav a, .segments_nav a').removeClass('active');
                linkEl.addClass('active');
            }
        }
    });

    var $nav = $(".about_nav, .segments_nav");
    var $parent = $(".about_sections, .home_page_segments");

    // Check if both nav and parent exist before proceeding
    if ($nav.length && $parent.length) {
        var navHeight = $nav.outerHeight();
        var parentTop = $parent.offset().top;
        var parentHeight = $parent.outerHeight();
        var scrollTop = $(window).scrollTop();

        var stopPoint = parentTop + parentHeight - navHeight - 130;

        if (scrollTop > parentTop - 80 && scrollTop < stopPoint) {
            $nav.css({
                position: "fixed",
                top: "130px",
            });
        }
        else if (scrollTop >= stopPoint) {
            $nav.css({
                position: "absolute",
            });
        }
        else {
            $nav.css({
                position: "absolute",
            });
        }
    }

});

