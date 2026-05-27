<?php $site = site(); $kirby = kirby(); ?>
<script src="<?= $site->url() ?>/media/script.js?v=<?= filemtime($kirby->root('index') . '/media/script.js') ?>"></script>
</body>
</html>
