/**
 * Employee Management System - front-end behaviour.
 * Created this file only to improve a little bit of user experience.
 */
(function () {
    'use strict';

    // 1. Below is used for the Mobile menu: show or hide the navigation links on small screens
    var navToggle = document.querySelector('.nav-toggle');
    var mainNav = document.getElementById('main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // 2. Below code Ask for confirmation before risky actions (delete and logout).
    //    The question is read from the form's data-confirm attribute.
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    // 3. Below Code is for Mobile number field: keep only digits and stop at 10 characters
    document.querySelectorAll('input[name="mobile"]').forEach(function (input) {
        input.addEventListener('input', function () {
            input.value = input.value.replace(/\D/g, '').slice(0, 10);
        });
    });

    // 4. Below Code is for Success messages: fade away after a few seconds; error messages stay visible
    document.querySelectorAll('.alert-success').forEach(function (box) {
        setTimeout(function () {
            box.classList.add('is-hidden');
        }, 4000);
    });
})();
