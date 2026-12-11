# Dein Reifen Profi – Website

Statische Website (Astro + Tailwind CSS), gehostet bei NameHero (cPanel).

## Lokal starten

```bash
npm install      # einmalig
npm run dev      # http://localhost:4321
```

## Firmendaten ändern

Telefon, Öffnungszeiten, Radius usw. stehen zentral in `src/data/site.ts`.

Kundenstimmen kommen in `testimonials` in `src/data/site.ts` — solange leer, ist der Bereich live ausgeblendet.

## Formulare

Alle Formulare schicken an `public/anfrage.php`, das die Anfrage per E-Mail an info@deinreifenprofi.de sendet
und auf `/danke/` weiterleitet. PHP läuft nur auf dem Server (NameHero) — lokal mit `npm run dev` gibt das
Absenden einen Fehler, das ist normal.

## Seiten

`/` Startseite · `/angebot/` · `/kontakt/` · `/altreifen-abholen/` (Landingpage für Werbung, ohne Navigation)
· `/danke/` · `/impressum/` · `/datenschutz/`

## Veröffentlichen

1. `npm run build` → erzeugt den Ordner `dist/`
2. Inhalt von `dist/` (inkl. `.htaccess`) per FTP oder cPanel-Dateimanager nach `public_html/` hochladen
   (vorher die alte WordPress-Installation sichern!)

## Struktur

- `src/data/site.ts` – Firmendaten, Navigation, WhatsApp-Link
- `src/styles/global.css` – Farben, Schriften, Buttons, Bausteine
- `src/layouts/BaseLayout.astro` – Grundgerüst jeder Seite
- `src/components/` – Header, Footer, Logo, Icons, mobile Aktionsleiste
- `src/pages/` – eine Datei pro Seite
