/**
 * InternPulse - jQuery 3.7.1 Form Interactions & Client Validation
 */
$(function () {
    'use strict';

    $('#ipBurger').on('click', function () {
        var $nav = $('#ipNav');
        var isOpen = $nav.toggleClass('is-open').hasClass('is-open');
        $(this).attr('aria-expanded', isOpen ? 'true' : 'false');
    });

    $('.ip-alert-close').on('click', function () {
        $(this).closest('.ip-alert').fadeOut(180);
    });

    function setError($el, msg) {
        var $field = $el.closest('.ip-field');
        $field.toggleClass('has-error', Boolean(msg));
        $field.find('.ip-err').text(msg || '');
    }

    $('#personalForm, #academicForm').on('input change', 'input, select, textarea', function () {
        setError($(this), '');
    });

    $('#mobile').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    $('#personalForm').on('submit', function (e) {
        var valid = true;

        var $name = $('#full_name');
        if ($.trim($name.val()).length < 2) {
            setError($name, 'Please enter your full name (min 2 characters).');
            valid = false;
        }

        var $dob = $('#dob');
        if (!$dob.val()) {
            setError($dob, 'Please enter your date of birth.');
            valid = false;
        }

        var $nat = $('#nationality');
        if ($.trim($nat.val()).length < 2) {
            setError($nat, 'Please enter your nationality.');
            valid = false;
        }

        var $email = $('#email');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($email.val()))) {
            setError($email, 'Please enter a valid email address.');
            valid = false;
        }

        var $mobile = $('#mobile');
        if (!/^\d{10}$/.test($.trim($mobile.val()))) {
            setError($mobile, 'Enter a valid 10-digit Indian mobile number.');
            valid = false;
        }

        var $gender = $('input[name="gender"]');
        if ($gender.filter(':checked').length === 0) {
            setError($gender.first(), 'Please select a gender option.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            var $first = $('.has-error').first();
            if ($first.length) {
                $('html, body').animate({ scrollTop: $first.offset().top - 95 }, 240);
            }
        }
    });

    $('#supporting_doc').on('change', function () {
        var input = this;
        var $box = $('#uploadBox');
        var $txt = $('#selectedFileText');
        setError($(this), '');

        if (input.files && input.files.length > 0) {
            var file = input.files[0];
            var ext = file.name.split('.').pop().toLowerCase();
            var allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            var kb = (file.size / 1024).toFixed(1);

            if ($.inArray(ext, allowed) === -1) {
                setError($(this), 'Only PDF, JPG, JPEG, and PNG files are allowed.');
                $txt.text('Invalid format selected');
                $box.removeClass('has-file');
                return;
            }
            if (file.size > 2097152) {
                setError($(this), 'File size must not exceed 2 MB.');
                $txt.text(file.name + ' (too large)');
                $box.removeClass('has-file');
                return;
            }
            $txt.text('Selected: ' + file.name + ' (' + kb + ' KB)');
            $box.addClass('has-file');
        }
    });

    $('#academicForm').on('submit', function (e) {
        var valid = true;

        var $course = $('#course');
        if (!$course.val()) {
            setError($course, 'Please choose an internship track.');
            valid = false;
        }

        var $qual = $('#qualification');
        if (!$qual.val()) {
            setError($qual, 'Please select your qualification.');
            valid = false;
        }

        var $yr = $('#passing_year');
        var yrNum = parseInt($yr.val(), 10);
        var maxYr = new Date().getFullYear() + 5;
        if (!/^\d{4}$/.test($.trim($yr.val())) || yrNum < 2000 || yrNum > maxYr) {
            setError($yr, 'Enter a valid year between 2000 and ' + maxYr + '.');
            valid = false;
        }

        var $inst = $('#institution');
        if ($.trim($inst.val()).length < 3) {
            setError($inst, 'Please enter your college or institution name.');
            valid = false;
        }

        var $addr = $('#address');
        if ($.trim($addr.val()).length < 10) {
            setError($addr, 'Please provide a complete residential address (min 10 characters).');
            valid = false;
        }

        var $decl = $('#declaration');
        if (!$decl.is(':checked')) {
            setError($decl, 'Please check the declaration box to submit.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            var $first = $('.has-error').first();
            if ($first.length) {
                $('html, body').animate({ scrollTop: $first.offset().top - 95 }, 240);
            }
        }
    });

    $('#printApplicationBtn').on('click', function () {
        window.print();
    });
});
