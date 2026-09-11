<?php
/**
 * Archiver confirmation page template.
 * Shown when accessing /houloc/archiver — lets user pick type and confirm.
 */
?><?php snippet('header') ?>
<div class="page-wrapper">
    <header id="box-top" class="shape">
        <h1>Archiver l'événement</h1>
    </header>

    <section id="box-mid" class="shape">
        <?php if ($page->error()->value()): ?>
            <p style="color:red"><?= $page->error()->value() ?></p>
            <p><a href="<?= $site->url() ?>/panel/pages/home">← Retour au Panel</a></p>
        <?php else: ?>
            <div style="background:#f5f2ed;padding:2rem;border-radius:8px;max-width:600px">
                <h2><?= esc($page->eventTitle()->value()) ?></h2>
                <?php if ($page->eventDate()->value()): ?>
                    <p><?= date('d/m/Y', strtotime($page->eventDate()->value())) ?></p>
                <?php endif ?>
                <?php if ($page->eventImage()->value()): ?>
                    <img src="<?= $page->eventImage()->value() ?>" style="max-height:120px;margin:1rem 0">
                <?php endif ?>
                <?php if ($page->eventText()->value()): ?>
                    <p style="margin-top:1rem;font-style:italic"><?= nl2br(esc(substr($page->eventText()->value(), 0, 200))) ?>...</p>
                <?php endif ?>

                <hr style="margin:2rem 0">

                <p>Type d'archive :</p>
                <form method="POST" action="http://localhost/plainkit/houloc-archiver-submit.php">
                    <input type="hidden" name="type" id="archiver-type" value="<?= $page->type()->value() ?>">

                    <div style="display:flex;gap:1rem;margin:1rem 0">
                        <label style="cursor:pointer">
                            <input type="radio" name="typeUI" value="expositions" <?= $page->type()->value() === 'expositions' ? 'checked' : '' ?> onchange="document.getElementById('archiver-type').value=this.value">
                            Expositions
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="typeUI" value="performances" <?= $page->type()->value() === 'performances' ? 'checked' : '' ?> onchange="document.getElementById('archiver-type').value=this.value">
                            Performances
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="typeUI" value="vhs" <?= $page->type()->value() === 'vhs' ? 'checked' : '' ?> onchange="document.getElementById('archiver-type').value=this.value">
                            VHS
                        </label>
                    </div>

                    <button type="submit" style="background:#8a7c68;color:#fafafa;border:none;padding:0.75rem 2rem;border-radius:4px;cursor:pointer;font-size:1rem">
                        Confirmer l'archivage
                    </button>
                    <a href="<?= $site->url() ?>/panel/pages/home" style="margin-left:1rem;color:#8a7c68">Annuler</a>
                </form>
            </div>
        <?php endif ?>
    </section>
</div>
<?php snippet('footer') ?>