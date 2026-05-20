<?php
/**
 * IlBLO - Funzioni di Backend e Utility
 * 
 * Questo file contiene le funzioni di utility globali utilizzate in tutto il progetto,
 * tra cui funzioni di sanitizzazione dell'input, prevenzione degli attacchi XSS e
 * aiuti per il rendering dell'interfaccia.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}

/**
 * Sanitizza le stringhe per l'output in contesti HTML, prevenendo attacchi Cross-Site Scripting (XSS).
 *
 * @param string|null $data La stringa da sanitizzare.
 * @return string La stringa codificata in sicurezza.
 */
function escape($data) {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Filtra e sanitizza i parametri di input per le chiavi di pagina del routing.
 * Rimuove caratteri speciali, punti e barre per prevenire attacchi di Directory Traversal.
 *
 * @param string $data Il parametro di routing da sanitizzare.
 * @return string Il parametro pulito composto solo da caratteri alfanumerici, trattini e underscore.
 */
function sanitizeInput($data) {
    // Permetti solo lettere, numeri, trattini e trattini bassi
    return preg_replace('/[^a-zA-Z0-9_\-]/', '', $data);
}

/**
 * Verifica se la pagina corrente corrisponde alla pagina passata e restituisce 'active' per le classi CSS.
 *
 * @param string $targetPage Il nome della pagina da verificare.
 * @param string $currentPage Il nome della pagina attualmente attiva.
 * @return string La stringa 'active' o vuota.
 */
function isActivePage($targetPage, $currentPage) {
    return ($targetPage === $currentPage) ? 'active' : '';
}
