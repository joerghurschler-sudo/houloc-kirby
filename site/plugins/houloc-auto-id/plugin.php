<?php

/**
 * Houloc Auto-ID Plugin
 * Generates ID slug from title for archive entries on page update.
 */

load([
    'HoulocAutoId' => 'index.php'
], __DIR__);

return [
    'houlocAutoId' => new HoulocAutoId()
];