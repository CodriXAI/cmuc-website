<!-- Portfolio Section -->
<section class="page-section portfolio" id="portfolio">
    <div class="container">
        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Galerías</h2>
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fas fa-university"></i></div>
            <div class="divider-custom-line"></div>
        </div>
        <div class="row">
            <?php foreach ($content['galerias'] as $galeria): ?>
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="portfolio-item mx-auto" data-toggle="modal" data-target="#<?= e($galeria['id']) ?>">
                        <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div id="plus" class="portfolio-item-caption-content text-center">
                                <i class="fas fa-plus fa-3x"></i>
                            </div>
                        </div>
                        <img class="img-fluid" src="<?= e($galeria['cover']) ?>" alt="<?= e($galeria['cover_alt']) ?>" />
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Portfolio Modals -->
<?php foreach ($content['galerias'] as $galeria): ?>
    <div class="portfolio-modal modal fade" id="<?= e($galeria['id']) ?>" tabindex="-1" role="dialog" aria-labelledby="<?= e($galeria['id']) ?>Label" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true"><i class="fas fa-times"></i></span>
                </button>
                <div class="modal-body text-center">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" id="<?= e($galeria['id']) ?>Label">
                                    <?= e($galeria['title']) ?>
                                </h2>
                                <div class="divider-custom">
                                    <div class="divider-custom-line"></div>
                                    <div class="divider-custom-icon"><i class="fas fa-university"></i></div>
                                    <div class="divider-custom-line"></div>
                                </div>

                                <div id="<?= e($galeria['carousel_id']) ?>" class="carousel slide" data-ride="carousel">
                                    <ol class="carousel-indicators">
                                        <?php foreach ($galeria['images'] as $index => $img): ?>
                                            <li data-target="#<?= e($galeria['carousel_id']) ?>" data-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>"></li>
                                        <?php endforeach; ?>
                                    </ol>
                                    <div class="carousel-inner <?= e($galeria['inner_class']) ?>">
                                        <?php foreach ($galeria['images'] as $index => $img): ?>
                                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                                <img src="<?= e($img['src']) ?>" class="d-block w-100" alt="<?= e($img['alt']) ?>" loading="lazy" />
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <a class="carousel-control-prev" href="#<?= e($galeria['carousel_id']) ?>" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Anterior</span>
                                    </a>
                                    <a class="carousel-control-next" href="#<?= e($galeria['carousel_id']) ?>" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Siguiente</span>
                                    </a>
                                </div>

                                <p class="mb-5 lead"><?= e($galeria['description']) ?></p>
                                <button class="btn btn-primary" data-dismiss="modal">
                                    <i class="fas fa-times fa-fw"></i>
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>