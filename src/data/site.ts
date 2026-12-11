// Zentrale Firmendaten — hier ändern, dann überall auf der Website aktuell.
export const site = {
  name: 'Dein Reifen Profi',
  company: 'Reifenhaus Westerburg UG',
  phone: '+49 162 4055572',
  phoneHref: 'tel:+491624055572',
  whatsappNumber: '491624055572',
  email: 'info@deinreifenprofi.de',
  street: 'Langenhahner Str. 40',
  zipCity: '56457 Westerburg',
  hours: 'Mo–Fr, 9–17 Uhr',
  radiusKm: 200,
  privateMinTyres: 200,
  announcement: 'Bald ist Reifenwechsel-Saison – jetzt vor dem Ansturm Platz schaffen.',

  // Für das Impressum (übernommen von der alten WordPress-Seite)
  managingDirector: 'Nadeem Hussain Shah',
  register: 'Amtsgericht Montabaur, HRB 27715',
  vatId: 'DE341309903',

  // Anzeige als Sammler/Beförderer (§ 53 KrWG) — leer = Karte unter „Nachweise“ ist live ausgeblendet
  collectorRegistration: '',

  // Meta Pixel — leer lassen, solange es keinen gibt. Lädt nur nach Cookie-Einwilligung.
  metaPixelId: '',
};

export function whatsappLink(text = 'Hallo, ich habe Altreifen zur Entsorgung.') {
  return `https://wa.me/${site.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export const nav = [
  { label: 'Startseite', href: '/' },
  { label: 'Leistungen', href: '/#leistungen' },
  { label: 'Über uns', href: '/#ueber-uns' },
  { label: "So funktioniert's", href: '/#so-funktionierts' },
  { label: 'Kontakt', href: '/kontakt/' },
];

// Mengen-Kacheln (Startseite, Angebot, Landingpage)
export const amounts = [
  { value: '100', label: '100' },
  { value: '200', label: '200' },
  { value: '500', label: '500' },
  { value: '1000', label: '1.000' },
  { value: '2000+', label: '2.000+' },
];

// Kundenstimmen — nur mit Erlaubnis eintragen. Solange leer, ist der Bereich auf der Live-Seite ausgeblendet.
export const testimonials: { quote: string; name: string }[] = [];
