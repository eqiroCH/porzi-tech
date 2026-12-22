/**
 * Turns the site's texts and pictures into the content the theme creates in WordPress.
 * "@media:x" and "@page:x" are replaced with real IDs on the server (inc/installer.php).
 */
import { content } from '../src/lib/content.ts'
import { clips, contact, pictures, references, torchCad } from '../src/lib/site.ts'

const kebab = (s) => s.replace(/[A-Z]/g, (c) => '-' + c.toLowerCase())
const paths = {
  home: ['', 'en'], automation: ['automation', 'automation'], anlagenservice: ['anlagenservice', 'plant-service'], schweisstechnik: ['schweisstechnik', 'welding-technology'],
  about: ['ueber-uns', 'about'], contact: ['kontakt', 'contact'], impressum: ['impressum', 'legal-notice'], datenschutz: ['datenschutz', 'privacy-policy'],
}

/* ── Interface words ── */
export const strings = Object.fromEntries(Object.entries(content).map(([lang, c]) => [lang, {
  ui: c.ui, footer: c.footer, notFound: c.notFound,
  status: {
    open: c.status.open('{t}'), closingSoon: c.status.closingSoon('{m}'), lunch: c.status.lunch('{t}'),
    laterToday: c.status.laterToday('{t}'), tomorrow: c.status.tomorrow('{t}'), onDay: c.status.onDay('{d}', '{t}'), days: c.status.days,
  },
}]))

/* ── Media ── */
const media = []
for (const [key, p] of Object.entries(pictures)) media.push({ key: kebab(key), file: p.src.slice(1), title: content.de.alts[key], alt: content.de.alts[key] })
for (const [key, v] of Object.entries(clips)) {
  const title = content.de.clipAlts[key].replace(/^Video: /, '')
  media.push({ key: kebab(key) + '-mp4', file: v.mp4.slice(1), title })
  media.push({ key: kebab(key) + '-webm', file: v.webm.slice(1), title: title + ' (WebM)' })
  media.push({ key: kebab(key) + '-poster', file: v.poster.slice(1), title: title + ' (Standbild)' })
}
media.push({ key: 'cad', file: torchCad.src.slice(1), title: 'CAD-Zeichnung TIG-Engspaltschweissbrenner', alt: content.de.alts.engspaltbrenner })
media.push({ key: 'portrait', file: 'media/fabio-porzi.webp', title: 'Fabio Porzi', alt: 'Fabio Porzi' })
for (const r of references) media.push({ key: 'logo-' + r.name.toLowerCase().replace(/[^a-z]+/g, '-'), file: r.src.slice(1), title: 'Logo ' + r.name, alt: r.name, w: r.w, h: r.h })
media.push({ key: 'agb', file: 'agb-porzi-tech.pdf', title: 'AGB Porzi Tech GmbH' })

const pct = (f = '50% 50%') => { const [x, y] = f.split(' ').map((v) => parseFloat(v) / 100); return { x, y } }
const img = (c, key) => ({ id: '@media:' + kebab(key), alt: c.alts[key], ...pct(pictures[key].focus) })
const clip = (c, key) => ({ mp4: `@media:${kebab(key)}-mp4`, webm: `@media:${kebab(key)}-webm`, poster: `@media:${kebab(key)}-poster`, alt: c.clipAlts[key] })
const block = (name, attrs = {}) => ({ name: 'pt/' + name, attrs })
const shared = (key) => ({ name: 'core/block', attrs: { ref: '@pattern:' + key } })
const tile = (c, it) => (it.clip ? { clip: clip(c, it.clip) } : { image: img(c, it.pic) })

/* ── Legal pages as ordinary text blocks ── */
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
const h2 = (t) => ({ html: `<!-- wp:heading -->\n<h2 class="wp-block-heading">${esc(t)}</h2>\n<!-- /wp:heading -->` })
const p = (html) => ({ html: `<!-- wp:paragraph -->\n<p>${html}</p>\n<!-- /wp:paragraph -->` })
const tel = `<a href="${contact.phoneHref}">${contact.phone}</a>`
const mail = `<a href="${contact.emailHref}">${contact.email}</a>`
const address = `${contact.company}<br>${contact.street}<br>${contact.city}`
const google = (label) => `<a href="https://policies.google.com/privacy" target="_blank" rel="noreferrer noopener">${label}</a>`

