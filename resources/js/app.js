import Alpine from 'alpinejs';
import { initScrollCraft } from './scrollcraft';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initScrollCraft();
});
