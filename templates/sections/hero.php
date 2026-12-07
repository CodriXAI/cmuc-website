<!-- Masthead -->
<header style="background: url('<?= e($content['hero']['background']) ?>'); contain:layout; background-attachment: fixed; background-position: center; box-shadow: inset 0 0 0 50vw rgba(0,0,0,0.7);" class="masthead text-center">
    <div class="container d-flex align-items-center flex-column">
        <img class="masthead-avatar mb-5" src="<?= e($content['hero']['logo']) ?>" alt="<?= e($content['hero']['logo_alt']) ?>" />
        <h1 class="masthead-heading text-uppercase mb-0 textoblanco"><?= e($content['hero']['title']) ?></h1>
        <div class="divider-custom divider-light textoblanco">
            <div class="divider-custom-line textoblanco"></div>
        </div>
        <p class="masthead-subheading font-weight-light mb-0 textoblanco"><?= e($content['hero']['subtitle']) ?></p>
    </div>
</header>