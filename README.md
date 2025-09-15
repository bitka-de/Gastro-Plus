
# Gastro Plus

Gastro Plus ist eine moderne Webanwendung auf Basis von [Laravel 12](https://laravel.com/) und [Tailwind CSS](https://tailwindcss.com/), entwickelt für die Gastronomie-Branche. Das Projekt nutzt Vite für das Asset-Building und bietet ein flexibles App-Layout mit Blade-Partials.

## Features

- Laravel 12 Framework
- Tailwind CSS 4 für modernes Design
- Vite für schnelles Frontend-Building
- Blade-Komponenten und Partials (Header, Footer)
- Beispielhafte User-Authentifizierung (anpassbar)
- SQLite als Standard-Datenbank (leicht änderbar)
- Moderne Projektstruktur

## Setup & Installation

1. **Repository klonen**
	```bash
	git clone <REPO-URL>
	cd gastro-plus
	```

2. **Abhängigkeiten installieren**
	```bash
	composer install
	npm install
	```

3. **Umgebungsdatei anlegen & App-Key generieren**
	```bash
	cp .env.example .env
	php artisan key:generate
	```

4. **Datenbank-Migrationen ausführen**
	```bash
	php artisan migrate
	```

5. **Entwicklungsserver & Vite starten**
	```bash
	npm run dev
	php artisan serve
	```

Die App ist dann unter http://localhost:8000 erreichbar.

## Entwicklung

- Views befinden sich in `resources/views`
- Hauptlayout: `resources/views/layouts/app.blade.php`
- Partials: `resources/views/partials/header.blade.php`, `footer.blade.php`
- Routen: `routes/web.php`
- Controller: `app/Http/Controllers`
- User-Modell: `app/Models/User.php`

## Tests

Tests können mit folgendem Befehl ausgeführt werden:

```bash
php artisan test
```

## Lizenz

Die Nutzung, Veränderung oder Weitergabe dieser Software ist nur mit ausdrücklicher schriftlicher Genehmigung des Entwicklers Jan P. Behrens (Bitka.de) gestattet. Siehe [LICENSE](LICENSE).
