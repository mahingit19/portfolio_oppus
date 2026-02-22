/**
 * Portfolio Frontend JavaScript
 * Handles animations, scroll effects, contact form, and UI interactions
 */

$(document).ready(function () {

    // ========== Navbar Scroll Effect ==========
    $(window).on('scroll', function () {
        if ($(this).scrollTop() > 50) {
            $('#mainNav').addClass('scrolled');
        } else {
            $('#mainNav').removeClass('scrolled');
        }

        // Active nav link based on scroll position
        var scrollPos = $(this).scrollTop() + 100;
        $('section[id]').each(function () {
            var top = $(this).offset().top - 100;
            var bottom = top + $(this).outerHeight();
            var id = $(this).attr('id');
            if (scrollPos >= top && scrollPos <= bottom) {
                $('.nav-link').removeClass('active');
                $('.nav-link[href="#' + id + '"]').addClass('active');
            }
        });

        // Back to Top button
        if ($(this).scrollTop() > 400) {
            $('#backToTop').addClass('visible');
        } else {
            $('#backToTop').removeClass('visible');
        }
    });

    // ========== Back to Top ==========
    $('#backToTop').on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, 600);
    });

    // ========== Smooth Scroll ==========
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        var target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({ scrollTop: target.offset().top - 80 }, 600);
            // Close mobile menu
            $('.navbar-collapse').collapse('hide');
        }
    });

    // ========== Scroll Animations ==========
    function animateOnScroll() {
        $('.animate-on-scroll').each(function () {
            var elementTop = $(this).offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height() - 80;
            if (elementTop < windowBottom) {
                $(this).addClass('animated');
            }
        });
    }

    $(window).on('scroll', animateOnScroll);
    animateOnScroll(); // Run on load

    // ========== Skill Bars Animation ==========
    function animateSkillBars() {
        $('.skill-bar-fill').each(function () {
            var elementTop = $(this).offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height() - 50;
            if (elementTop < windowBottom && $(this).width() === 0) {
                var width = $(this).data('width');
                $(this).css('width', width + '%');
            }
        });
    }

    $(window).on('scroll', animateSkillBars);
    animateSkillBars(); // Run on load

    // ========== Contact Form (AJAX) ==========
    $('#contactForm').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#contactBtn');
        var originalHtml = $btn.html();

        $btn.html('<span class="loading-spinner"></span> Sending...').prop('disabled', true);

        $.ajax({
            url: $form.attr('action') || window.location.origin + '/portfolio/contact',
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    $form[0].reset();
                } else {
                    showToast(response.errors ? response.errors.join(' ') : 'Something went wrong.', 'error');
                }
            },
            error: function (xhr) {
                var msg = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    msg = xhr.responseJSON.errors.join(' ');
                }
                showToast(msg, 'error');
            },
            complete: function () {
                $btn.html(originalHtml).prop('disabled', false);
            }
        });
    });

    // ========== Typing Effect (Optional) ==========
    var typed = document.querySelector('.hero-badge');
    if (typed) {
        typed.style.opacity = '1';
    }

});

// ========== Toast Notification ==========
function showToast(message, type) {
    type = type || 'success';
    var icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
    var toast = $('<div class="toast-notification ' + type + '">' +
        '<i class="' + icon + '"></i>' +
        '<span>' + message + '</span>' +
        '</div>');

    $('#toastContainer').append(toast);

    setTimeout(function () {
        toast.css({ opacity: 0, transform: 'translateX(100px)', transition: '0.5s ease' });
        setTimeout(function () { toast.remove(); }, 500);
    }, 4000);
}
