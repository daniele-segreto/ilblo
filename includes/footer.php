<?php
/**
 * IlBLO - Footer Template
 * 
 * Questo file rappresenta il piè di pagina comune del sito.
 * Chiude il corpo e carica gli script JS fondamentali (jQuery, Bootstrap, script personali).
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>
    <!-- Footer principale del sito -->
    <footer class="mt-auto py-5 bg-dark text-light border-top border-secondary-subtle">
        <div class="container">
            <div class="row gy-4">
                <!-- Sezione Info / Logo -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="logo-text text-white mb-3">Il<span class="text-accent">BLO</span></h5>
                    <p class="text-muted small">
                        Un progetto editoriale innovativo volto a semplificare l'informazione locale e globale. Sviluppato con tecnologie veloci, stabili ed incredibilmente performanti.
                    </p>
                    <div class="social-links mt-3">
                        <!-- Placeholder per icone social (senza logiche/link attivi) -->
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle me-2"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle me-2"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle me-2"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fa-brands fa-github"></i></a>
                    </div>
                </div>
                
                <!-- Link di navigazione veloci -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-white mb-3">Naviga</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><a href="<?php echo BASE_URL; ?>" class="text-reset text-decoration-none hover-link">Home</a></li>
                        <li class="mb-2"><a href="<?php echo BASE_URL; ?>?page=esplora" class="text-reset text-decoration-none hover-link">Esplora</a></li>
                        <li class="mb-2"><a href="<?php echo BASE_URL; ?>?page=chi_siamo" class="text-reset text-decoration-none hover-link">Chi Siamo</a></li>
                        <li class="mb-2"><a href="<?php echo BASE_URL; ?>?page=contatti" class="text-reset text-decoration-none hover-link">Contatti</a></li>
                    </ul>
                </div>
                
                <!-- Info legali / Note -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-white mb-3">Supporto & Note</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-link">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-link">Cookie Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-link">Termini di Servizio</a></li>
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-link">FAQ</a></li>
                    </ul>
                </div>
                
                <!-- Sezione Contatto Veloce (Newsletter mockup) -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white mb-3">Newsletter</h6>
                    <p class="text-muted small mb-3">Iscriviti per ricevere aggiornamenti costanti sulle ultime pubblicazioni.</p>
                    <form class="input-group" onsubmit="event.preventDefault();">
                        <input type="email" class="form-control bg-transparent border-secondary text-white small" placeholder="Tua email" aria-label="Tua email">
                        <button class="btn btn-accent" type="button"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            
            <hr class="my-4 border-secondary opacity-25">
            
            <!-- Crediti di base e copyright -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-muted small">&copy; <?php echo date('Y'); ?> IlBLO. Tutti i diritti riservati.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-muted small">Sviluppato con passione in PHP, jQuery & Bootstrap.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script JavaScript / jQuery (CDN) -->
    <!-- Caricamento jQuery prima di Bootstrap e degli script personalizzati -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <!-- Caricamento del pacchetto JavaScript di Bootstrap 5 (con Popper incluso) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Script personalizzato del sito -->
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
