<?php
/**
 * IlBLO - Pagina Chi Siamo View
 * 
 * Rappresenta la vista della pagina informativa del progetto. Descrive l'architettura
 * tecnica e il funzionamento della struttura del portale.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>
<section class="py-5 bg-theme flex-grow-1">
    <div class="container py-5 animate-fade-in-up">
        <span class="text-accent text-uppercase font-weight-bold small d-block mb-2" style="letter-spacing: 1px;">Chi Siamo</span>
        <h1 class="text-white mb-4">La Storia del Progetto IlBLO</h1>
        <p class="text-muted mb-5">
            IlBLO è una piattaforma editoriale moderna progettata per la massima flessibilità. Questo progetto è stato configurato per offrire un modello architetturale robusto che separa la logica di backend (PHP/PDO) dalla visualizzazione (HTML5/CSS3/Bootstrap 5).
        </p>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-4 rounded-4 border border-secondary bg-secondary h-100">
                    <h3 class="text-white h5 mb-3"><i class="fa-solid fa-microchip text-accent me-2"></i> Architettura MVC Semplificata</h3>
                    <p class="text-muted mb-0 small">Utilizzando `index.php` come front controller unico, centralizziamo il routing delle richieste e sanitizziamo i parametri di ingresso per prevenire attacchi di tipo Directory Traversal, garantendo un'infrastruttura robusta e facilmente manutenibile.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 rounded-4 border border-secondary bg-secondary h-100">
                    <h3 class="text-white h5 mb-3"><i class="fa-solid fa-palette text-accent me-2"></i> Design System Premium</h3>
                    <p class="text-muted mb-0 small">Il layout responsive implementa un tema scuro di alta qualità con componenti glassmorphism, combinando Bootstrap 5 per la griglia fluida e jQuery per le animazioni e gli effetti di transizione.</p>
                </div>
            </div>
        </div>
    </div>
</section>
