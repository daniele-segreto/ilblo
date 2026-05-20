<?php
/**
 * IlBLO - File di Configurazione Globale
 * 
 * Questo file definisce le costanti globali del progetto, configura l'avvio sicuro della sessione,
 * imposta la gestione degli errori in base all'ambiente e definisce i parametri di connessione al database.
 */

// Impedisci l'accesso diretto ai file di sistema per motivi di sicurezza
define('SECURE_ACCESS', true);

// Avvia la sessione PHP se non è già attiva
if (session_status() === PHP_SESSION_NONE) {
    // Impostazioni di sicurezza per i cookie di sessione
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Attiva il flag Secure se siamo in HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    
    session_start();
}

// Impostazioni dell'ambiente (true = Sviluppo, false = Produzione)
define('DEVELOPMENT_MODE', true);

// Configurazione della visualizzazione e del log degli errori in base all'ambiente
if (DEVELOPMENT_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php_errors.log'); // Cartella dei log personalizzati
    error_reporting(0);
}

// Rileva automaticamente se il sito è in una sottocartella (es. /ilblo/) per garantire la portabilità locale
$scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
$scriptDir = str_replace('\\', '/', dirname($scriptPath));
$baseDir = ($scriptDir === '/' || $scriptDir === '\\' || empty($scriptDir)) ? '/' : $scriptDir . '/';
define('BASE_URL', $baseDir);

// Parametri di connessione al database MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Password vuota predefinita in WAMP
define('DB_NAME', 'ilblo_db');
define('DB_CHARSET', 'utf8mb4');
