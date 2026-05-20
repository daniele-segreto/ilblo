<?php
/**
 * IlBLO - Front Controller & Entrypoint Principale
 * 
 * Questo file gestisce l'avvio dell'applicazione, carica le configurazioni,
 * la connessione al database e le utility di sistema. Gestisce inoltre il routing
 * di base caricando in modo sicuro le viste frontend all'interno del template comune.
 */

// 1. Caricamento della configurazione globale del sistema
require_once __DIR__ . '/config/config.php';

// 2. Caricamento della connessione al database (PDO)
require_once __DIR__ . '/config/db.php';

// 3. Caricamento delle funzioni di utilità e sanitizzazione backend
require_once __DIR__ . '/backend/functions.php';

// 4. Gestione della navigazione (Routing di base)
// Se il parametro 'page' non è definito nell'URL, impostiamo 'home' come pagina predefinita
$requestedPage = isset($_GET['page']) ? $_GET['page'] : 'home';

// Sanitizzazione dell'input per prevenire attacchi di Directory Traversal
$page = sanitizeInput($requestedPage);

// 5. Gestione dinamica del titolo della pagina e SEO
switch ($page) {
    case 'home':
        $pageTitle = 'IlBLO - Homepage';
        break;
    case 'esplora':
        $pageTitle = 'IlBLO - Esplora Articoli';
        break;
    case 'chi_siamo':
        $pageTitle = 'IlBLO - Chi Siamo';
        break;
    case 'contatti':
        $pageTitle = 'IlBLO - Contattaci';
        break;
    default:
        $pageTitle = 'IlBLO - Pagina Non Trovata';
        break;
}

// 6. Assemblaggio del Layout (Header, Navbar, Vista e Footer)

// Carica l'intestazione HTML
require_once __DIR__ . '/includes/header.php';

// Carica la barra di navigazione responsive
require_once __DIR__ . '/includes/navbar.php';

// Percorso relativo per la vista richiesta
$viewFile = __DIR__ . '/frontend/' . $page . '.php';

// Verifica se il file della vista esiste fisicamente prima di caricarlo
if (!empty($page) && file_exists($viewFile)) {
    require_once $viewFile;
} else {
    // Se il file non esiste o il parametro è vuoto, carica la vista 404
    require_once __DIR__ . '/frontend/404.php';
}

// Carica il piè di pagina e chiude la struttura HTML
require_once __DIR__ . '/includes/footer.php';
