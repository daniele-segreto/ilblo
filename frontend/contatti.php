<?php
/**
 * IlBLO - Pagina Contatti View
 * 
 * Rappresenta la vista della pagina di contatto. Presenta un modulo responsive
 * per l'invio di messaggi (mockup).
 */

// Impedisci l'accesso diretto ai file
if (!defined('SECURE_ACCESS')) {
    die('Accesso diretto non consentito.');
}
?>
<section class="py-5 bg-theme flex-grow-1">
    <div class="container py-5 animate-fade-in-up">
        <span class="text-accent text-uppercase font-weight-bold small d-block mb-2" style="letter-spacing: 1px;">Contattaci</span>
        <h1 class="text-white mb-4">Entra in Contatto con il Nostro Team</h1>
        <p class="text-muted mb-5">
            Hai domande o suggerimenti riguardo all'infrastruttura di IlBLO? Compila il modulo sottostante per scriverci direttamente.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-4 p-md-5 rounded-4 border border-secondary bg-secondary">
                    <form onsubmit="event.preventDefault(); alert('Messaggio inviato correttamente! (Simulazione)');">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label text-white small">Nome Completo</label>
                                <input type="text" class="form-control bg-dark border-secondary text-white rounded-pill px-3" id="name" style="padding-top: 10px; padding-bottom: 10px;" required>
                              </div>
                              <div class="col-md-6">
                                  <label for="email" class="form-label text-white small">Indirizzo Email</label>
                                  <input type="email" class="form-control bg-dark border-secondary text-white rounded-pill px-3" id="email" style="padding-top: 10px; padding-bottom: 10px;" required>
                              </div>
                              <div class="col-12">
                                  <label for="message" class="form-label text-white small">Messaggio</label>
                                  <textarea class="form-control bg-dark border-secondary text-white rounded-4 p-3" id="message" rows="5" required></textarea>
                              </div>
                              <div class="col-12 text-end mt-4">
                                  <button type="submit" class="btn btn-accent px-5 py-3 rounded-pill">Invia Messaggio</button>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </section>
