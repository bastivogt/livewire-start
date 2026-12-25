<?php

use Livewire\Component;

new class extends Component
{
};
?>

<label
    class="swap swap-rotate btn btn-ghost btn-square focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-base-content"
    title="Toggle dark mode"
    x-data="{
        darkMode: window.appTheme === 'dark',
        init() {
            document.documentElement.dataset.theme = window.appTheme;
        },
        updateTheme(isDark) {
            this.darkMode = isDark;
            const theme = isDark ? 'dark' : 'light';
            window.appTheme = theme;
            document.documentElement.dataset.theme = theme;
            try {
                localStorage.setItem('theme', theme);
            } catch {}
        }
    }"
>
    <input
        type="checkbox"
        class="theme-controller"
        value="dark"
        aria-label="Toggle dark mode"
        x-bind:checked="darkMode"
        x-on:change="updateTheme($event.target.checked)"
    >
    <svg class="swap-off h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
    </svg>
    <svg class="swap-on h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z" />
    </svg>
</label>