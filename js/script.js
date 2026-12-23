$(function () {
    'use strict';

    const $form = $('#registration-form');
    if (!$form.length) {
        return;
    }

    const $progressFill = $('#progress-fill');
    const $progressPercent = $('#progress-percent');
    const $progressTrack = $('#progress-bar-track');
    const $remarks = $('#remarks');
    const $remarksCounter = $('#remarks-counter');

    const currentYear = new Date().getFullYear();
    const maxPassingYear = currentYear + 1;

    /**
     * Field-level validation rules returning an error message string, or '' if valid.
     */
    const validators = {
        full_name: function (val) {
            if (!val) return 'Full name is required.';
            if (val.length < 2 || val.length > 100) {
                return 'Full name must be between 2 and 100 characters.';
            }
            if (!/^[\p{L}\s.'-]+$/u.test(val)) {
                return 'Full name may only contain letters, spaces, periods, hyphens, and apostrophes.';
            }
            return '';
        },
        dob: function (val) {
            if (!val) return 'Date of birth is required.';
            const parsed = new Date(val + 'T00:00:00');
            if (Number.isNaN(parsed.getTime())) {
                return 'Please enter a valid date of birth.';
            }
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (parsed >= today) {
                return 'Date of birth must be in the past.';
            }
            let age = today.getFullYear() - parsed.getFullYear();
            const monthDiff = today.getMonth() - parsed.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < parsed.getDate())) {
                age--;
            }
            if (age < 15 || age > 100) {
                return 'Applicant age must be between 15 and 100 years.';
            }
            return '';
        },
        gender: function (val) {
            return val ? '' : 'Please select a gender option.';
        },
        email: function (val) {
            if (!val) return 'Email address is required.';
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            return emailRegex.test(val) ? '' : 'Please enter a valid email address.';
        },
        phone: function (val) {
            if (!val) return 'Phone number is required.';
            const digits = val.replace(/[\s\-()+]/g, '');
            return /^\d{10,15}$/.test(digits)
                ? ''
                : 'Please enter a valid phone number (10 to 15 digits).';
        },
        address: function (val) {
            if (!val) return 'Street address is required.';
            if (val.length < 5 || val.length > 250) {
                return 'Address must be between 5 and 250 characters.';
            }
            return '';
        },
        city: function (val) {
            if (!val) return 'City is required.';
            if (val.length < 2 || val.length > 80) {
                return 'City must be between 2 and 80 characters.';
            }
            return '';
        },
        state: function (val) {
            if (!val) return 'State is required.';
            if (val.length < 2 || val.length > 80) {
                return 'State must be between 2 and 80 characters.';
            }
            return '';
        },
        pin_code: function (val) {
            if (!val) return 'PIN code is required.';
            return /^\d{6}$/.test(val) ? '' : 'PIN code must be exactly 6 digits.';
        },
        institution_name: function (val) {
            if (!val) return 'Institution name is required.';
            if (val.length < 2 || val.length > 150) {
                return 'Institution name must be between 2 and 150 characters.';
            }
            return '';
        },
        qualification: function (val) {
            return val ? '' : 'Please select your previous qualification.';
        },
        passing_year: function (val) {
            if (!val) return 'Year of passing is required.';
            if (!/^\d{4}$/.test(val)) {
                return 'Year of passing must be a 4-digit year.';
            }
            const yearNum = Number(val);
            if (yearNum < 1970 || yearNum > maxPassingYear) {
                return 'Year of passing must be between 1970 and ' + maxPassingYear + '.';
            }
            return '';
        },
        score: function (val) {
            if (!val) return 'Percentage or CGPA is required.';
            const cleaned = val.replace(/%/g, '').trim();
            if (!/^\d+(\.\d{1,2})?$/.test(cleaned)) {
                return 'Enter a valid numeric percentage (0–100) or CGPA (0–10).';
            }
            const num = Number(cleaned);
            if (num <= 0 || num > 100) {
                return 'Score must be greater than 0 and at most 100.';
            }
            return '';
        },
        course: function (val) {
            return val ? '' : 'Please select a course to apply for.';
        },
        category: function (val) {
            return val ? '' : 'Please select an application category.';
        },
        remarks: function (val) {
            return val.length > 500 ? 'Additional remarks must not exceed 500 characters.' : '';
        }
    };

    const requiredFields = Object.keys(validators).filter(function (k) {
        return k !== 'remarks';
    });

    /**
     * Validates a single field element and updates its inline error UI.
     */
    function validateField($field) {
        const name = $field.attr('name');
        const validator = validators[name];
        if (!validator) return true;

        const value = String($field.val() || '').trim();
        const errorMsg = validator(value);
        const $group = $field.closest('.form-group');
        const $errorEl = $('#error-' + name);

        if (errorMsg) {
            $group.addClass('has-error');
            $field.attr('aria-invalid', 'true');
            $errorEl.text(errorMsg).removeClass('is-empty');
            return false;
        }

        $group.removeClass('has-error');
        $field.removeAttr('aria-invalid');
        $errorEl.text('').addClass('is-empty');
        return true;
    }

    /**
     * Updates the overall progress bar and per-section step indicators.
     */
    function updateProgress() {
        let filledCount = 0;

        requiredFields.forEach(function (name) {
            const val = String($('[name="' + name + '"]').val() || '').trim();
            if (val !== '') {
                filledCount++;
            }
        });

        const percent = Math.round((filledCount / requiredFields.length) * 100);
        $progressFill.css('width', percent + '%');
        $progressPercent.text(percent + '% Complete');
        $progressTrack.attr('aria-valuenow', percent);

        $('.form-section').each(function () {
            const $sec = $(this);
            const stepNum = $sec.data('section');
            const $stepEl = $('.progress-step[data-step="' + stepNum + '"]');
            const $reqInputs = $sec.find('[required]');

            let sectionComplete = true;
            $reqInputs.each(function () {
                if (String($(this).val() || '').trim() === '') {
                    sectionComplete = false;
                    return false;
                }
            });

            $stepEl.toggleClass('is-complete', sectionComplete);
        });
    }

    /**
     * Updates the remarks character counter.
     */
    function updateRemarksCounter() {
        const len = String($remarks.val() || '').length;
        $remarksCounter.text(len + ' / 500');
    }

    // Highlight active step when user focuses inside a section
    $form.on('focusin', 'input, select, textarea', function () {
        const stepNum = $(this).closest('.form-section').data('section');
        $('.progress-step').removeClass('is-active');
        $('.progress-step[data-step="' + stepNum + '"]').addClass('is-active');
    });

    // Live validation on blur & input/change
    $form.on('blur', 'input, select, textarea', function () {
        validateField($(this));
        updateProgress();
    });

    $form.on('input change', 'input, select, textarea', function () {
        const $field = $(this);
        if ($field.closest('.form-group').hasClass('has-error')) {
            validateField($field);
        }
        updateProgress();
    });

    // Restrict PIN code input to digits only
    $('#pin_code').on('input', function () {
        const digitsOnly = this.value.replace(/\D/g, '').slice(0, 6);
        if (this.value !== digitsOnly) {
            this.value = digitsOnly;
        }
    });

    $remarks.on('input', updateRemarksCounter);

    // Handle form reset cleanly
    $form.on('reset', function () {
        setTimeout(function () {
            $form.find('.form-group').removeClass('has-error');
            $form.find('[aria-invalid]').removeAttr('aria-invalid');
            $form.find('.field-error').text('').addClass('is-empty');
            $('.progress-step').removeClass('is-complete is-active');
            $('.progress-step[data-step="1"]').addClass('is-active');
            updateRemarksCounter();
            updateProgress();
        }, 0);
    });

    // Full validation on submit
    $form.on('submit', function (event) {
        let firstInvalid = null;

        Object.keys(validators).forEach(function (name) {
            const $field = $('[name="' + name + '"]');
            if ($field.length && !validateField($field) && !firstInvalid) {
                firstInvalid = $field;
            }
        });

        updateProgress();

        if (firstInvalid) {
            event.preventDefault();
            $('html, body').animate(
                {
                    scrollTop: firstInvalid.offset().top - 110
                },
                260,
                function () {
                    firstInvalid.trigger('focus');
                }
            );
        }
    });

    // Initialize state on load (e.g., when server returns preserved values)
    updateRemarksCounter();
    updateProgress();
});
