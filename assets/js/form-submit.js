/**
 * Submit forms via PHPMailer backend (replaces third-party CRM API).
 */
function tvsSiteBase() {
    if (window.TVS_SITE_BASE) {
        return window.location.origin + window.TVS_SITE_BASE;
    }
    var path = window.location.pathname;
    if (!path.endsWith('/')) {
        path = path.substring(0, path.lastIndexOf('/') + 1);
    }
    return window.location.origin + path;
}

function tvsFormUrl() {
    if (window.TVS_FORM_URL) {
        var url = window.TVS_FORM_URL;
        if (url.indexOf('http') === 0) {
            return url;
        }
        if (url.charAt(0) === '/') {
            return window.location.origin + url;
        }
        return tvsSiteBase() + url;
    }
    return tvsSiteBase() + 'form/contact-submit.php';
}

function tvsSubmitForm(formType, data, options) {
    options = options || {};
    var payload = Object.assign({}, data, {
        form_type: formType,
        url: window.location.href,
        domain: window.location.hostname
    });

    var $btn = options.submitButton ? $(options.submitButton) : null;
    var originalHtml = $btn ? $btn.html() : '';

    if ($btn) {
        $btn.prop('disabled', true).html('Submitting... <i class="fa fa-spinner fa-spin"></i>');
    }

    return $.ajax({
        url: tvsFormUrl(),
        type: 'POST',
        data: payload,
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).done(function (response) {
        if (response && response.success) {
            var redirect = response.redirect || 'thankyou-stepper';
            if (redirect.indexOf('http') === 0) {
                window.location.href = redirect;
            } else if (redirect.charAt(0) === '/') {
                window.location.href = window.location.origin + redirect;
            } else {
                window.location.href = tvsSiteBase() + redirect.replace(/^\//, '');
            }
            return;
        }
        alert((response && response.message) || 'Something went wrong. Please try again.');
    }).fail(function (xhr) {
        console.error('Form submit failed', xhr.status, xhr.responseText, 'URL:', tvsFormUrl());
        alert('Unable to submit the form. Please call us at (571) 279-0767.');
    }).always(function () {
        if ($btn) {
            $btn.prop('disabled', false).html(originalHtml);
        }
    });
}

function tvsSubmitJson(formType, data, callback) {
    var payload = Object.assign({}, data, {
        form_type: formType,
        url: window.location.href,
        domain: window.location.hostname
    });

    return fetch(tvsFormUrl(), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            return response.json();
        })
        .then(function (result) {
            if (result && result.success && typeof callback === 'function') {
                callback(result);
            }
            return result;
        });
}
