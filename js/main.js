(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });
    
    // Dropdown on mouse hover
    const $dropdown = $(".dropdown");
    const $dropdownToggle = $(".dropdown-toggle");
    const $dropdownMenu = $(".dropdown-menu");
    const showClass = "show";
    
    $(window).on("load resize", function() {
        if (this.matchMedia("(min-width: 992px)").matches) {
            $dropdown.hover(
            function() {
                const $this = $(this);
                $this.addClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "true");
                $this.find($dropdownMenu).addClass(showClass);
            },
            function() {
                const $this = $(this);
                $this.removeClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "false");
                $this.find($dropdownMenu).removeClass(showClass);
            }
            );
        } else {
            $dropdown.off("mouseenter mouseleave");
        }
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        dots: true,
        loop: true,
        center: true,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });


    // Vendor carousel
    $('.vendor-carousel').owlCarousel({
        loop: true,
        margin: 45,
        dots: false,
        loop: true,
        autoplay: true,
        smartSpeed: 1000,
        responsive: {
            0:{
                items:2
            },
            576:{
                items:4
            },
            768:{
                items:6
            },
            992:{
                items:8
            }
        }
    });

    // Dynamic Sidebar Toggle & Layout
    $(document).ready(function() {
        var $sidebar = $('.col-lg-4:has(> .mb-5 > .section-title)');
        var $content = $sidebar.prev('.col-lg-8');

        if($sidebar.length > 0 && $content.length > 0) {
            // Create Toggle Button attached to the edge of the content
            var $toggleBtn = $('<button id="floatingSidebarBtn" class="btn btn-primary shadow-sm" style="margin-bottom: 20px; z-index: 1050; border-radius: 10px; width: 100%; padding: 10px; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="bi bi-list text-white fs-5"></i> <span>Sembunyikan Sidebar</span></button>');
            
            // Insert it before the sidebar
            $sidebar.prepend($toggleBtn);

            $toggleBtn.on('click', function() {
                var $widgets = $sidebar.find('.mb-5');
                if ($widgets.is(':visible')) {
                    $widgets.slideUp();
                    $content.removeClass('col-lg-8').addClass('col-lg-12');
                    $(this).find('i').removeClass('bi-list').addClass('bi-layout-sidebar-inset-reverse');
                    $(this).find('span').text('Tampilkan Sidebar');
                } else {
                    $widgets.slideDown();
                    $content.removeClass('col-lg-12').addClass('col-lg-8');
                    $(this).find('i').removeClass('bi-layout-sidebar-inset-reverse').addClass('bi-list');
                    $(this).find('span').text('Sembunyikan Sidebar');
                }
            });
            
            // Keep widgets collapsible
            $sidebar.find('.mb-5 > .section-title').each(function(index) {
                var $title = $(this);
                var $titleContent = $title.nextAll();
                $title.css('cursor', 'pointer');
                $title.attr({
                    'data-bs-toggle': 'collapse',
                    'data-bs-target': '#sidebarCollapse' + index,
                    'aria-expanded': 'true'
                });
                var $h4 = $title.find('h4');
                $h4.addClass('d-flex justify-content-between align-items-center');
                $h4.append('<i class="bi bi-chevron-down fs-6 transition-all"></i>');
                var $wrapper = $('<div class="collapse show" id="sidebarCollapse' + index + '"></div>');
                $titleContent.wrapAll($wrapper);
                $('#sidebarCollapse' + index).on('show.bs.collapse', function () {
                    $h4.find('i').css('transform', 'rotate(0deg)');
                }).on('hide.bs.collapse', function () {
                    $h4.find('i').css('transform', 'rotate(-90deg)');
                });
            });
        }
    });
    
})(jQuery);

