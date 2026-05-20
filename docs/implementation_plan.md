# Piano di Implementazione - Struttura Base "IlBLO"

Questo documento descrive il piano per creare l'infrastruttura di base e la struttura modulare per il progetto web **IlBLO** utilizzando HTML5, CSS3, Bootstrap 5, jQuery, PHP e MySQL (PDO).

## Obiettivo
Configurare un'architettura web scalabile, modulare e sicura, predisponendo cartelle e file pronti per sviluppi futuri. Il design sarà responsive, moderno ed esteticamente curato (stile premium).

---

## Struttura delle Cartelle Proposta

Per garantire modularità e scalabilità, organizzeremo il progetto come segue:

```text
c:\wamp64\www\ilblo\
  ├── assets/                 # Risorse statiche
  │     ├── css/
  │     │     └── style.css   # Stili CSS personalizzati (design di lusso, animazioni)
  │     ├── js/
  │     │     └── main.js     # Script jQuery/Javascript personalizzati
  │     └── img/              # Immagini e icone del sito
  ├── backend/                # Logica lato server (funzioni, controlli)
  │     └── functions.php     # Funzioni helper globali (sanitizzazione, utilities)
  ├── config/                 # File di configurazione
  │     ├── config.php        # Costanti globali, sessioni e gestione errori
  │     └── db.php            # Connessione sicura al DB MySQL tramite PDO
  ├── frontend/               # Viste e template delle pagine
  │     ├── home.php          # Vista della pagina principale (Landing Page / Hero)
  │     └── 404.php           # Vista di errore per pagine non trovate
  ├── includes/               # Componenti strutturali riutilizzabili
  │     ├── header.php        # Metadati HTML, Font, fogli di stile (Bootstrap 5, custom)
  │     ├── navbar.php        # Barra di navigazione responsive (Glassmorphism design)
  │     └── footer.php        # Chiusura HTML, script JS (jQuery, Bootstrap 5)
  ├── index.php               # Front Controller (Entrypoint principale del sito)
  └── README.md               # Documentazione per lo sviluppatore
```

---

## Modifiche Proposte ed Dettaglio File

### 1. File di Configurazione (`config/`)
*   **[NEW] `config/config.php`**: Definizione di costanti di configurazione, avvio di sessione sicuro, visualizzazione degli errori a seconda dell'ambiente (Sviluppo vs Produzione), costanti di connessione al database e `BASE_URL`.
*   **[NEW] `config/db.php`**: Inizializzazione della connessione PDO MySQL. Conterrà opzioni di sicurezza avanzate:
    *   Disabilitazione dell'emulazione dei Prepared Statements (`PDO::ATTR_EMULATE_PREPARES => false`) per prevenire SQL Injection.
    *   Impostazione del charset `utf8mb4` per supportare tutti i caratteri moderni ed emoji.
    *   Gestione degli errori tramite eccezioni controllate in ambiente di sviluppo e mascherate in produzione (per non esporre dati sensibili).

### 2. Logica Backend (`backend/`)
*   **[NEW] `backend/functions.php`**: Conterrà funzioni di utility generiche. In particolare:
    *   `escape($data)`: Per prevenire attacchi XSS sulle stringhe in output.
    *   `sanitizeInput($data)`: Per validare e sanitizzare le richieste di routing, prevenendo attacchi di Directory Traversal.

### 3. Sistema di Inclusione e Template (`includes/`)
*   **[NEW] `includes/header.php`**: Head HTML, meta tag per responsive layout, integrazione del font "Outfit" da Google Fonts, Bootstrap 5 CSS, e foglio di stile personalizzato.
*   **[NEW] `includes/navbar.php`**: Navbar responsive Bootstrap 5 con un design moderno a sfocatura dello sfondo (glassmorphism) e transizioni morbide all'hover.
*   **[NEW] `includes/footer.php`**: Footer del sito strutturato con griglia Bootstrap 5, collegamenti jQuery (CDN), Bootstrap Bundle JS (CDN) e lo script JS personalizzato del progetto.

### 4. Viste Frontend (`frontend/`)
*   **[NEW] `frontend/home.php`**: Layout della pagina home. Includerà:
    *   Una sezione **Hero** d'impatto visivo, con gradienti moderni, tipografia elegante e micro-animazioni.
    *   Una griglia di articoli del blog fittizi per dimostrare la resa visiva, con card animate all'hover.
    *   Una sezione Call-To-Action (Newsletter/Registrazione) con un design pulito ed elegante.
*   **[NEW] `frontend/404.php`**: Pagina di errore personalizzata in stile moderno, allineata al resto del design.

### 5. Front Controller (`index.php`)
*   **[NEW] `index.php`**: Punto d'ingresso unico. Si occuperà di caricare la configurazione, sanitizzare la richiesta del parametro della pagina (es. `?page=contatti`), e assemblare la pagina includendo header, navbar, il file della vista corrispondente (da `frontend/`) e il footer.

---

## Piano di Verifica

### Verifica Manuale
1.  **Avvio del server locale WAMP**: Verificare che il sito risponda su `http://localhost/ilblo/`.
2.  **Verifica Struttura e Include**: Controllare tramite sorgente pagina che gli include (Header, Navbar, Footer) vengano integrati correttamente senza duplicati o tag non chiusi.
3.  **Verifica Connessione DB**:
    *   Creare temporaneamente un database `ilblo_db` su phpMyAdmin.
    *   Configurare le credenziali in `config.php`.
    *   Aggiungere un test di connessione temporaneo in `home.php` o `index.php` per verificare che non ci siano errori PDO.
4.  **Verifica Layout Responsive**: Ridimensionare la finestra del browser (Mobile, Tablet, Desktop) per verificare l'adattabilità della griglia Bootstrap, della navbar a scomparsa e del footer.
5.  **Verifica Sicurezza**: Tentare un directory traversal (es. `index.php?page=../config/config`) per assicurarsi che venga gestito correttamente o reindirizzato alla pagina 404 senza esporre file di sistema.
