import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// --- LÓGICA DEL PRELOADER DE TRANSICIÓN DE PÁGINA ---

document.addEventListener('DOMContentLoaded', () => {
    const preloader = document.getElementById('page-preloader');
    if (!preloader) return;

    // Función para crear una flor y añadirla al preloader
    const createFlower = () => {
        const flower = document.createElement('div');
        flower.classList.add('falling-flower');

        // 1. CAMBIO: Posición inicial aleatoria en todo el ancho (0% a 100%)
        const startX = Math.random() * 100;
        flower.style.left = `${startX}vw`; // Usamos 'vw' para que cubra todo el ancho

        // Retraso aleatorio para que no caigan todas a la vez
        const delay = Math.random() * 2; // Aumentamos el posible retraso
        flower.style.animationDelay = `${delay}s`;
        
        // 2. CAMBIO: Tamaño aleatorio más grande (entre 20px y 45px)
        const size = Math.random() * 25 + 20; 
        flower.style.width = `${size}px`;
        flower.style.height = `${size}px`;

        preloader.appendChild(flower);

        // Eliminar la flor del DOM después de que termine su animación
        setTimeout(() => {
            flower.remove();
        }, 3000); // Aumentamos el tiempo (2.5s de animación + 0.5s de margen)
    };

    // Función para activar la animación
    const showPreloader = () => {
        preloader.style.opacity = '1';
        preloader.style.pointerEvents = 'auto';

        // Generar un número de flores
        for (let i = 0; i < 60; i++) { 
            createFlower();
        }
    };

    // Interceptar clics en todos los enlaces de la página
    document.body.addEventListener('click', (e) => {
        const link = e.target.closest('a');

        if (link && link.href && !link.href.includes('#') && link.target !== '_blank' && link.hostname === window.location.hostname) {
            
            e.preventDefault();
            
            showPreloader();

            setTimeout(() => {
                window.location.href = link.href;
            }, 800);
        }
    });

    // Opcional: Ocultar el preloader si el usuario usa los botones de atrás/adelante del navegador
    window.addEventListener('pageshow', () => {
        preloader.style.opacity = '0';
        preloader.style.pointerEvents = 'none';
    });
});
