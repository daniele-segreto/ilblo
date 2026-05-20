<?php
/**
 * IlBLO - Home Page View
 * 
 * Questa è la vista della pagina principale del sito. Rappresenta la struttura base
 * del layout responsive con sezione Hero, griglia di articoli fittizi e sezione Newsletter.
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}

// Simulazione di una query al database per mostrare articoli dinamici.
// In futuro, questo array verrà popolato tramite una query PDO da db.php
$mockArticles = [
    [
        'id' => 1,
        'title' => 'Iniziare con PHP 8 e PDO: Sicurezza e Performance',
        'category' => 'Sviluppo',
        'excerpt' => 'Scopri come implementare connessioni sicure al database e prevenire attacchi SQL injection tramite prepared statements nativi in PDO.',
        'date' => '20 Maggio 2026',
        'read_time' => '5 min lettura',
        'icon' => 'fa-code-branch'
    ],
    [
        'id' => 2,
        'title' => 'Responsive Design nel 2026 con Bootstrap 5',
        'category' => 'Web Design',
        'excerpt' => 'Le migliori pratiche per strutturare layout fluidi, moderni e veloci utilizzando la griglia di Bootstrap, CSS Grid e Flexbox.',
        'date' => '18 Maggio 2026',
        'read_time' => '4 min lettura',
        'icon' => 'fa-cubes'
    ],
    [
        'id' => 3,
        'title' => 'Configurazione sicura di Apache e MySQL locale',
        'category' => 'Sistemistica',
        'excerpt' => 'Guida pratica alla configurazione di WAMP/LAMP per ospitare progetti PHP sicuri e performanti, ottimizzando i tempi di sviluppo.',
        'date' => '15 Maggio 2026',
        'read_time' => '7 min lettura',
        'icon' => 'fa-server'
    ]
];
?>

<!-- 1. Sezione Hero principale -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start animate-fade-in-up">
                <h1 class="hero-title mb-4">L'Informazione Libera.<br>La Tecnologia Modulare.</h1>
                <p class="hero-subtitle mb-5">
                    Benvenuto su <strong>IlBLO</strong>, un portale di notizie e guide progettato per essere scalabile ed estremamente veloce. Sperimenta un'architettura web pulita, modulare e sicura.
                </p>
                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                    <a href="#articoli" class="btn btn-accent px-4 py-3 rounded-pill">
                        <i class="fa-solid fa-arrow-down me-2"></i> Esplora Articoli
                    </a>
                    <a href="?page=chi_siamo" class="btn btn-outline-custom px-4 py-3 rounded-pill">
                        Scopri il Progetto
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center animate-fade-in-up delay-100">
                <!-- Illustrazione astratta premium creata con pura CSS/HTML ed icone -->
                <div class="hero-illustration position-relative py-5">
                    <div class="blob-gradient position-absolute top-50 start-50 translate-middle"></div>
                    <i class="fa-solid fa-circle-nodes text-accent opacity-75 position-relative z-1" style="font-size: 13rem; filter: drop-shadow(0 0 45px rgba(0, 242, 254, 0.35));"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Sezione Griglia Articoli -->
<section id="articoli" class="py-5 bg-theme">
    <div class="container py-4">
        <!-- Intestazione Sezione -->
        <div class="row mb-5 animate-fade-in-up">
            <div class="col-md-8">
                <span class="text-accent text-uppercase font-weight-bold small d-block mb-2" style="letter-spacing: 1px;">Nuove pubblicazioni</span>
                <h2 class="h1 text-white font-weight-bold">Ultimi Articoli di Oggi</h2>
            </div>
            <div class="col-md-4 d-flex align-items-end justify-content-md-end mt-3 mt-md-0">
                <a href="?page=esplora" class="text-accent text-decoration-none hover-link">
                    Vedi tutti i post <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        
        <!-- Griglia Card Responsive -->
        <div class="row g-4">
            <?php foreach ($mockArticles as $index => $article): ?>
                <?php 
                // Aggiungiamo un ritardo all'animazione per ogni card
                $delayClass = 'delay-' . (($index + 1) * 100);
                ?>
                <div class="col-lg-4 col-md-6 animate-fade-in-up <?php echo $delayClass; ?>">
                    <article class="custom-card">
                        <!-- Immagine di Copertina Placeholder -->
                        <div class="card-img-wrapper d-flex align-items-center justify-content-center">
                            <span class="card-category"><?php echo escape($article['category']); ?></span>
                            <i class="fa-solid <?php echo escape($article['icon']); ?> text-muted opacity-50" style="font-size: 4rem;"></i>
                        </div>
                        
                        <!-- Corpo della Card -->
                        <div class="card-body">
                            <h3 class="card-title"><?php echo escape($article['title']); ?></h3>
                            <p class="card-text mb-4"><?php echo escape($article['excerpt']); ?></p>
                            
                            <!-- Metadati Articolo -->
                            <div class="card-meta">
                                <span><i class="fa-regular fa-calendar me-1"></i> <?php echo escape($article['date']); ?></span>
                                <span><i class="fa-regular fa-clock me-1"></i> <?php echo escape($article['read_time']); ?></span>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Sezione Newsletter Premium -->
<section class="py-5 bg-theme">
    <div class="container py-4">
        <div class="newsletter-banner text-center animate-fade-in-up">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <span class="text-accent font-weight-bold text-uppercase small d-block mb-3" style="letter-spacing: 1px;">Newsletter settimanale</span>
                    <h2 class="h1 text-white mb-3">Rimani Aggiornato con le Ultime Guide</h2>
                    <p class="text-muted mb-4 px-md-5">
                        Iscriviti alla nostra newsletter per ricevere approfondimenti mensili su sviluppo web, sicurezza di database e architetture software direttamente nella tua casella di posta.
                    </p>
                    
                    <!-- Modulo Iscrizione Mockup -->
                    <form class="row g-3 justify-content-center mt-2" onsubmit="event.preventDefault(); alert('Grazie per esserti iscritto alla newsletter di IlBLO!');">
                        <div class="col-md-8 col-lg-6">
                            <div class="input-group input-group-lg border border-secondary rounded-pill overflow-hidden bg-dark">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" class="form-control bg-transparent border-0 text-white placeholder-secondary" placeholder="Inserisci il tuo indirizzo email" aria-label="Email" required>
                                <button class="btn btn-accent px-4 font-weight-bold" type="submit">Iscriviti</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
