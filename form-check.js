$(document).ready(function () {
    const $form = $('#registrationForm');
    if (!$form.length) {
        return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const mobileRegex = /^\d{10}$/;

    function showError($group, message) {
        $group.addClass('has-error');
        const $msg = $group.find('.error-msg');
        $msg.text(message).stop(true, true).slideDown(180);
    }

    function clearError($group) {
        $group.removeClass('has-error');
        $group.find('.error-msg').stop(true, true).slideUp(150, function () {
            $(this).text('');
        });
    }

    function validateForm() {
        let isValid = true;
        let $firstErrorGroup = null;

        const checkField = ($group, condition, message) => {
            if (!condition) {
                showError($group, message);
                if (!$firstErrorGroup) {
                    $firstErrorGroup = $group;
                }
                isValid = false;
            } else {
                clearError($group);
            }
        };

        // 1. Full Name
        const $fullNameGroup = $('[data-field="full_name"]');
        const fullNameVal = $.trim($('#full_name').val());
        checkField($fullNameGroup, fullNameVal.length > 0, 'Please enter your full name.');

        // 2. Student USN
        const $usnGroup = $('[data-field="usn"]');
        const usnVal = $.trim($('#usn').val());
        checkField($usnGroup, usnVal.length > 0, 'Please enter your Student USN.');

        // 3. Email Address
        const $emailGroup = $('[data-field="email"]');
        const emailVal = $.trim($('#email').val());
        checkField(
            $emailGroup,
            emailVal.length > 0 && emailRegex.test(emailVal),
            'Please enter a valid email address.'
        );

        // 4. Mobile Number (exact 10 digits)
        const $mobileGroup = $('[data-field="mobile"]');
        const mobileVal = $.trim($('#mobile').val());
        checkField(
            $mobileGroup,
            mobileRegex.test(mobileVal),
            'Please enter an exact 10-digit numeric mobile number.'
        );

        // 5. Branch & Semester
        const $branchGroup = $('[data-field="branch_sem"]');
        const branchVal = $('#branch_sem').val();
        checkField($branchGroup, branchVal !== '', 'Please select your Branch & Semester.');

        // 6. Preferred Date
        const $dateGroup = $('[data-field="preferred_date"]');
        const dateVal = $('#preferred_date').val();
        checkField($dateGroup, dateVal !== '', 'Please select a preferred date.');

        // 7. Program Track (radio)
        const $trackGroup = $('[data-field="program_track"]');
        const trackChecked = $('input[name="program_track"]:checked').length > 0;
        checkField($trackGroup, trackChecked, 'Please select a Program Track.');

        // 8. Add-ons (at least one checkbox)
        const $addonsGroup = $('[data-field="addons"]');
        const addonsChecked = $('input[name="addons[]"]:checked').length > 0;
        checkField($addonsGroup, addonsChecked, 'Please select at least one add-on.');

        // 9. Remarks / Notes
        const $remarksGroup = $('[data-field="remarks"]');
        const remarksVal = $.trim($('#remarks').val());
        checkField($remarksGroup, remarksVal.length > 0, 'Please enter your remarks or notes.');

        // 10. Declaration checkbox
        const $declarationGroup = $('[data-field="declaration"]');
        const declarationChecked = $('#declaration').is(':checked');
        checkField(
            $declarationGroup,
            declarationChecked,
            'You must accept the declaration before submitting.'
        );

        if (!isValid && $firstErrorGroup) {
            $('html, body').animate(
                { scrollTop: $firstErrorGroup.offset().top - 24 },
                250
            );
        }

        return isValid;
    }

    $form.on('submit', function (e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });

    // Clear individual field errors as the user interacts
    $form.on('input change', 'input, select, textarea', function () {
        const $group = $(this).closest('.form-group');
        if ($group.hasClass('has-error')) {
            clearError($group);
        }
    });

    // Clear all errors on form reset
    $form.on('reset', function () {
        $form.find('.form-group').each(function () {
            clearError($(this));
        });
    });
});
