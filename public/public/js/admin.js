/**
 * Admin Panel JavaScript
 */

$(document).ready(function () {

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function () {
        $('.alert-admin').fadeOut(500, function () { $(this).remove(); });
    }, 5000);

    // Toggle "is_current" checkbox - disable end date
    $('#isCurrent').on('change', function () {
        if ($(this).is(':checked')) {
            $('#endDate').val('').prop('disabled', true);
        } else {
            $('#endDate').prop('disabled', false);
        }
    });

    // Initialize on load
    if ($('#isCurrent').is(':checked')) {
        $('#endDate').prop('disabled', true);
    }

    // Confirm before delete
    $('a[href*="delete"]').on('click', function (e) {
        if (!$(this).data('confirmed')) {
            // The confirmation is handled by onclick="return confirm()"
        }
    });

    // Mobile sidebar toggle
    $(document).on('click', function (e) {
        if ($(window).width() < 992) {
            if (!$(e.target).closest('.admin-sidebar, .btn-action').length) {
                $('#adminSidebar').removeClass('show');
            }
        }
    });

    // File input preview
    $('input[type="file"]').on('change', function () {
        var fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).next('.form-text').remove();
            $(this).after('<small class="form-text mt-1">Selected: ' + fileName + '</small>');
        }
    });

});
