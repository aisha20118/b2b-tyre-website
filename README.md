# B2B Tyre Collection Website

The marketing website and quote-request funnel for a German used-tyre collection business. The site serves garages and car dealerships. I designed it in Figma and built it with Astro and Tailwind CSS. All site content is in German.

## Screenshots

| Homepage | Quote flow |
|---|---|
| ![Homepage](screenshots/home.png) | ![Quote flow with tyre count selected](screenshots/quote.png) |

| Mobile | Ad landing page |
|---|---|
| ![Mobile view](screenshots/mobile.png) | ![Ad landing page](screenshots/landing.png) |

## Highlights

- **Interactive quote flow** (`/angebot/`): customers pick the number of tyres and options using custom picker components, then send a request.
- **Ad landing page** (`/altreifen-abholen/`): a page with no navigation, built to turn paid-ad visitors into enquiries.
- **Mobile-first**, with a sticky mobile action bar for one-tap calling and WhatsApp.
- **GDPR-compliant cookie consent**. The embedded map only loads after the visitor agrees.
- **Fast static build**: no CMS, self-hosted fonts and an auto-generated sitemap.
- **Single source of truth**: company details, opening hours and navigation all live in `src/data/site.ts`.
- A lightweight PHP form handler sends enquiries by email on shared hosting.

## Tech stack

Astro 5 · Tailwind CSS 4 · TypeScript · PHP (form handler) · Figma (design)

## Structure

```
src/
├── components/   Header, Footer, AmountPicker, CookieConsent, ConsentMap, MobileActionBar …
├── data/site.ts  Company details and navigation
├── layouts/      Base page layout
├── pages/        One file per page
└── styles/       Global styles and design tokens
public/
└── anfrage.php   Form handler
```

## Running it locally

```bash
npm install
npm run dev     # http://localhost:4321
npm run build   # outputs static files to dist/
```

A German-language handover guide for the business owner is in [README.de.md](README.de.md).
