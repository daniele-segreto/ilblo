# IlBLO - Struttura Base del Progetto Web

Benvenuto nel progetto **IlBLO**. Questo archivio contiene l'infrastruttura di base, strutturata in modo modulare, sicuro e facilmente scalabile per un portale di notizie o blog.

---

## Stack Tecnologico
*   **Frontend**: HTML5, CSS3 (Foglio di stile custom avanzato), Bootstrap 5 (Griglia fluida e componenti), jQuery 3.7.1 (Interazioni e micro-animazioni).
*   **Backend**: PHP (Architettura basata su Front Controller unico).
*   **Database**: MySQL, gestito in sicurezza tramite l'estensione **PDO**.

---

## Struttura del Progetto

La struttura segue i principi di separazione delle responsabilità (*Separation of Concerns*) e organizzazione modulare:

```text
ilblo/
  ├── assets/                 # Risorse statiche distribuite al browser
  │     ├── css/
  │     │     └── style.css   # Foglio di stile CSS personalizzato (design di lusso)
  │     ├── js/
  │     │     └── main.js     # Script jQuery per effetti visivi e interazioni
  │     └── img/              # Cartella immagini/icone
  ├── backend/                # Logica lato server ed helpers
  │     └── functions.php     # Funzioni globali per sanitizzazione ed escaping XSS/Path Traversal
  ├── config/                 # File di configurazione d'ambiente
  │     ├── config.php        # Configurazione d'ambiente, costanti DB e gestione sessioni
  │     └── db.php            # Funzione getDBConnection() con PDO configurato in sicurezza
  ├── frontend/               # Viste caricate dinamicamente (Template dei contenuti)
  │     ├── home.php          # Homepage con Hero, articoli fittizi e CTA
  │     ├── esplora.php       # Vetrina degli articoli in archivio (Mockup DB)
  │     ├── chi_siamo.php     # Pagina sulla storia e le tecnologie utilizzate
  │     ├── contatti.php      # Form contatti responsive
  │     └── 404.php           # Pagina di errore 404 allineata al design system
  ├── includes/               # Frammenti di template globali
  │     ├── header.php        # Head HTML, metadati SEO, font e caricamento stili (Bootstrap CDN)
  │     ├── navbar.php        # Navigazione responsive (Glassmorphism e highlight dinamico)
  │     └── footer.php        # Chiusura HTML, piè di pagina ed inclusione script (jQuery & Bootstrap CDN)
  └── index.php               # Front Controller unico (Entrypoint e Router di base)
```

---

## Caratteristiche di Sicurezza Implementate

1.  **Prevenzione Directory Traversal / File Inclusion**:
    Il Front Controller (`index.php`) esegue la sanitizzazione dell'input tramite la funzione `sanitizeInput()` in `backend/functions.php`, rimuovendo qualsiasi carattere non alfanumerico (inclusi punti e barre). Questo impedisce a malintenzionati di caricare file arbitrari al di fuori della cartella `frontend/` (es. tramite percorsi del tipo `?page=../../config/config`).
2.  **Prevenzione SQL Injection (PDO)**:
    Il file `config/db.php` disabilita espressamente la simulazione dei prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`) per assicurare che MySQL utilizzi i prepared statement nativi.
3.  **Prevenzione XSS (Cross-Site Scripting)**:
    Tutte le stampe a schermo dei dati dinamici o derivanti da input dell'utente vengono filtrate tramite la funzione `escape()`, che incapsula `htmlspecialchars` impostato con flag di sicurezza `ENT_QUOTES` e codifica `UTF-8`.
4.  **Sicurezza delle Sessioni**:
    I cookie di sessione vengono configurati prima dell'avvio con i flag `HttpOnly` e `Secure` (qualora la connessione avvenga in HTTPS) per impedire il furto delle sessioni lato client tramite script malevoli.
5.  **Controllo degli Accessi Diretti**:
    I file all'interno delle cartelle di configurazione e di layout includono un controllo `defined('SECURE_ACCESS')` per bloccare l'esecuzione diretta del codice nel caso in cui un utente provi a richiamare i file direttamente digitando il loro percorso nella barra degli indirizzi del browser (es. accedendo a `/includes/header.php`).

---

## Configurazione Locale

1.  **Installazione**:
    Copia l'intera cartella all'interno della directory root del tuo server web locale (es. `c:/wamp64/www/ilblo/`).
2.  **Configurazione Database**:
    Crea un database chiamato `ilblo_db` in phpMyAdmin (o tramite il tuo client SQL preferito). Se necessario, modifica le credenziali di accesso all'interno di `config/config.php`:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'tuo_utente');
    define('DB_PASS', 'tua_password');
    define('DB_NAME', 'ilblo_db');
    ```
3.  **Modalità Sviluppo**:
    Per impostazione predefinita, il file `config/config.php` ha la costante `DEVELOPMENT_MODE` impostata su `true`. In ambiente di produzione, ricordati di impostarla su `false` per disabilitare la visualizzazione degli errori a schermo e reindirizzarli verso i file di log locali sul server.
