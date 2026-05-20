<?php
/**
 * IlBLO - Navbar Template
 * 
 * Barra di navigazione responsive in stile moderno (glassmorphism),
 * con effetti hover avanzati e supporto a link attivi tramite PHP.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}

// Determiniamo la pagina corrente per applicare la classe attiva
$currentPage = isset($_GET['page']) ? sanitizeInput($_GET['page']) : 'home';
?>
<!-- Barra di navigazione principale -->
<nav class="navbar navbar-expand-lg sticky-top custom-navbar">
    <div class="container">
        <!-- Logo del sito -->
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>">
            <span class="logo-icon me-2"><i class="fa-solid fa-circle-nodes"></i></span>
            <span class="logo-text">Il<span class="text-accent">BLO</span></span>
        </a>
        
        <!-- Pulsante Hamburger per dispositivi mobili -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Link della barra di navigazione -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage('home', $currentPage); ?>" href="<?php echo BASE_URL; ?>">
                        <i class="fa-solid fa-house me-1 d-lg-none"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage('esplora', $currentPage); ?>" href="<?php echo BASE_URL; ?>?page=esplora">
                        <i class="fa-solid fa-compass me-1 d-lg-none"></i> Esplora
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage('chi_siamo', $currentPage); ?>" href="<?php echo BASE_URL; ?>?page=chi_siamo">
                        <i class="fa-solid fa-circle-info me-1 d-lg-none"></i> Chi Siamo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage('contatti', $currentPage); ?>" href="<?php echo BASE_URL; ?>?page=contatti">
                        <i class="fa-solid fa-envelope me-1 d-lg-none"></i> Contatti
                    </a>
                </li>
                <!-- Pulsante di login placeholder per dimostrazione estetica -->
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a class="btn btn-accent px-4 py-2 rounded-pill font-weight-medium transition-all" href="#">
                        <i class="fa-solid fa-user-lock me-1"></i> Area Riservata
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
