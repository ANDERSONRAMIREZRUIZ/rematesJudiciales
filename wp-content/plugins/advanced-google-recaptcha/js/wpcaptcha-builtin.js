/**
 * WP Captcha
 * Admin Functions
 * (c) WebFactory Ltd, 2022 - 2026, www.webfactoryltd.com
 */

(function () {
    'use strict';

    // The script may be included by multiple forms.
    if (window.wpcaptchaBuiltinInitialized) {
        return;
    }

    window.wpcaptchaBuiltinInitialized = true;

    var selector = '.wpcaptcha-builtin-wrapper';

    function refreshChallenge(wrapper) {
        if (wrapper.dataset.loading === '1') {
            return;
        }

        var image = wrapper.querySelector(
            '.wpcaptcha-captcha-img'
        );

        var answer = wrapper.querySelector(
            '.wpcaptcha-builtin-answer'
        );

        var token = wrapper.querySelector(
            '.wpcaptcha-builtin-token'
        );

        var button = wrapper.querySelector(
            '.wpcaptcha-builtin-refresh'
        );

        var status = wrapper.querySelector(
            '.wpcaptcha-builtin-status'
        );

        wrapper.dataset.loading = '1';

        token.value = '';
        answer.value = '';
        answer.readOnly = true;
        button.disabled = true;

        image.hidden = true;
        image.removeAttribute('src');

        status.textContent = status.dataset.loading;

        fetch(wrapper.dataset.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Content-Type':
                    'application/x-www-form-urlencoded'
            },
            body: 'action=wpcaptcha_builtin_challenge'
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('CAPTCHA request failed');
            }

            return response.json();
        })
        .then(function (response) {
            if (
                !response.success ||
                !response.data ||
                !response.data.img ||
                !response.data.token
            ) {
                throw new Error('Invalid CAPTCHA response');
            }

            image.src = response.data.img;
            image.hidden = false;

            token.value = response.data.token;

            answer.readOnly = false;
            status.textContent = '';
        })
        .catch(function () {
            token.value = '';
            status.textContent = status.dataset.error;
        })
        .then(function () {
            button.disabled = false;
            wrapper.dataset.loading = '0';
        });
    }

    function initializeChallenges() {
        document.querySelectorAll(selector).forEach(
            function (wrapper) {
                if (wrapper.dataset.initialized === '1') {
                    return;
                }

                wrapper.dataset.initialized = '1';

                wrapper.querySelector(
                    '.wpcaptcha-builtin-refresh'
                ).addEventListener('click', function () {
                    refreshChallenge(wrapper);
                });

                refreshChallenge(wrapper);
            }
        );
    }

    function initialize() {
        initializeChallenges();

        // Handle forms inserted dynamically.
        var observer = new MutationObserver(function () {
            initializeChallenges();
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

        // WooCommerce checkout is submitted via AJAX.
        if (window.jQuery) {
            window.jQuery(document.body).on(
                'checkout_error',
                function () {
                    document.querySelectorAll(
                        'form.checkout ' + selector
                    ).forEach(refreshChallenge);
                }
            );
        }

        // Refresh tokens restored from browser back/forward cache.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                document.querySelectorAll(selector)
                    .forEach(refreshChallenge);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize
        );
    } else {
        initialize();
    }

})();