# Houloc Kirby — Verser aux Archives Stand

## Letzter Stand: 13. Juni 2026, 21:22

### Was funktioniert
- Route `panel/verser-aux-archives` ist registriert (houloc-archive-event Plugin)
- GET → zeigt Preview-Tabelle + 3 Radio-Buttons (Expositions / Performances / VHS)
- POST → erstellt neue Page unter expositions/vhs/performances, Redirect zur Edit-Page
- Button im Panel Home (home.yml) → öffnet `/panel/verser-aux-archives` in neuem Tab

### Aktuelles Problem
- `/panel/verser-aux-archives` gibt 302 → `/panel/login` zurück
- Grund: Panel-Routen brauchen Auth (eingeloggter User)
- **Apache wurde neu gestartet** (OPcache geleert, keine ParseErrors mehr im Log)
- Keine frischen ParseErrors nach Restart (21:22)

### Archiver-Template (archiver.php)
- Existiert in `site/templates/archiver.php`
- Evtl. überflüssig wenn houloc-archive-event-plugin die Route selbst handled

###待解决 (ToDo)
- [ ] Im Browser testen: erst `/panel` einloggen, dann `/panel/verser-aux-archives`
- [ ] Falls Route nach Login immer noch 302 → Login-Destination prüfen
- [ ] Eventuell houloc-archiver Plugin (alt) vs houloc-archive-event (neu) klären

### Plugin-Stand
```
site/plugins/
  houloc-archive-event/   ← aktives Plugin (Route + Page-Erstellung)
  houloc-auto-id/          ← auto UUID
  houloc-image-converter/  ← Bildkonverter
```

### Route-Definition (houloc-archive-event/index.php, Zeile 346)
```php
'pattern' => 'panel/verser-aux-archives',
'method'  => 'GET',
'action'  => function () {
    return Response::html(HoulocArchiveEvent::renderPage(null));
},
```

### Test-Ablauf
1. http://localhost/plainkit/panel → als Panel-User einloggen
2. http://localhost/plainkit/panel/verser-aux-archives → öffnen
3. Erwartet: Preview-Tabelle + Radio-Buttons + "Créer la page d'archive" Button
