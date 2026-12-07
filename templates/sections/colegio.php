<!-- About Section -->
<section class="page-section bg-primary text-white mb-0" id="about">
    <div class="container">
        <h2 class="page-section-heading text-center text-uppercase text-white"><?= e($content['colegio']['title']) ?></h2>
        <div class="divider-custom divider-light">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fas fa-university"></i></div>
            <div class="divider-custom-line"></div>
        </div>

        <div class="row">
            <div class="col text-center">
                <a class="btn btn-primary btn-xl" target="_blank" rel="noopener noreferrer" href="<?= e($content['colegio']['organigrama']['href']) ?>">
                    <i class="<?= e($content['colegio']['organigrama']['icon']) ?>"></i>
                    <?= e($content['colegio']['organigrama']['label']) ?>
                </a>
            </div>
        </div>

        <br />
        <div class="divider-custom divider-light">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-line"></div>
            <div class="divider-custom-line"></div>
        </div>

        <div class="row">
            <?php foreach ($content['colegio']['paragraphs'] as $paragraph): ?>
                <div class="col-lg-4">
                    <p class="lead"><?= e($paragraph) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="divider-custom divider-light">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-line"></div>
            <div class="divider-custom-line"></div>
        </div>

        <div class="row">
            <?php foreach ($content['colegio']['documents'] as $doc): ?>
                <div class="col text-center">
                    <a class="btn btn-primary btn-xl" target="_blank" rel="noopener noreferrer" href="<?= e($doc['href']) ?>">
                        <i class="<?= e($doc['icon']) ?>"></i>
                        <?= e($doc['label']) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>