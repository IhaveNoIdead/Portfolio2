<header class="site-header">
    <nav class="navbar">

        <a href="<?= base_url('/') ?>" class="logo">
            MY PORTFOLIO<span>.</span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span>
            <span></span>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?= base_url('/') ?>">Home</a></li>
            <li><a href="<?= base_url('portfolio/models') ?>">My Work</a></li>
            <li><a href="<?= base_url('about') ?>">About</a></li>
            <li><a href="<?= base_url('contact') ?>">Contact</a></li>
        </ul>

    </nav>
</header>
