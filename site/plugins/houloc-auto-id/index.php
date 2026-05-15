<?php

use Kirby\Cms\Page;

class HoulocAutoId
{
    protected $updating = false;

    public function __construct()
    {
        $kirby = kirby();
        $kirby->on('page.update:after', [$this, 'onPageUpdateAfter']);
    }

    public function onPageUpdateAfter(Page $newPage, Page $oldPage)
    {
        // Only act on archives page
        if ($newPage->intendedTemplate()->name() !== 'archives') {
            return;
        }

        // Prevent re-triggering during our own update
        if ($this->updating) {
            return;
        }

        foreach (['expositions', 'performances', 'vhs'] as $section) {
            $structure = $newPage->{$section}()->toStructure();
            $updated = false;

            foreach ($structure as $entry) {
                $idField = $entry->id();
                $titleField = $entry->title();

                $idValue = is_object($idField) ? $idField->value() : $idField;
                $titleValue = is_object($titleField) ? $titleField->value() : $titleField;

                $expectedId = $this->slugify($titleValue);
                if (!empty($titleValue) && ($idValue !== $expectedId)) {
                    $entry->update(['id' => $expectedId]);
                    $updated = true;
                }
            }
        }
    }

    protected function slugify(string $text): string
    {
        // Remove special chars, keep letters/numbers/spaces
        $text = preg_replace('/[^a-zA-Z0-9\s-]/', '', $text);
        // Lowercase
        $text = strtolower($text);
        // Trim
        $text = trim($text);
        // Replace spaces with underscores
        $text = preg_replace('/\s+/', '_', $text);
        // Remove duplicate underscores
        $text = preg_replace('/_+/', '_', $text);
        // Trim underscores from ends
        $text = trim($text, '_');

        return $text;
    }
}