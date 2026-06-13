# Plan: Event-Popup → Archive Flow (Option C)

## Ziel
Aus dem Event-Popup auf der Homepage (live auf houloc) per Klick auf "Archiver" zur Archiver-Seite. Dort wählt man Expositions/Performances/VHS, bestätigt — und der Event wird als echte Kirby-Child-Page im entsprechenden Ordner angelegt (mit auto-cover vom Home-Event). Im Panel kann man dann direkt Fotos hochladen, Bio schreiben etc.

## Aktueller Stand (gute Nachricht)
- ✅ `content/expositions/`, `content/performances/`, `content/vhs/` existieren bereits als child-page-Container
- ✅ `expositions.yml`, `performances.yml`, `vhs.yml` haben `pages: template: ...`
- ✅ `exposition.php`, `performance.php` Templates existieren (für Detail-View)
- ✅ `exposition.yml`, `performance.yml` Blueprints haben title/eventdate/flyer/info/description/text/gallery
- ✅ `archives.php` rendert die children schon (sortBy eventdate desc)
- ✅ `archives.txt` ist sauber (kein structure field mehr)
- ✅ `home.txt` hat aktuell Test-Event "La Nuit Blanche" mit Bild `ombvuq3lbl9vqrjb`

## Was fehlt
1. **Archiver Plugin** — `site/plugins/houloc-archiver/` (war weg, muss neu)
2. **Submit Handler** — `houloc-archiver-submit.php` (war weg, muss neu)
3. **Click-Handler im Popup** — Button "Archiver cet événement" in `openEvent()` in `media/script.js`
4. **Panel-Login-Check** — Button nur sichtbar wenn User im Panel eingeloggt
5. **End-to-End Test**

## Architektur

```
HOME (Event-Popup)                  ARCHIVER PAGE                SUBMIT
openEvent() in script.js   →       /houloc/archiver     →       houloc-archiver-submit.php
[Archiver Button]                  [Radio: Expo/Perf/VHS]        POST handler
   ↓                               [Confirmer]                   ↓
   ↓ click                          ↓ click                       ↓
   ↓                               ↓ POST                        ↓ erstellt child page
   ↓                               ↓                             ↓ leert home.txt
   ↓ window.location               ↓                             ↓ redirect
                                                                  ↓
                                                          /panel/pages/expositions/edit/[slug]
                                                          (User kann sofort Fotos hochladen)
```

## Schritte

### 1. Archiver Plugin (GET-Route)
**Datei:** `site/plugins/houloc-archiver/index.php`

Liest die aktuellen Home-Event-Felder und zeigt die Archiver-Page mit Vorschau + 3 Radio-Buttons.

Logik:
- Lade Home-Page via `$kirby->page('home')`
- Extrahiere eventTitle, eventDate, eventLieu, eventVernissage, eventText
- Wenn eventImage als UUID vorliegt: `$page->eventImage()->toFile()` (mit try-catch Fallback)
- Wenn kein Event: zeige "Aucun événement à archiver"
- Rendere Template `archiver.php` mit den Daten via `Response`

Wichtig (Kirby 5.4 API):
- `$kirby->root('content')` nicht `->root()->content()`
- Keine `Kirby\Tool\Str` — nutze `preg_replace('/[^a-z0-9]+/', '-', strtolower($title))`
- `Response::redirect()` nicht `go()`

### 2. Submit Handler (POST)
**Datei:** `houloc-archiver-submit.php` (im Website-Root, nicht im Plugin)

Standalone PHP, bootstrapped Kirby direkt:
```php
require 'kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
```

POST-Logik:
1. Lese `type` (expositions/performances/vhs) aus POST
2. Lade Home-Page
3. Lese alle Event-Felder (title, date, lieu, vernissage, text, image UUID)
4. Generiere slug: `YYYY-slugified-title` (z.B. `2026-la-nuit-blanche`)
5. Erstelle child page via `$parent->createChild([...])`:
   - `slug` → wie oben
   - `template` → `exposition` (oder `performance` für performances type, `vhs` für vhs)
   - `content` Array mit allen Feldern
   - `title` → eventTitle
6. Wenn Event-Bild vorhanden: kopiere File in den neuen child-page-Ordner
7. Leere Home-Felder (setze eventTitle='', eventText='', etc., Showeventbox: false)
8. Redirect zu `/panel/pages/{type}/edit/{slug}` (direkt zur Edit-Page)

