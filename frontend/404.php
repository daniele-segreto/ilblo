<?php
/**
 * IlBLO - Pagina di Errore 404
 * 
 * Questa vista viene mostrata qualora l'utente provi ad accedere a una pagina
 * inesistente o tenti un caricamento non autorizzato (es. path traversal).
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>

<!-- Contenitore Errore 404 in stile premium -->
<section class="d-flex align-items-center justify-content-center flex-grow-1 py-5 bg-theme">
    <div class="container py-5 text-center animate-fade-in-up">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Icona o glifo di errore animato -->
                <div class="error-icon-wrapper mb-4">
                    <span class="position-relative d-inline-block">
                        <i class="fa-solid fa-triangle-exclamation fa-4x text-accent opacity-75" style="filter: drop-shadow(0 0 20px rgba(0, 242, 254, 0.4));"></i>
                    </span>
                </div>
                
                <!-- Codice di errore stilizzato -->
                <h1 class="display-1 text-white font-weight-black mb-2" style="font-size: 6rem; letter-spacing: -2px;">404</h1>
                
                <!-- Titolo dell'errore -->
                <h2 class="h3 text-white mb-3">Ops! La pagina che cercavi non esiste.</h2>
                
                <!-- Descrizione descrittiva -->
                <p class="text-muted mb-5">
                    Il link potrebbe essere non valido, oppure la pagina potrebbe essere stata spostata temporaneamente o permanentemente. Verifica l'indirizzo inserito o torna alla pagina principale.
                </p>
                
                <!-- Pulsante di ritorno alla Home -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="<?php echo BASE_URL; ?>" class="btn btn-accent px-5 py-3 rounded-pill">
                        <i class="fa-solid fa-house me-2"></i> Ritorna alla Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
