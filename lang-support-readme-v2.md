# Laravel Mehrsprachigkeit (Localization) – Schritt-für-Schritt Anleitung

Diese Anleitung beschreibt den kompletten Ablauf, um eine bestehende Laravel-Anwendung (Basissprache Englisch) um weitere Sprachen (z. B. Deutsch) zu erweitern.

---

## 1. Basis-Konfiguration & `lang`-Ordner erstellen

1. Prüfe in der `.env`-Datei die Standard- und Ersatzsprache (Fallback):
   ```env
   APP_LOCALE=en
   APP_FALLBACK_LOCALE=en
   ```
   *(Hinweis: `APP_FALLBACK_LOCALE` ist die Ersatzsprache, falls in einer gewählten Sprache einmal eine Übersetzung fehlt.)*

2. Veröffentliche den `lang`-Ordner im Hauptverzeichnis des Projekts:
   ```bash
   php artisan lang:publish
   ```

---

## 2. Hilfspakete installieren

### A) Offizielle Laravel-Systemübersetzungen (Validierung, Auth, Passwörter)
Damit Fehlermeldungen wie *"The title field is required."* automatisch übersetzt werden:
```bash
composer require laravel-lang/common
php artisan lang:add de
```
*(Optional: In `lang/de/validation.php` ganz unten unter `'attributes'` die deutschen Namen für Datenbankfelder eintragen, z. B. `'title' => 'Titel'`.)*

### B) Automatischer Text-Exporter (für eigene Texte)
Damit englische Texte nicht manuell aus allen Dateien herausgesucht werden müssen:
```bash
composer require kkomelin/laravel-translatable-string-exporter --dev
```

---

## 3. Texte im eigenen Code markieren

Alle eigenen Texte in **Blade-Views** und **Controllern** müssen mit der Funktion `__('...')` umschlossen werden:

* **In Blade-Templates (`resources/views/...`):**
  ```blade
  <h1>{{ __('My Todo List') }}</h1>
  <button>{{ __('Add Task') }}</button>
  ```

* **In Controllern (`app/Http/Controllers/...`) für Flash Messages:**
  ```php
  return redirect()->route('todos.index')
      ->with('success', __('Task created successfully!'));
  ```

* **Mit dynamischen Platzhaltern:**
  ```php
  __('Task ":title" was deleted!', ['title' => $todo->title])
  ```

---

## 4. Übersetzungsdatei generieren & übersetzen

1. Scanne das gesamte Projekt nach `__('...')`-Aufrufen und erzeuge die JSON-Sprachdatei (z. B. für Deutsch):
   ```bash
   php artisan translatable:export de
   ```
   Dadurch entsteht die Datei `lang/de.json`.

2. Öffne `lang/de.json` und übersetze alle Werte auf der **rechten Seite** des Doppelpunkts:
   ```json
   {
       "My Todo List": "Meine Aufgabenliste",
       "Add Task": "Aufgabe hinzufügen",
       "Task created successfully!": "Aufgabe erfolgreich erstellt!",
       "Task ":title" was deleted!": "Aufgabe ":title" wurde gelöscht!"
   }
   ```
   **Wichtig:**
   * Die linke Seite (den englischen Schlüssel) niemals verändern.
   * Platzhalter wie `:title` exakt so in die Übersetzung übernehmen.
   * Nach dem letzten Eintrag darf kein Komma stehen.

---

## 5. Sprachumschalter (Route & Middleware) einrichten

### A) Route zum Wechseln anlegen (`routes/web.php`)
```php
use Illuminate\Support\Facades\Session;

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'de'])) {
        Session::put('locale', $locale);
    }

    return back();
})->name('language.switch');
```

### B) Middleware erstellen
```bash
php artisan make:middleware SetLocale
```
Den Inhalt von `app/Http/Middleware/SetLocale.php` anpassen:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }

        return $next($request);
    }
}
```

### C) Middleware registrieren (`bootstrap/app.php`)
Die neue Middleware in die `web`-Gruppe einhängen:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
        \App\Http\Middleware\SetLocale::class,
    ]);
})
```

---

## 6. Sprachumschalter im Layout einbauen

Füge die Links zum Wechseln der Sprache in dein Blade-Layout ein:
```blade
<div>
    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold underline' : '' }}">
        English
    </a>
    |
    <a href="{{ route('language.switch', 'de') }}" class="{{ app()->getLocale() === 'de' ? 'font-bold underline' : '' }}">
        Deutsch
    </a>
</div>
```

---

## Workflow bei zukünftigen Änderungen & neuen Sprachen

* **Neue Texte hinzugefügt:** Im Code in `__('...')` schreiben -> `php artisan translatable:export de` ausführen -> neue Zeilen in `lang/de.json` übersetzen. (Bestehende Übersetzungen bleiben erhalten.)
* **Weitere Sprache hinzufügen (z. B. Spanisch `es`):**
  1. `php artisan lang:add es` ausführen.
  2. `php artisan translatable:export es` ausführen und `lang/es.json` übersetzen.
  3. `'es'` in der Route (`routes/web.php`) ergänzen und einen Link im Layout hinzufügen.

---

## Troubleshooting: Wenn Validation-Meldungen nicht übersetzt werden

Falls die eigenen Texte wechseln, aber Fehlermeldungen bei Formularen auf Englisch bleiben, liegt es meist an einem dieser drei Punkte:

1. **Cache leeren & Sprachdateien aktualisieren:**
   ```bash
   php artisan optimize:clear
   php artisan lang:update
   ```
   *(Prüfe auch, ob wirklich die Datei `lang/de/validation.php` existiert.)*

2. **Eigene Meldungen im Controller / FormRequest prüfen:**
   Wenn in `$request->validate([...], [...])` ein zweites Array mit eigenen Fehlermeldungen angegeben wurde, überschreibt dieses die deutsche `validation.php`. Entweder diese Texte ebenfalls in `__('...')` verpacken oder das zweite Array entfernen, damit Laravel die Standardübersetzungen nutzt.

3. **Schneller Debug-Test in Blade:**
   Zum Prüfen, ob Sprache und Datei geladen werden, kurz in die View einfügen:
   ```blade
   Aktuelle Sprache: {{ app()->getLocale() }} | Test: {{ __('validation.required') }}
   ```
