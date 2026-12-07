<!-- Botones flotantes de contacto y modal -->
<div class="fixed-contact-buttons">
    <button id="contactEmailBtn" aria-label="Enviar email" title="Enviar email">
        <span class="icon"><i class="fas fa-envelope"></i></span>
        <span class="btn-label">Consultar</span>
    </button>
    <a id="contactWhatsAppBtn"
        href="<?= e($content['contacto']['whatsapp_url']) ?>"
        target="_blank" rel="noopener noreferrer"
        aria-label="WhatsApp" title="WhatsApp">
        <span class="icon"><i class="fab fa-whatsapp"></i></span>
        <span class="btn-label">WhatsApp</span>
    </a>
</div>
<div id="contactEmailModal" class="contact-modal" aria-hidden="true">
    <div class="contact-modal-dialog">
        <button class="contact-modal-close" id="contactModalClose" aria-label="Cerrar">×</button>
        <h3>Contacto rápido</h3>
        <form id="quickContactForm">
            <div class="field">
                <label for="quickName">Nombre</label>
                <input id="quickName" type="text" name="name" required placeholder="Nombre Apellido" />
            </div>
            <div class="field">
                <label for="quickEmail">Email</label>
                <input id="quickEmail" type="email" name="email" required placeholder="tu@email.com" />
            </div>
            <div class="field">
                <label for="quickMessage">Mensaje</label>
                <textarea id="quickMessage" name="message" rows="4" required placeholder="Escribe tu mensaje..."></textarea>
            </div>
            <button type="submit">Enviar</button>
            <div id="quickContactStatus" class="status" role="status"></div>
        </form>
    </div>
</div>