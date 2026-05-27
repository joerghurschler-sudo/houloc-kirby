<?php snippet('header') ?>
<div class="page-wrapper" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
    <div class="shape" style="max-width: 40rem; border-radius: 5rem 4rem 8rem 3rem;">
        <h1 style="font-size: clamp(6rem, 15vw, 10rem); color: var(--blue-bg); margin-bottom: 0;">404</h1>
        <h2 style="font-size: clamp(1.5rem, 4vw, 2.5rem); text-transform: uppercase; margin-top: 0; margin-bottom: 1.5rem;"><?= $page->title() ?></h2>
        <p style="font-size: 1.2rem; max-width: 30rem; margin: 0 auto 2rem;"><?= $page->text() ?></p>
        <a href="<?= $site->url() ?>" style="display: inline-block; background: var(--blue-bg); color: white; padding: 1rem 2.5rem; border-radius: 3rem; text-decoration: none; font-weight: 800; text-transform: uppercase; font-size: 1.1rem; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Retour à l'accueil</a>
    </div>
</div>
<?php snippet('footer') ?>