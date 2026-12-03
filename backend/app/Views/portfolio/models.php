
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="model-gallery">

    <div class="gallery-heading">
        <p class="eyebrow">MY PORTFOLIO / 3D MODELING</p>

        <h1>3D Models</h1>

        <p>
            A collection of my 3D modeling projects,
            digital assets, and creative work made using Autodesk Maya.
        </p>
    </div>

    <div class="model-grid">

        <?php foreach ($projects as $project): ?>

            <article class="model-card">

                <div class="model-thumbnail">

                    <?php if (!empty($project['model'])): ?>

                        <model-viewer
                            src="<?= esc($project['model']) ?>"
                            alt="<?= esc($project['name']) ?>"
                            camera-controls
                            auto-rotate
                            shadow-intensity="1"
                            environment-image="neutral"
                            exposure="1"
                            style="width: 100%; height: 300px;"
                        ></model-viewer>

                    <?php elseif (!empty($project['thumbnail'])): ?>

                        <img
                            src="<?= base_url($project['thumbnail']) ?>"
                            alt="<?= esc($project['name']) ?>"
                        >

                    <?php else: ?>

                        <div class="model-placeholder">
                            <span>3D MODEL PREVIEW</span>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="model-info">

                    <span class="model-category">
                        <?= esc($project['category']) ?>
                    </span>

                    <h2><?= esc($project['name']) ?></h2>

                    <p><?= esc($project['description']) ?></p>

                    <div class="model-meta">
                        <span><?= esc($project['software']) ?></span>
                    </div>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<?= $this->endSection() ?>
