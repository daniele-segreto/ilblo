<?php
/**
 * IlBLO - Pagina Esplora View
 * 
 * Rappresenta la vista della pagina di esplorazione degli articoli. Mostra una griglia
 * in attesa di connessione al database MySQL.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>
<section class="py-5 bg-theme flex-grow-1">
    <div class="container py-5 animate-fade-in-up">
        <span class="text-accent text-uppercase font-weight-bold small d-block mb-2" style="letter-spacing: 1px;">Archivio completo</span>
        <h1 class="text-white mb-4">Esplora Articoli</h1>
        <p class="text-muted mb-5">
            Benvenuto nella sezione esplora. Qui verranno mostrati tutti gli articoli presenti nel database. Al momento, l'infrastruttura è configurata in modalità statica, pronta per la connessione al database.
        </p>
        
        <div class="row g-4">
            <!-- Sezione in attesa di contenuti dinamici -->
            <div class="col-12">
                <div class="p-5 text-center rounded-4 border border-secondary border-dashed bg-secondary opacity-75" style="border-style: dashed !important; border-width: 2px !important;">
                    <i class="fa-solid fa-database fa-3x text-accent mb-3 opacity-50"></i>
                    <h3 class="text-white h5">In attesa di connessione Database</h3>
                    <p class="text-muted mb-0 small">Gli articoli dinamici verranno visualizzati qui non appena le tabelle MySQL saranno create e popolate.</p>
                </div>
            </div>
        </div>
    </div>
</section>