const legal = {
  impressum: {
    de: { title: 'Impressum', overline: 'Impressum', meta: ['Impressum | Porzi Tech GmbH', 'Impressum der Porzi Tech GmbH, Churerstrasse 160A, 8808 Pfäffikon SZ.'], blocks: [
      h2('Angaben gemäss Art. 3 UWG'), p(address + '<br>Schweiz / Switzerland'),
      h2('Vertreten durch'), p('Fabio Porzi, Inhaber und Geschäftsführer'),
      h2('Kontakt'), p(`Telefon: ${tel}<br>E-Mail: ${mail}`),
      h2('Handelsregister'), p(`Eingetragen im Handelsregister des Kantons Schwyz<br>UID: ${contact.uid}<br>Sitz: Freienbach SZ`),
      h2('Haftungsausschluss'), p('Die Inhalte dieser Website wurden mit grösster Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität der Inhalte übernehmen wir keine Gewähr. Als Diensteanbieter sind wir für eigene Inhalte auf diesen Seiten nach den allgemeinen Gesetzen verantwortlich. Verpflichtungen zur Entfernung oder Sperrung der Nutzung von Informationen nach den allgemeinen Gesetzen bleiben unberührt.'),
      h2('Urheberrecht'), p('Die durch die Seitenbetreiber erstellten Inhalte und Werke auf diesen Seiten unterliegen dem schweizerischen Urheberrecht. Die Vervielfältigung, Bearbeitung, Verbreitung und jede Art der Verwertung ausserhalb der Grenzen des Urheberrechts bedürfen der schriftlichen Zustimmung des jeweiligen Autors bzw. Erstellers.'),
      h2('Bildnachweis'), p('Alle Bilder und Videos: Porzi Tech GmbH.'),
    ] },
    en: { title: 'Legal notice', overline: 'Legal notice', meta: ['Legal notice | Porzi Tech GmbH', 'Legal notice of Porzi Tech GmbH, Churerstrasse 160A, 8808 Pfäffikon SZ.'], blocks: [
      h2('Company'), p(address + '<br>Schweiz / Switzerland'),
      h2('Represented by'), p('Fabio Porzi, Owner and Managing Director'),
      h2('Contact'), p(`Phone: ${tel}<br>Email: ${mail}`),
      h2('Commercial register'), p(`Registered in the commercial register of the Canton of Schwyz<br>UID: ${contact.uid}<br>Registered office: Freienbach SZ`),
      h2('Disclaimer'), p('The content of this website has been compiled with the greatest care. We accept no liability for the accuracy, completeness or timeliness of the content.'),
      h2('Copyright'), p('The content and works on this website are subject to Swiss copyright law. Any reproduction, editing, distribution or other use beyond the limits of copyright law requires the written consent of the author.'),
      h2('Picture credits'), p('All pictures and videos: Porzi Tech GmbH.'),
    ] },
  },
  // Compared with the React site: hosting is Hostpoint, and the language choice is part of the address, so nothing is stored in the browser
  datenschutz: {
    de: { title: 'Datenschutzerklärung', overline: 'Datenschutz', meta: ['Datenschutzerklärung | Porzi Tech GmbH', 'Datenschutzerklärung der Porzi Tech GmbH, Pfäffikon SZ.'], blocks: [
      h2('1. Verantwortliche Stelle'), p(`${address}<br>E-Mail: ${mail}`),
      h2('2. Erhebung und Speicherung personenbezogener Daten'),
      p('Beim Besuch dieser Website werden durch den Hosting-Anbieter automatisch Informationen erfasst (z. B. IP-Adresse, Datum und Uhrzeit des Zugriffs, aufgerufene Seite, Browsertyp). Diese Server-Logfiles dienen der technischen Sicherheit und der Sicherstellung eines störungsfreien Betriebs. Eine Zusammenführung mit anderen Datenquellen findet nicht statt.'),
      p('Hosting-Anbieter ist die Hostpoint AG, Neue Jonastrasse 60, 8640 Rapperswil-Jona, Schweiz.'),
      h2('3. Kontaktaufnahme'), p('Wenn Sie uns per Telefon oder E-Mail kontaktieren, speichern wir die von Ihnen mitgeteilten Daten zur Bearbeitung Ihrer Anfrage und für allfällige Anschlussfragen. Diese Daten geben wir nicht ohne Ihre Einwilligung an Dritte weiter.'),
      h2('4. Google Maps'), p(`Auf der Kontaktseite ist eine Karte von Google Maps eingebunden. Beim Aufruf der Kontaktseite stellt Ihr Browser eine Verbindung zu Servern von Google her, und es können personenbezogene Daten (z. B. IP-Adresse) an Google übermittelt werden. Anbieter ist Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland. Weitere Informationen finden Sie in der ${google('Datenschutzerklärung von Google')}.`),
      h2('5. Cookies, Schriften und Tracking'), p('Diese Website setzt keine Analyse- oder Marketing-Cookies ein. Es werden keine Tools wie Google Analytics eingesetzt. Die Schriften werden von unserem eigenen Server geladen.'),
      h2('6. Ihre Rechte'), p('Sie haben das Recht auf Auskunft, Berichtigung, Löschung und Einschränkung der Verarbeitung Ihrer personenbezogenen Daten sowie ein Widerspruchsrecht gegen die Verarbeitung. Anfragen richten Sie bitte an die oben genannte Kontaktadresse.'),
      h2('7. Änderungen'), p('Wir behalten uns vor, diese Datenschutzerklärung anzupassen, damit sie stets den aktuellen rechtlichen Anforderungen entspricht.'),
    ] },
    en: { title: 'Privacy policy', overline: 'Privacy', meta: ['Privacy policy | Porzi Tech GmbH', 'Privacy policy of Porzi Tech GmbH, Pfäffikon SZ.'], blocks: [
      h2('1. Controller'), p(`${address}<br>Email: ${mail}`),
      h2('2. Collection and storage of personal data'),
      p('When you visit this website, the hosting provider automatically records information (e.g. IP address, date and time of access, page visited, browser type). These server log files serve technical security and smooth operation. They are not combined with other data sources.'),
      p('The hosting provider is Hostpoint AG, Neue Jonastrasse 60, 8640 Rapperswil-Jona, Switzerland.'),
      h2('3. Contacting us'), p('If you contact us by phone or email, we store the data you provide in order to handle your enquiry and any follow-up questions. We do not pass this data on to third parties without your consent.'),
      h2('4. Google Maps'), p(`The contact page shows an embedded map from Google Maps. When you open the contact page, your browser connects to Google’s servers, and personal data (e.g. your IP address) may be transmitted to Google. The provider is Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Ireland. For more information, see ${google('Google’s privacy policy')}.`),
      h2('5. Cookies, fonts and tracking'), p('This website uses no analytics or marketing cookies and no tools such as Google Analytics. Fonts are served from our own server.'),
      h2('6. Your rights'), p('You have the right to information, correction, deletion and restriction of the processing of your personal data, and the right to object to its processing. Please send requests to the contact address above.'),
      h2('7. Changes'), p('We may amend this privacy policy so that it always meets current legal requirements.'),
    ] },
  },
}

