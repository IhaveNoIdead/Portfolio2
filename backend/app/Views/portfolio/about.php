<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="about-page">

    <p class="eyebrow">GET TO KNOW ME</p>

    <h1>About Me</h1>

    <div class="about-page-content">

        <div class="about-profile">
            <img
                src="<?= base_url('assets/thumbnails/dennis-lagumen.jpg') ?>"
                alt="Dennis A. Lagumen, Jr."
                class="profile-image"
            >
        </div>

        <div class="about-description">

            <h2>Hello, I'm <span>Dennis A. Lagumen, Jr.</span></h2>

            <p>
                I am an Information Technology student with a concentration in Animation and Game Development.
                Inspired by special effects artists such as Corridor Crew I have investigated and developed my
                knowledge of 2D animation, 3D modelling, coding and games. I am an active person and understand
                new information most effectively when it can be applied. Good communication, organization and
                attention to detail are all key skills to me in order to ensure that people are all on the same page and
                can work together efficiently. In my spare time I love to play games, watch films and listen to music. I
                aim to become a competent and trustworthy Information Technology practitioner. I wish to
                continually further my experience and develop a satisfying career which provides me with both
                personal satisfaction and progression as well as long term financial stability.

            </p>

            <p>
                I enjoy exploring creative ideas, developing
                interactive projects, and continuously improving
                my technical and artistic skills.
            </p>

            <h3>Software & Tools</h3>

            <div class="skills-list">
                <span>Unity,</span>
                <span>Maya,</span>
                <span>Photoshop,</span>
                <span>Visual Studio,</span>
                <span>Video Editor,</span>
                <span>3D Modeling,</span>
                <span>3D Animation</span>
            </div>

        </div>

    </div>

</section>

<?= $this->endSection() ?>
