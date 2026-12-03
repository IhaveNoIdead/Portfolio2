
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="model-gallery">

    <div class="gallery-heading">
        <p class="eyebrow">MY PORTFOLIO / VIDEO SHOWCASE</p>

        <h1>Videos</h1>

        <p>
            A collection of my animations, gameplay footage,
            project demonstrations, and video work.
        </p>
    </div>

    <div class="model-grid">

        <?php foreach ($videos as $video): ?>

            <article class="model-card">

                <div class="model-thumbnail">

                    <?php if ($video['type'] === 'youtube'): ?>

                        <iframe
                            src="https://www.youtube.com/embed/<?= esc($video['video']) ?>"
                            title="<?= esc($video['name']) ?>"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>

                    <?php else: ?>

                        <video
                            controls
                            preload="metadata"
                            poster="<?= base_url($video['thumbnail']) ?>"
                            style="width: 100%; height: 100%; object-fit: cover;"
                        >
                            <source
                                src="<?= base_url($video['video']) ?>"
                                type="video/mp4"
                            >

                            Your browser does not support video playback.
                        </video>

                    <?php endif; ?>

                </div>

                <div class="model-info">

                    <span class="model-category">
                        <?= esc($video['category']) ?>
                    </span>

                    <h2><?= esc($video['name']) ?></h2>

                    <p><?= esc($video['description']) ?></p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<?= $this->endSection() ?>
