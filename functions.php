<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* 1. CARGAR CSS DEL PADRE Y DEL HIJO EN ORDEN CORRECTO */
function trazzos_hijo_estilos() {
    // Primero: CSS del tema PADRE
    wp_enqueue_style(
        'trazzos-padre-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'trazzos-tema' )->get( 'Version' )
    );

    // Segundo: CSS del tema HIJO (depende del padre)
    wp_enqueue_style(
        'trazzos-hijo-style',
        get_stylesheet_uri(),
        array( 'trazzos-padre-style' ),
        wp_get_theme( 'trazzos-hijo' )->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'trazzos_hijo_estilos', 20 );

/* Permitir AVIF y servirlo con el MIME correcto */
function trazzos_hijo_avif_mime( $mimes ) {
    $mimes['avif'] = 'image/avif';
    return $mimes;
}
add_filter( 'upload_mimes', 'trazzos_hijo_avif_mime' );

/* 2. SCRIPT DEL HIJO (menú, chat AI, cookies, animaciones) */
function trazzos_hijo_scripts() {
    ?>
    <script>
    (function () {
        'use strict';
        document.addEventListener('DOMContentLoaded', function () {
            var menuNav    = document.getElementById('menu-principal');
            var ventanaBot = document.getElementById('tz-ai-window');

            /* A) TEXTOS DEL MENÚ */
            setTimeout(function () {
                if (!menuNav) return;
                menuNav.querySelectorAll('a').forEach(function (a) {
                    var txt = a.textContent.trim();
                    if (txt.includes('Nuestra Historia')) a.textContent = 'Historia';
                    if (txt.includes('Nuestra Identidad')) a.textContent = 'Identidad';
                    if (txt.includes('Nuestro Enfoque')) a.textContent = 'Enfoque';
                    if (txt.includes('Nuestras Habilidades')) a.textContent = 'Habilidades';
                    if (txt.includes('Paquetes y Precios')) a.textContent = 'Paquetes';
                });

                var faqs = menuNav.querySelectorAll('a[href*="#faq"]');
                if (faqs.length > 1) {
                    for (var i = 1; i < faqs.length; i++) { faqs[i].parentElement.remove(); }
                }

                menuNav.querySelectorAll('li').forEach(function (li) {
                    var link = li.querySelector(':scope > a');
                    if (link && link.textContent.trim() === 'Servicios') {
                        var submenu = li.querySelector('.sub-menu');
                        if (submenu && submenu.innerHTML.indexOf('#habilidades') === -1) {
                            var nuevoLi = document.createElement('li');
                            nuevoLi.innerHTML = '<a href="#habilidades">Habilidades</a>';
                            nuevoLi.querySelector('a').addEventListener('click', function () {
                                var boton = document.getElementById('menu-toggle');
                                if (boton && menuNav.classList.contains('abierto')) { boton.click(); }
                            });
                            submenu.appendChild(nuevoLi);
                        }
                    }
                });

                menuNav.querySelectorAll('li.menu-item-has-children').forEach(function (li) {
                    var a = li.querySelector(':scope > a');
                    if (a) {
                        a.querySelectorAll('.mi-mas').forEach(function (s) { s.remove(); });
                        var span = document.createElement('span');
                        span.className = 'mi-mas';
                        span.innerHTML = '+';
                        a.appendChild(span);
                    }
                });
            }, 200);

            /* B) ACCESIBILIDAD */
            document.querySelectorAll('.menu-item-has-children > a').forEach(function (a) {
                a.addEventListener('click', function () {
                    a.setAttribute('aria-expanded', a.parentElement.classList.contains('abierto') ? 'true' : 'false');
                });
            });

            /* C) CHAT AI */
            if (ventanaBot) {
                ventanaBot.classList.remove('active');
                document.addEventListener('click', function (e) {
                    if (e.target.closest('#tz-ai-close')) {
                        e.preventDefault();
                        ventanaBot.classList.remove('active');
                    }
                    if (e.target.closest('#tz-ai-toggle')) {
                        e.preventDefault();
                        ventanaBot.classList.add('active');
                    }
                }, true);
            }

            /* D) BOTONES FLOTANTES */
            var wpBtn = document.querySelector('.whatsapp-flotante');
            var aiBtn = document.querySelector('.tz-ai-container');
            if (wpBtn && aiBtn) {
                function actualizarBotones() {
                    var menuAbierto = menuNav && menuNav.classList.contains('abierto');
                    var botAbierto  = ventanaBot && ventanaBot.classList.contains('active');
                    var scrolled    = window.scrollY > 300;
                    var visible     = scrolled || botAbierto;
                    var bloquear    = menuAbierto;
                    var opacidad    = (bloquear || !visible) ? '0' : '1';
                    var eventos     = (bloquear || !visible) ? 'none' : 'auto';
                    wpBtn.style.opacity = opacidad;
                    wpBtn.style.pointerEvents = eventos;
                    aiBtn.style.opacity = opacidad;
                    aiBtn.style.pointerEvents = eventos;
                }
                actualizarBotones();
                window.addEventListener('scroll', actualizarBotones, { passive: true });
                if (menuNav) new MutationObserver(actualizarBotones).observe(menuNav, { attributes: true, attributeFilter: ['class'] });
                if (ventanaBot) new MutationObserver(actualizarBotones).observe(ventanaBot, { attributes: true, attributeFilter: ['class'] });
            }

            /* E) COOKIES */
            var banner = document.getElementById('trazzos-cookies');
            var btnReabrir = document.getElementById('trazzos-cookie-reabrir');
            if (banner) {
                if (!localStorage.getItem('trazzos_cookie_consent')) {
                    banner.removeAttribute('hidden');
                } else if (btnReabrir) {
                    btnReabrir.removeAttribute('hidden');
                }
                function guardarConsentimiento(val) {
                    localStorage.setItem('trazzos_cookie_consent', val);
                    banner.setAttribute('hidden', '');
                    if (btnReabrir) btnReabrir.removeAttribute('hidden');
                }
                var aceptar = document.getElementById('trazzos-aceptar');
                if (aceptar) aceptar.addEventListener('click', function () { guardarConsentimiento('all'); });
                var rechazar = document.getElementById('trazzos-rechazar');
                if (rechazar) rechazar.addEventListener('click', function () { guardarConsentimiento('none'); });
                if (btnReabrir) btnReabrir.addEventListener('click', function () { banner.removeAttribute('hidden'); });
            }

            /* F) ANIMACIÓN POR SCROLL */
            var animar = document.querySelectorAll(
                '.animar-scroll, .contenido-seccion h2, .mvv-grid, .servicios-grid, ' +
                '.detalle-grid, .portafolio-grid, .habilidades-grid, #proceso .proceso-grid, .foto-central'
            );
            if (animar.length > 0) {
                if ('IntersectionObserver' in window) {
                    var observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });
                    animar.forEach(function (el) { observer.observe(el); });
                } else {
                    animar.forEach(function (el) { el.classList.add('visible'); });
                }
            }
        });
    })();
    </script>
    <?php
}
add_action( 'wp_footer', 'trazzos_hijo_scripts', 99 );
// Traductor manual ES | EN en el menú
add_filter('wp_nav_menu_items', 'add_traductor_manual', 10, 2);
function add_traductor_manual($items, $args) {
    if ($args->theme_location === 'primary') { // Ajusta 'primary' al nombre de tu menú
        $items .= '<li class="menu-item-gtranslate">
            <div class="gt-envoltura">
                <a href="#" class="active" data-lang="es">ES</a>
                <span class="separador-idioma">|</span>
                <a href="#" data-lang="en">EN</a>
            </div>
        </li>';
    }
    return $items;
}