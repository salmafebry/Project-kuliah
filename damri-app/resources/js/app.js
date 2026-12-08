import './bootstrap';
import { createApp } from 'vue';
import '../css/app.css';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
document.getElementById('toggleSidebar').addEventListener('click', () => {
    const sidebar = document.querySelector('aside');
    sidebar.classList.toggle('-translate-x-full');
});