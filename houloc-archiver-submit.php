<?php
/**
 * Houloc Archiver - POST handler
 * Called by the archiver form, processes the archive action directly.
 */
require __DIR__ . '/kirby/bootstrap.php';

$kirby = kirby();
$request = $kirby->request();
$data = $request->data();
$type = $data['type'] ?? null;

if (!in_array($type, ['expositions', 'performances', 'vhs'])) {
    echo 'Invalid type';
    exit;
}

$home = $kirby->page('home');
if (!$home) {
    echo 'No home page';
    exit;
}

$eventTitle = trim($home->eventTitle()->value());
if (empty($eventTitle)) {
    $eventTitle = (string) $home->eventTitle();
}
$eventDate = trim($home->eventDate()->value());
if (empty($eventDate)) {
    $eventDate = $home->eventDate()->toDate('Y-m-d');
}
$eventText = trim($home->eventText()->value());
if (empty($eventText)) {
    $eventText = (string) $home->eventText();
}
// Get the uploaded image — files go to page's media folder
$eventImageFile = null;
$files = $home->files()->sortBy('modified', 'desc');
foreach ($files as $f) {
    $ext = strtolower($f->extension());
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $eventImageFile = $f;
        break;
    }
}
$eventImageUrl = $eventImageFile ? $eventImageFile->url() : '';
$eventLieu     = trim($home->eventLieu()->value());
if (empty($eventLieu)) {
    $eventLieu = (string) $home->eventLieu();
}
$eventVernissage = trim($home->eventVernissage()->value());
if (empty($eventVernissage)) {
    $eventVernissage = (string) $home->eventVernissage();
}

if (empty($eventTitle)) {
    echo 'No event title';
    exit;
}

$archivesFile = $kirby->root('content') . '/archives/archives.txt';
$content = file_get_contents($archivesFile);

$id   = preg_replace('/[^a-z0-9]+/', '_', strtolower(trim($eventTitle))) . '_' . substr(md5($eventTitle . time()), 0, 6);
$year = !empty($eventDate) ? date('Y', strtotime($eventDate)) : date('Y');
$info = !empty($eventDate) ? date('d/m/Y', strtotime($eventDate)) : '';
if (!empty($eventVernissage)) {
    $info .= ' — ' . $eventVernissage;
}

$description = '';
if (!empty($eventLieu)) {
    $description = '<b>LIEU :</b> ' . addslashes($eventLieu);
}
if (!empty($eventVernissage)) {
    $description .= '<br><b>VERNISSAGE :</b> ' . addslashes($eventVernissage);
}

$text = addslashes($eventText) ?? '';

$flyer = '';
if ($eventImageFile) {
    // AVIF is in media/img/{basename}.avif
    $base = pathinfo($eventImageFile->filename(), PATHINFO_FILENAME);
    $avifPath = $kirby->root('index') . '/media/img/' . $base . '.avif';
    if (file_exists($avifPath)) {
        $flyer = '/media/img/' . $base . '.avif';
    } else {
        $flyer = '/' . ltrim(str_replace(rtrim($kirby->urls()->index(), '/'), '', $eventImageUrl), '/');
    }
}

$entry = "\n- \n  id: " . $id . "\n  title: \"" . addslashes($eventTitle) . "\"\n  year: \"" . $year . "\"\n  image: [ ]\n  description: \"" . $description . "\"\n  info: \"" . $info . "\"\n  flyer: \"" . $flyer . "\"\n  text: \"" . $text . "\"\n  images: [ ]";

$sectionKey = ucfirst($type);
$sectionPos = strpos($content, "\n" . $sectionKey . ":\n");

// Find the next section header (or end of content) to determine section boundary
$nextSectionPos = false;
$searchRemainder = substr($content, $sectionPos + 1);
foreach (['Expositions', 'Performances', 'Vhs', 'Years'] as $nextSection) {
    if ($nextSection === $sectionKey) continue;
    $pos = strpos($searchRemainder, "\n" . $nextSection . ":\n");
    if ($pos !== false) {
        $candidate = $sectionPos + 1 + $pos;
        if ($nextSectionPos === false || $candidate < $nextSectionPos) {
            $nextSectionPos = $candidate;
        }
    }
}

// Only search for last entry WITHIN this section's boundaries
$sectionEnd = $nextSectionPos !== false ? $nextSectionPos : strlen($content);
$sectionContent = substr($content, $sectionPos, $sectionEnd - $sectionPos);
$lastDashPos = strrpos($sectionContent, "\n- ");

// If no entry found in section, insert at section start + header
if ($lastDashPos === false) {
    $lastDashPos = -1;
}

$insertAt = $sectionPos + $lastDashPos;

if ($insertAt <= $sectionPos) {
    // No entries in section yet — insert right after section header
    $insertAt = $sectionPos + strlen("\n" . $sectionKey . ":\n");
}

$newContent = substr($content, 0, $insertAt) . $entry . substr($content, $insertAt);

// Clear event fields in home.txt
$homeFile = $kirby->root('content') . '/home/home.txt';
$homeContent = file_get_contents($homeFile);

$lines = explode("\n", $homeContent);
$out = [];
$skipUntil = null;

foreach ($lines as $line) {
    if ($skipUntil !== null) {
        if (trim($line) === $skipUntil) {
            $skipUntil = null;
        }
        continue;
    }

    $isFieldHeader = preg_match('/^(Event[A-Za-z]+|Showeventbox):/', $line, $m);
    if ($isFieldHeader) {
        $field = $m[1];
        if ($field === 'Showeventbox') {
            $out[] = 'Showeventbox: false';
        } else {
            $out[] = $field . ':';
            $skipUntil = '----';
        }
        continue;
    }
    $out[] = $line;
}

$newHomeContent = implode("\n", $out);

file_put_contents($archivesFile, $newContent);
file_put_contents($homeFile, $newHomeContent);

$kirby->cache('pages')->flush();

// Redirect to home page
header('Location: ' . $kirby->page('home')->url());
exit;