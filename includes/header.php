<?php
/**
 * IlBLO - Header Template
 * 
 * Questo file rappresenta la testata HTML comune a tutte le pagine.
 * Carica i metadati per il SEO, i font di Google, il framework Bootstrap 5,
 * FontAwesome e il foglio di stile CSS personalizzato.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Metadati SEO -->
    <meta name="description" content="IlBLO - Un portale editoriale moderno, veloce ed elegante, sviluppato in PHP, jQuery e Bootstrap 5.">
    <meta name="author" content="IlBLO Developer Team">
    <meta name="robots" content="index, follow">
    
    <!-- Titolo Dinamico della Pagina -->
    <title><?php echo isset($pageTitle) ? escape($pageTitle) : 'IlBLO - Portale Editoriale'; ?></title>
    
    <!-- Google Fonts (Outfit & Inter) per una tipografia moderna e premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome per le icone del sito -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Bootstrap 5 CSS (tramite CDN jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Foglio di stile CSS personalizzato -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-theme">
