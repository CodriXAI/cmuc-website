<!-- Footer -->
        <footer class="footer text-center">
            <div class="container">
                <div class="row">
                    <!-- Footer Location -->
                    <div class="col-lg-4 mb-5 mb-lg-0 ing">
                        <h4 class="text-uppercase mb-4"><?= e($content['footer']['ubicacion']['title']) ?></h4>
                        <p class="lead mb-0 ingreso">
                            <?= implode('<br />', array_map('e', $content['footer']['ubicacion']['lines'])) ?>
                        </p>
                        <br />
                        <a class="btn btn-outline-light btn-social mx-1" target="_blank" rel="noopener noreferrer" href="<?= e($content['footer']['ubicacion']['map_url']) ?>" aria-label="Ver ubicación en Google Maps">
                            <i class="fa fa-map-marker-alt fa-w-12"></i>
                        </a>
                    </div>
                    <!-- Footer Social Icons -->
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <h4 class="text-uppercase mb-4"><?= e($content['footer']['redes']['title']) ?></h4>
                        <?php foreach ($content['footer']['redes']['links'] as $red): ?>
                            <a class="btn btn-outline-light btn-social mx-1" target="_blank" rel="noopener noreferrer" href="<?= e($red['href']) ?>" aria-label="<?= e($red['label']) ?>">
                                <i class="<?= e($red['icon']) ?>"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <!-- Footer About Text -->
                    <div class="col-lg-4">
                        <h4 class="text-uppercase mb-4"><?= e($content['footer']['frase']['title']) ?></h4>
                        <p class="lead mb-0 ingreso">
                            <?= implode('<br />', array_map('e', $content['footer']['frase']['lines'])) ?>
                            <br />-<br />
                            <?= e($content['footer']['frase']['author']) ?>
                        </p>
                    </div>
                </div>
            </div>

            <?php require __DIR__ . '/../sections/contacto.php'; ?>
        </footer>

        <!-- Copyright Section -->
        <div class="copyright py-4 text-center">
            <div class="container"><small><?= e($content['footer']['copyright']) ?></small></div>
        </div>

        <!-- Scroll to Top Button -->
        <div class="scroll-to-top d-lg-none position-fixed">
            <a class="js-scroll-trigger d-block text-center text-white rounded" href="#page-top" aria-label="Volver arriba">
                <i class="fa fa-chevron-up"></i>
            </a>
        </div>

        <!-- Bootstrap core JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
        <!-- Third party plugin JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <!-- Contact form JS -->
        <script src="/static/assets/mail/quick_contact.js"></script>
        <!-- Core theme JS -->
        <script src="/static/js/scripts.js"></script>
    </body>
</html>