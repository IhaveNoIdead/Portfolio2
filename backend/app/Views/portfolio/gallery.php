
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="gallery-section">

    <div class="gallery-heading">
        <p class="eyebrow">MY PORTFOLIO / <?= strtoupper(esc($category)) ?></p>

        <h1><?= esc($heading) ?></h1>

        <p><?= esc($description) ?></p>
    </div>

    <div class="gallery-empty">

        <div class="empty-icon">✦</div>

        <h2>Projects Coming Soon</h2>

        <p>
            I'm currently organizing and preparing my projects
            for this collection. Check back soon!
        </p>

        <a href="<?= base_url('/') ?>" class="btn-secondary">
            Back to Home
        </a>

    </div>

</section>

<?= $this->endSection() ?>
