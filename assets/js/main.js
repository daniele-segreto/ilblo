/**
 * IlBLO - Script JavaScript e jQuery Principale
 * 
 * Gestisce l'interattività dell'interfaccia utente (UI), come gli effetti di scorrimento
 * della barra di navigazione, le micro-animazioni degli elementi interattivi e il
 * comportamento responsive dei moduli.
 */

// Assicura che il codice venga eseguito solo dopo il caricamento completo del DOM
$(document).ready(function() {
    
    // --- 1. Gestione dello Scorrimento della Navbar ---
    // Aggiunge la classe 'navbar-scrolled' quando la pagina viene sparsa verso il basso
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.custom-navbar').addClass('navbar-scrolled');
        } else {
            $('.custom-navbar').removeClass('navbar-scrolled');
        }
    });

    // Esegui il controllo anche al caricamento immediato (es. se la pagina viene ricaricata già scrollata)
    if ($(window).scrollTop() > 50) {
        $('.custom-navbar').addClass('navbar-scrolled');
    }

    // --- 2. Micro-interazioni sui Campi Input ---
    // Gestione dell'effetto focus sull'input della newsletter nel footer o nei moduli
    $('.input-group .form-control').focus(function() {
        $(this).parent('.input-group').addClass('input-group-focused');
    }).blur(function() {
        $(this).parent('.input-group').removeClass('input-group-focused');
    });

    // --- 3. Log di Diagnostica ---
    // Messaggio stilizzato in console per verificare che jQuery sia configurato e funzionante
    console.log(
        '%c IlBLO - Infrastruttura Frontend Caricata (jQuery attivo) ', 
        'background: #111827; color: #00f2fe; font-weight: bold; font-size: 11px; padding: 6px 12px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.08);'
    );
});
