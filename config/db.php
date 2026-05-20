<?php
/**
 * IlBLO - Connessione sicura al Database tramite PDO
 * 
 * Questo file gestisce l'inizializzazione e la restituzione della connessione al database
 * tramite l'estensione PDO (PHP Data Objects), configurata con parametri di sicurezza ottimali.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}

/**
 * Restituisce un'istanza della connessione PDO al database MySQL.
 * Utilizza una variabile statica per riutilizzare la stessa connessione durante la singola esecuzione.
 *
 * @return PDO Restituisce l'oggetto PDO in caso di successo, altrimenti termina con errore controllato.
 */
function getDBConnection() {
    // Rendiamo la connessione statica in modo da riutilizzare la stessa istanza durante la singola esecuzione
    static $connection = null;

    if ($connection === null) {
        try {
            // Stringa di connessione (DSN)
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            // Opzioni di configurazione per una connessione sicura e robusta
            $options = [
                // Genera eccezioni in caso di errori SQL (fondamentale per il debug)
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Restituisce i dati sotto forma di array associativi per impostazione predefinita
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Disabilita la simulazione dei Prepared Statements per usare quelli nativi di MySQL (Sicurezza SQL Injection)
                PDO::ATTR_EMULATE_PREPARES   => false,
                // Forza la codifica utf8mb4 per tutte le comunicazioni con il server DB
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            // Tentativo di connessione
            $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            // Gestione sicura dell'errore in base all'ambiente
            if (DEVELOPMENT_MODE) {
                // In ambiente di sviluppo mostriamo l'errore completo per facilitare il debug
                die("Errore di connessione al Database: " . $e->getMessage() . " (Codice: " . $e->getCode() . ")");
            } else {
                // In produzione logghiamo l'errore dettagliato sul server e mostriamo un messaggio generico all'utente
                error_log("Database Connection Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
                die("Siamo spiacenti, si è verificato un errore di connessione al database. Riprova più tardi.");
            }
        }
    }

    return $connection;
}
