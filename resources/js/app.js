/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'jquery-ui/ui/widgets/datepicker.js';

// Keep this key aligned with the early layout script to apply saved theme before first paint.
const themeStorageKey = 'school-management-theme';
const themeToggleButtons = document.querySelectorAll('[data-theme-toggle]');

function updateThemeToggle(button) {
    const darkModeEnabled = document.documentElement.classList.contains('theme-dark');
    const moonIcon = button.querySelector('[data-theme-icon="moon"]');
    const sunIcon = button.querySelector('[data-theme-icon="sun"]');
    const themeLabel = button.querySelector('[data-theme-label]');
    const accessibleLabel = darkModeEnabled ? 'Switch to light mode' : 'Switch to dark mode';

    if (moonIcon && sunIcon) {
        moonIcon.classList.toggle('hidden', darkModeEnabled);
        sunIcon.classList.toggle('hidden', !darkModeEnabled);
    }

    button.setAttribute('aria-label', accessibleLabel);
    button.setAttribute('title', accessibleLabel);
    button.setAttribute('aria-pressed', darkModeEnabled ? 'true' : 'false');

    if (themeLabel) {
        themeLabel.textContent = accessibleLabel;
    }
}

function initializeThemeToggle() {
    themeToggleButtons.forEach(function (button) {
        updateThemeToggle(button);

        button.addEventListener('click', function () {
            const darkModeEnabled = document.documentElement.classList.toggle('theme-dark');
            localStorage.setItem(themeStorageKey, darkModeEnabled ? 'dark' : 'light');

            themeToggleButtons.forEach(updateThemeToggle);
        });
    });
}

initializeThemeToggle();

// window.Vue = require('vue');

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i);
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default));

// Vue.component('example-component', require('./components/ExampleComponent.vue').default);

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

// const app = new Vue({
//     el: '#app',
// });