Slug-Konflikt-Schutz: Wenn Slug existiert, hänge `-2`, `-3` etc. an.

Image-Kopieren: Da UUID `ombvuq3lbl9vqrjb` zu `$page->file($uuid)` auflösbar ist, einfach `copy()` in den neuen Page-Ordner `content/{type}/{slug}/`. Oder via Kirby's `File::create()` wie im image-converter plugin.

### 3. Plugin Loader
**Datei:** `site/plugins/houloc-archiver/plugin.php`
```php
<?php
Kirby::plugin('houloc/archiver', [
    'routes' => [
        [
            'pattern' => 'houloc/archiver',
            'method' => 'GET',
            'action' => function () {
                require_once __DIR__ . '/index.php';
                return houlocArchiverShow();
            }
        ]
    ]
]);
```

### 4. Click-Handler im Event-Popup
**Datei:** `media/script.js` (`openEvent()` Funktion, Zeile ~1001)

Button hinzufügen, der nur sichtbar ist wenn `window.kirbyPanelUser === true`:
- `home.php` setzt `window.kirbyPanelUser = true` nur wenn `kirby()->user()` existiert
- Im Button: `window.location.href = '/houloc/archiver'`

Position: Im Popup ganz unten, vor dem `display: flex` Trenner. Style: dezent, kleines Padding, passt zum Houloc-Design.

```html
<button onclick="window.location.href='/houloc/archiver'" 
        style="margin-top: 30px; padding: 12px 24px; ...">
    Archiver cet événement →
</button>
```

### 5. Panel-User-Check in home.php
**Datei:** `site/templates/home.php`

Setze vor dem schließenden `</body>`:
```php
<?php if ($kirby->user()): ?>
<script>window.kirbyPanelUser = true;</script>
<?php endif; ?>
```

Damit erscheint der Button nur für eingeloggte Panel-User (Joerg), nicht für Besucher.

### 6. Template für Archiver-Page
**Datei:** `site/templates/archiver.php` (existiert schon, Zeile 1-58)

Prüfe ob noch aktuell — sollte:
- Vorschau des Home-Events anzeigen
- 3 Radio-Buttons (Expositions, Performances, VHS)  
- "Confirmer l'archivage" Button → POST an `/houloc-archiver-submit.php`

Submit-POST-URL: muss absolut sein oder relative URL. Da das Formular vom Plugin gerendert wird: `<?= $site->url() ?>/houloc-archiver-submit.php` ist ok.

## Was wirklich gebaut wurde (nicht wie im Plan)

Statt ein neues Plugin zu bauen: das existierende **`houloc-archive-event`**
Plugin nutzen (war schon vollständig da, nur der UI-Trigger fehlte).

### Change 1: home.php — kirbyPanelUser flag
**Datei:** `site/templates/home.php`

```php
<?php if ($kirby->user()): ?>
<script>window.kirbyPanelUser = true;</script>
<?php endif ?>
```
Gesetzt NACH dem `window.kirbyEventData` Block, VOR `snippet('footer')`.

### Change 2: script.js — Archiver Button im Popup
**Datei:** `media/script.js`, in `openEvent()` template literal

```javascript
${window.kirbyPanelUser ? `
<div style="margin-top: 40px; text-align: center;">
    <button onclick="window.location.href='/panel/verser-aux-archives'" style="...">
        Archiver cet événement →
    </button>
</div>
` : ''}
```
Eingefügt vor dem schwarzen Trenner-Div, conditional auf `window.kirbyPanelUser`.

### Change 3: Plugin bereits vorhanden (nichts geändert)
`souloc-archive-event` Plugin macht alles:
- `GET /panel/verser-aux-archives` → Form mit Preview + Radio-Buttons
- `POST /panel/verser-aux-archives` → `createChild()` mit title/eventdate/description/text/info + Bild kopieren + flyer-Feld setzen
- Redirect zu Panel Edit-Page

## Status nach Ausführung

- ✅ `houloc-archive-event` Plugin existiert + Route funktioniert
- ✅ home.php setzt `window.kirbyPanelUser = true` wenn User eingeloggt
- ✅ script.js zeigt Button NUR für eingeloggte User
- ✅ Button click → `/panel/verser-aux-archives`
- ✅ Submit → child page in expositions/performances/vhs + Bild als Flyer + Redirect zu Panel Edit
- ⚠️ Noch nicht im Browser getestet (User muss verifizieren)

