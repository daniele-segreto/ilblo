# Walkthrough - Infrastruttura Base "IlBLO"

Ho completato la creazione e la configurazione della struttura base del progetto **IlBLO**, implementando un'architettura modulare, pulita e conforme alle richieste e alle best practices di sicurezza.

---

## Modifiche Apportate

1.  **Struttura Cartelle Professionale**:
    Creata la gerarchia completa (`assets/`, `backend/`, `config/`, `frontend/`, `includes/`) per supportare lo sviluppo futuro.
2.  **Configurazione d'Ambiente Centralizzata** (`config/config.php`):
    Definite le costanti globali, le credenziali per il database, e implementato il rilevamento automatico di `BASE_URL` per massimizzare la portabilità locale (funziona sia su WAMP sia sul server integrato PHP).
3.  **Connessione Sicura PDO** (`config/db.php`):
    Predisposta la connessione al database con disabilitazione dei prepared statements emulati per garantire la sicurezza da SQL injection.
4.  **Backend e Sanitizzazione** (`backend/functions.php`):
    Inseriti filtri di escaping XSS (`escape()`) e di sanitizzazione input contro Directory Traversal (`sanitizeInput()`).
5.  **Include di Layout** (`includes/`):
    *   `header.php`: Configurato con viewport responsive, Google Fonts (Outfit & Inter), e Bootstrap 5.
    *   `navbar.php`: Barra responsive a sfocatura dello sfondo (glassmorphism) con evidenziamento dinamico delle pagine attive.
    *   `footer.php`: Griglia strutturata, info, form mockup, script jQuery (3.7.1) e Bootstrap (5.3.3 Bundle).
6.  **Stile e Logiche Frontend** (`assets/`):
    *   `style.css`: Stili moderni (tema dark scuro con accenti neon cyan/indigo, transizioni fluide ed animazioni d'ingresso).
    *   `main.js`: Gestione con jQuery dell'opacità dinamica della navbar allo scorrimento e delle animazioni.
7.  **Pagine Frontend Modulari** (`frontend/`):
    *   `home.php`: Layout homepage con Hero Section, griglia articoli mock e form di iscrizione.
    *   `esplora.php`, `chi_siamo.php`, `contatti.php`: Pagine di stub configurate e navigabili.
    *   `404.php`: Pagina di gestione dell'errore.
8.  **Front Controller** (`index.php`):
    Inizializzazione globale e routing centralizzato e sicuro basato su parametri URL.

---

## Verifica e Risultati del Test

Il portale è stato testato localmente tramite il server di sviluppo PHP integrato e il browser. Non sono emersi errori di sintassi né anomalie nel layout responsive.

### Risultati del test visivo:

````carousel
![Homepage - Newsletter](C:\Users\Admin\.gemini\antigravity\brain\6fe956cc-04f6-45bc-a6d3-829eaea4bd06\homepage_screenshot.png)
<!-- slide -->
![Pagina Chi Siamo](C:\Users\Admin\.gemini\antigravity\brain\6fe956cc-04f6-45bc-a6d3-829eaea4bd06\chisiamo_screenshot.png)
<!-- slide -->
![Pagina Errore 404](C:\Users\Admin\.gemini\antigravity\brain\6fe956cc-04f6-45bc-a6d3-829eaea4bd06\404_screenshot.png)
````

1.  **Rendering Grafico**: Il design scuro con accenti neon cyan si presenta moderno, premium e allineato alle specifiche.
2.  **Navigazione**: Il routing di `index.php` carica correttamente le viste senza ricaricare duplicati di header o footer.
3.  **Sicurezza Router**: Inserendo parametri illegali (es. `?page=../../config/config`), il sistema rimuove i caratteri speciali reindirizzando correttamente l'utente alla vista `404.php`.