/* ── Pages ── */
const pages = []
const patterns = []
const menus = {}

for (const lang of ['de', 'en']) {
  const c = content[lang]
  const i = lang === 'de' ? 0 : 1
  const id = (key) => `${key}-${lang}`
  const link = (key) => '@page:' + id(key)
  const page = (key, title, meta, blocks) => pages.push({
    key: id(key), title, slug: paths[key][i] || 'startseite', parent: lang === 'en' && key !== 'home' ? 'home-en' : '', translation: `${key}-${lang === 'de' ? 'en' : 'de'}`,
    order: Object.keys(paths).indexOf(key), metaTitle: meta[0], metaDescription: meta[1], blocks,
  })
  const steps = shared(id('steps'))
  const cta = shared(id('cta'))
  const L = lang.toUpperCase()
  patterns.push({ key: id('steps'), title: `Ablauf in Schritten (${L}), auf allen Seiten gleich`, blocks: [block('steps', { overline: c.steps.title, items: c.steps.items })] })
  patterns.push({ key: id('cta'), title: `Kontaktband (${L}), auf allen Seiten gleich`, blocks: [block('cta', c.cta)] })

  const h = c.home
  const a = h.inAction
  page('home', lang === 'de' ? 'Startseite' : 'Home', [h.meta.title, h.meta.description], [
    block('hero', { overline: h.eyebrow, title: h.title, text: h.text, primaryLabel: h.primary, primaryPage: link('contact'), secondaryLabel: h.secondary, secondaryPage: link('about'), image: img(c, 'schaltschrankHero'), clip: clip(c, 'heroRotor') }),
    block('services', { overline: c.ui.allServices, title: h.servicesTitle, text: h.servicesText }),
    block('in-action', { overline: a.overline, title: a.title, text: a.text, items: a.items.map((it) => ({ caption: it.caption, page: link(it.service), ...tile(c, it) })) }),
    block('industries', { overline: h.industriesTitle, text: h.industriesText }),
    block('history', { year: h.historyYear, title: h.historyTitle, text: h.historyText, linkLabel: h.historyLink, linkPage: link('about') }),
    steps, cta,
  ])

  for (const s of c.services) {
    const b = [
      block('page-header', { overline: s.navLabel, title: s.title, lead: s.intro, image: img(c, s.picture) }),
      block('scope', { overline: c.servicePage.scope, lead: s.lead, items: s.items }),
    ]
    if (s.beforeAfter) {
      const f = s.beforeAfter
      b.push(block('before-after', { overline: f.overline, title: f.title, text: f.text, beforeLabel: f.before, beforeImage: img(c, 'spsVorher'), afterLabel: f.after, afterImage: img(c, 'spsNachher') }))
    }
    if (s.feature) {
      const f = s.feature
      const [s1, s2, s3] = f.steps
      b.push(block('torch', {
        overline: f.overline, title: f.title, text: f.text, drawing: { id: '@media:cad', alt: c.alts.engspaltbrenner, x: 0.5, y: 0.5 }, ...f.sheet,
        title1: s1.title, text1: s1.text, title2: s2.title, text2: s2.text, image2: img(c, 'engspaltbrenner'), title3: s3.title, text3: s3.text, image3: img(c, 'rotorLichtboegen'),
      }))
    }
    if (s.gallery.length) b.push(block('gallery', { overline: c.servicePage.gallery, items: s.gallery.map((it) => ({ caption: it.caption, size: it.size, ...tile(c, it) })) }))
    if (s.industries.length) b.push(block('industry-list', { overline: c.servicePage.industries, items: s.industries.join('\n') }))
    b.push(steps, block('other', { overline: c.ui.otherServices }), cta)
    page(s.slug, s.navLabel, [s.meta.title, s.meta.description], b)
  }

  const u = c.about
  page('about', c.nav.about, [u.meta.title, u.meta.description], [
    block('page-header', { overline: u.overline, title: u.title, lead: u.lead }),
    block('person', { image: { id: '@media:portrait', alt: u.name, x: 0.5, y: 0.4 }, name: u.name, role: u.role, text: u.paragraphs.join('\n') }),
    block('references', { ...u.references, items: references.map((r) => ({ name: r.name, image: { id: '@media:logo-' + r.name.toLowerCase().replace(/[^a-z]+/g, '-'), alt: r.name }, height: String(r.show) })) }),
    block('timeline', { overline: u.timelineTitle, items: u.timeline.map((t) => ({ year: t.year, title: t.title, text: t.lines.join('\n') })) }),
    cta,
  ])

  const k = c.contactPage
  page('contact', c.nav.contact, [k.meta.title, k.meta.description], [
    block('contact', { overline: k.overline, title: k.title, lead: k.reach, addressLabel: k.address, hoursLabel: k.hours, hours: k.hoursLines.join('\n'), registerLabel: k.register, mapTitle: k.mapTitle, mapLink: k.mapOpen }),
  ])

  for (const key of ['impressum', 'datenschutz']) {
    const l = legal[key][lang]
    page(key, l.title, l.meta, [block('page-header', { overline: l.overline, title: l.title }), ...l.blocks])
  }

  menus['main_' + lang] = { title: lang === 'de' ? 'Hauptmenü Deutsch' : 'Hauptmenü Englisch', items: [...c.services.map((s) => [id(s.slug), s.navLabel]), [id('about'), c.nav.about], [id('contact'), c.nav.contact]] }
  menus['legal_' + lang] = { title: lang === 'de' ? 'Rechtliches Deutsch' : 'Rechtliches Englisch', items: [[id('impressum'), c.legalNav.impressum], [id('datenschutz'), c.legalNav.datenschutz]] }
}

export const seed = {
  media, pages, patterns, menus,
  options: { maps_url: contact.mapsUrl, tagline_de: content.de.footer.tagline, tagline_en: content.en.footer.tagline },
}
