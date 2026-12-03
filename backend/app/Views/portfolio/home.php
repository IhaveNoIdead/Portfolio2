<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero">

    <div class="hero-content">

        <p class="eyebrow">WELCOME TO MY PORTFOLIO</p>

        <h1>
            Bringing Ideas
            <span>Into Reality.</span>
        </h1>

        <p class="hero-description">
            I'm a creative developer passionate about
            3D modeling, game development, animation,
            and creating digital experiences.
        </p>

        <div class="hero-actions">
            <a href="#featured" class="btn-primary">
                Explore My Work
            </a>

            <a href="#about" class="btn-secondary">
                About Me
            </a>
        </div>

    </div>

    <div class="hero-visual">
        <div class="hero-placeholder">
            <video width="100%" height="100%" controls>
                <source src="assets/videos/Alonara_ShepHeard_Playthrough.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>

</section>


<!-- Featured Projects -->
<section class="featured-section" id="featured">

    <div class="section-header">
        <div>
            <p class="eyebrow">A SELECTION OF MY WORK</p>
            <h2>Featured Projects</h2>
        </div>

        <a href="<?= base_url('portfolio/models') ?>" class="text-link">
            View All Works →
        </a>
    </div>

    <div class="featured-grid">

        <article class="project-card">
            <div class="project-image">
                <img src="<?= base_url('assets/thumbnails/Animation Cycle.png') ?>"
                     alt="3D modeling project">
            </div>

            <div class="project-info">
                <span>3D MODELING</span>
                <h3>3D Asset Showcase</h3>
                <p>Characters, props, and digital assets.</p>
            </div>
        </article>

        <article class="project-card">
            <div class="project-image">
                <img src="<?= base_url('assets/thumbnails/Game Project.png') ?>"
                     alt="Game development project">
            </div>

            <div class="project-info">
                <span>GAME DEVELOPMENT</span>
                <h3>Game Projects</h3>
                <p>Interactive experiences and gameplay.</p>
            </div>
        </article>

        <article class="project-card">
            <div class="project-image">
                <img src="<?= base_url('assets/thumbnails/batteryX.png') ?>"
                     alt="Animation project">
            </div>

            <div class="project-info">
                <span>ANIMATION</span>
                <h3>Animation Showcase</h3>
                <p>3D animation and visual storytelling.</p>
            </div>
        </article>

    </div>

</section>


<!-- Portfolio Categories -->
<section class="categories-section">

    <div class="section-header">
        <div>
            <p class="eyebrow">EXPLORE MY CREATIVE WORK</p>
            <h2>What I Do</h2>
        </div>
    </div>

    <div class="categories-grid">

        <a href="<?= base_url('portfolio/models') ?>" class="category-card">
            <span>01</span>
            <h3>3D Models</h3>
            <p>Characters, environments, and 3D assets.</p>
        </a>

        <a href="<?= base_url('portfolio/videos') ?>" class="category-card">
            <span>02</span>
            <h3>Videos</h3>
            <p>Videos of projects</p>
        </a>


    </div>

</section>


<!-- About Preview -->
<section class="about-section" id="about">

    <div class="about-content">
        <p class="eyebrow">A LITTLE ABOUT ME</p>

        <h2>
            Creativity meets
            <span>technology.</span>
        </h2>

        <p>
            I'm passionate about bringing creative ideas
            to life through digital art, 3D modeling,
            animation, and game development.

            This portfolio is a collection of my projects,
            skills, and creative journey.
        </p>

        <a href="<?= base_url('about') ?>" class="btn-secondary">
            More About Me →
        </a>
    </div>

</section>

<?= $this->endSection() ?>