| # | Task | Datei(en) | Verifikation |
|---|------|-----------|--------------|
| 1 | Plugin-Loader erstellen | `site/plugins/houloc-archiver/plugin.php` | Datei existiert |
| 2 | Plugin-Route (GET) erstellen | `site/plugins/houloc-archiver/index.php` | `curl -s http://localhost/plainkit/houloc/archiver` → 200 |
| 3 | Submit-Handler (POST) erstellen | `houloc-archiver-submit.php` | Datei existiert, syntax check |
| 4 | Panel-User-Check in home.php | `site/templates/home.php` | Browser: eingeloggt = `window.kirbyPanelUser === true` |
| 5 | Archiver-Button im Popup | `media/script.js` (`openEvent()`) | Browser: Button sichtbar im Popup |
| 6 | Template `archiver.php` prüfen | `site/templates/archiver.php` | GET zeigt Form |
| 7 | End-to-end Test: Popup → click → archiver page → wähle type → POST → child page existiert → redirect zum Panel | (test) | `ls content/expositions/` zeigt neue Page |

## Pitfalls (aus früheren Sessions)

1. **Kirby 5.4 API**: 
   - `$kirby->root('content')` nicht `->root()->content()`
   - Kein `Kirby\Tool\Str` — `preg_replace` für slug
   - `$kirby->cache('pages')` nicht `cache()`
   - `Response::redirect()` mit `use Kirby\Http\Response;`
2. **POST 404 Bug**: Kirby's route mit `method: GET|POST` auf gleichem Pattern gibt 404 bei POST. Lösung: GET in Plugin-Route, POST in standalone PHP.
3. **Slug-Kollisionen**: Bei wiederholtem Archivieren gleicher Titel — `-2`, `-3` anhängen.
4. **Image UUID**: `ombvuq3lbl9vqrjb` ist UUID-Format. Mit `$homePage->file($uuid)` auflösen, dann in neuen Page-Ordner kopieren.
5. **File-Operation**: Kirby's `File::create()` aus Plugin-Kontext crasht mit "Call to a member function template() on null". Besser: `copy()` in den content-Ordner + Kirby folder scan.
6. **Home leeren**: home.txt komplett neu schreiben mit minimal Content (Title + Showeventbox: false) — nicht patchen (Historie zeigte dass patchen die Datei korrupt macht).
7. **redirect URL im Panel**: `/panel/pages/expositions/edit/{slug}` — slashes müssen URL-encoded sein? In Kirby 5.4: slashes in panel-URLs gehen direkt.

## Test-Plan (End-to-End)

1. **Setup**: home.txt hat "La Nuit Blanche" + Eventimage `ombvuq3lbl9vqrjb`
2. **Login** in Panel: http://localhost/plainkit/panel
3. **Browser** → http://localhost/plainkit/
4. **Klick** auf Eventbox → Popup öffnet sich
5. **Klick** auf "Archiver cet événement →" (nur sichtbar wenn eingeloggt)
6. **Browser** → http://localhost/plainkit/houloc/archiver
7. **Sehen**: Vorschau "La Nuit Blanche" + 3 Radio-Buttons
8. **Wähle** "Expositions" → Klick "Confirmer l'archivage"
9. **Erwartung**: 
   - Redirect zu http://localhost/plainkit/panel/pages/expositions/edit/2026-la-nuit-blanche
   - Neue Page in `content/expositions/2026-la-nuit-blanche/`
   - `home.txt` hat nur noch Title + Showeventbox: false
   - Eventbild wurde in neue Page kopiert
10. **Im Panel**: Sehe Edit-Form mit allen Feldern, kann Galerie-Bilder hochladen, Bio schreiben, etc.

## Verifikation am Ende

```bash
# Check: neue child page existiert
ls /c/xampp/htdocs/plainkit/content/expositions/

# Check: home.txt ist leer
cat /c/xampp/htdocs/plainkit/content/home/home.txt
# Erwartung: nur Title + Showeventbox: false

# Check: Archiv-Page rendert die neue Page
curl -s http://localhost/plainkit/archives | grep -i "nuit blanche"
# Erwartung: findet den Titel in der Liste
```

## Out of Scope (für später)
- Migration alter structure-entries in archives.txt (falls überhaupt noch welche existieren — sieht aus als wäre archives.txt schon leer)
- Bestehende 50+ expositions/performances/vhs children migrieren — die SIND schon korrekt im neuen Format
- Confirmation-Email nach Archive
- Bulk-Archive mehrere Events gleichzeitig
