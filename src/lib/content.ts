import type { ClipKey, PictureKey, ServiceSlug } from './site'

/**
 * All wording on the site, in German and English.
 * German follows the client's brief ("Webseiten Anpassung Porzi Tech GmbH", 11.08.2026).
 * English is a draft for the client to check: he offered to do the technical translation himself.
 */

export type Lang = 'de' | 'en'

export interface Meta {
  title: string
  description: string
}

export interface ServiceItem {
  title: string
  text: string
  /** Second name shown under the title, e.g. the English trade term */
  aka?: string
  /** Short slogan under the title, in the page's own language */
  tagline?: string
}

/**
 * One tile in a service page's "Aus der Praxis" mosaic.
 * size: tall = left column over two rows, wide = full right column, narrow/medium = share a right-hand row (3 + 4 columns),
 * half = two equal tiles side by side over both rows, third = a third of the width over both rows.
 */
export interface GalleryItem {
  pic?: PictureKey
  clip?: ClipKey
  caption: string
  size: 'tall' | 'wide' | 'narrow' | 'medium' | 'half' | 'third'
}

/** The torch story on the welding page: CAD drawing, manufacture, use. */
export interface TorchFeature {
  overline: string
  title: string
  text: string
  sheet: { companyLabel: string; company: string; nameLabel: string; name: string; view: string; note: string }
  steps: { title: string; text: string }[]
}

/** A tile in the home page's "Im Einsatz" row: a clip or a photo that links to its service. */
export interface InActionItem {
  clip?: ClipKey
  pic?: PictureKey
  service: ServiceSlug
  caption: string
}

export interface ServiceCopy {
  slug: ServiceSlug
  navLabel: string
  title: string
  /** One sentence for overview cards */
  lead: string
  /** Paragraph in the page header */
  intro: string
  picture: PictureKey
  items: ServiceItem[]
  gallery: GalleryItem[]
  feature?: TorchFeature
  /** Retrofit shown on one cabinet, before and after */
  beforeAfter?: { overline: string; title: string; text: string; before: string; after: string }
  industries: string[]
  meta: Meta
}

export interface Content {
  ui: {
    skip: string
    mainNav: string
    home: string
    menu: string
    close: string
    language: string
    more: string
    allServices: string
    otherServices: string
    call: string
    writeEmail: string
  }
  nav: { about: string; contact: string }
  alts: Record<PictureKey, string>
  clipAlts: Record<ClipKey, string>
  home: {
    meta: Meta
    eyebrow: string
    title: string
    text: string
    primary: string
    secondary: string
    servicesTitle: string
    servicesText: string
    industriesTitle: string
    industriesText: string
    historyYear: string
    historyTitle: string
    historyText: string
    historyLink: string
    inAction: { overline: string; title: string; text: string; items: InActionItem[] }
  }
  services: ServiceCopy[]
  servicePage: { scope: string; industries: string; gallery: string }
  steps: { title: string; items: { title: string; text: string }[] }
  cta: { title: string; text: string }
  status: {
    open: (until: string) => string
    closingSoon: (minutes: number) => string
    lunch: (at: string) => string
    laterToday: (at: string) => string
    tomorrow: (at: string) => string
    onDay: (day: string, at: string) => string
    days: string[]
  }
  about: {
    meta: Meta
    overline: string
    title: string
    lead: string
    name: string
    role: string
    photoPending: string
    paragraphs: string[]
    timelineTitle: string
    timeline: { year: string; title: string; lines: string[] }[]
    references: { overline: string; title: string }
  }
  contactPage: {
    meta: Meta
    overline: string
    title: string
    reach: string
    address: string
    hours: string
    hoursLines: string[]
    register: string
    mapTitle: string
    mapOpen: string
    mapFrameTitle: string
  }
  footer: {
    tagline: string
    services: string
    company: string
    contact: string
    rights: string
    agb: string
  }
  legalNav: { impressum: string; datenschutz: string }
  notFound: { meta: Meta; title: string; text: string; home: string }
}

const de: Content = {
  ui: {
    skip: 'Zum Inhalt',
    mainNav: 'Hauptnavigation',
    home: 'Porzi Tech GmbH, zur Startseite',
    menu: 'Menü',
    close: 'Schliessen',
    language: 'Sprache',
    more: 'Mehr erfahren',
    allServices: 'Leistungen',
    otherServices: 'Weitere Bereiche',
    call: 'Anrufen',
    writeEmail: 'E-Mail senden',
  },
  nav: { about: 'Über uns', contact: 'Kontakt' },
  alts: {
    schaltschrank: 'Offener Steuerungsschrank mit Siemens-SPS, Frequenzumrichter und Reihenklemmen',
    schaltschrankHero: 'Offener Steuerungsschrank mit Siemens-SPS, Frequenzumrichter und Reihenklemmen',
    bedienoberflaeche: 'Tablet mit Prozessvisualisierung: Anlagenschema mit Strängen und Ventilen',
    bedienpanel: 'Bedienpanel mit Touchscreen an einer Produktionsanlage',
    engspaltNah: 'TIG-Engspaltbrenner in der Schweissfuge eines Gasturbinen-Rotors',
    engspaltbrenner: 'Vier TIG-Engspaltschweissbrenner aus eigener Herstellung',
    rotorZweiBrenner: 'Zwei Engspaltbrenner schweissen gleichzeitig an einem Gasturbinen-Rotor',
    rotorBrenner: 'Engspaltbrenner in der Fuge eines Gasturbinen-Rotors',
    rotorElblag: 'Gasturbinen-Rotor mit zwei Lichtbögen beim TIG-Engspaltschweissen',
    demoturm: 'Demoturm mit Rohrleitungen, Ventilen und Behältern',
    spsVorher: 'Steuerungsschrank vor dem Umbau mit alter Omron-SPS und dichter Verdrahtung',
    spsNachher: 'Derselbe Steuerungsschrank nach dem Umbau mit Siemens-Steuerung',
  },
  clipAlts: {
    heroRotor: 'Video: Ein Porzi-Tech-Mitarbeiter beobachtet das TIG-Engspaltschweissen an einem Gasturbinen-Rotor',
    rotorschweissen: 'Video: Ein Mitarbeiter in Porzi-Tech-Jacke kontrolliert mit Schweissschild das TIG-Engspaltschweissen eines Gasturbinen-Rotors',
    lasersensor: 'Video: Ein Lasersensor fährt an einem Schweissportal die Naht ab, daneben der Schweissbrenner',
  },
  home: {
    meta: {
      title: 'Porzi Tech GmbH – Automation, Anlagenservice & Schweisstechnik | Pfäffikon SZ',
      description:
        'Porzi Tech GmbH, Pfäffikon SZ: SPS-Programmierung und Steuerungsbau, Anlagenservice und Retrofit, Sonderanlagenbau für die Schweisstechnik. Seit 1991.',
    },
    eyebrow: 'Pfäffikon SZ · seit 1991',
    title: 'Steuerungen, die laufen.',
    text:
      'Automation, Anlagenservice und Schweisstechnik aus einer Hand: Wir planen, programmieren und bauen Steuerungen, halten Produktionsanlagen in Betrieb und bauen Sonderanlagen für die Schweissmechanisierung.',
    primary: 'Anfrage stellen',
    secondary: 'Über uns',
    servicesTitle: 'Drei Bereiche, ein Ansprechpartner.',
    servicesText: 'Vom Elektroschema bis zum Schweissbrenner: Wir planen, bauen, montieren und betreuen selbst.',
    industriesTitle: 'Branchen',
    industriesText: 'In diesen Branchen sind wir vorwiegend tätig.',
    historyYear: '1991',
    historyTitle: 'Über 30 Jahre Steuerungsbau.',
    historyText:
      'Fabio Porzi gründete 1991 die Flex-Control in Wollerau SZ. Seit 2020 führt die Porzi Tech GmbH dieses Wissen fort und hat es um Anlagenservice und Schweisstechnik erweitert.',
    historyLink: 'Unsere Geschichte',
    inAction: {
      overline: 'Im Einsatz',
      title: 'Vom Schaltschrank bis zum Rotor.',
      text: 'Ein paar Einblicke in Anlagen und Projekte von Porzi Tech.',
      items: [
        { pic: 'rotorZweiBrenner', service: 'schweisstechnik', caption: 'Rotorschweissen einer Gasturbine mit TIG-Engspaltbrennern' },
        { clip: 'lasersensor', service: 'schweisstechnik', caption: 'Schweissportal mit Laser-Nahtführung' },
        { pic: 'demoturm', service: 'automation', caption: 'Demoturm mit Steuerung und Visualisierung' },
      ],
    },
  },
  services: [
    {
      slug: 'automation',
      navLabel: 'Automation',
      title: 'SPS-/HMI-Programmierung & Steuerungsbau',
      lead: 'Steuerungen für Produktionsanlagen: geplant, programmiert, gebaut, montiert und vor Ort in Betrieb genommen.',
      intro: 'Massgeschneiderte Steuerungen für Ihre Anlagen.',
      picture: 'bedienoberflaeche',
      items: [
        { title: 'Elektroschema', text: 'Dokumentation nach aktuellen EN-Normen, so gezeichnet, dass auch in zehn Jahren jemand damit arbeiten kann.' },
        { title: 'SPS-Programmierung', text: 'Software im TIA-Portal für Siemens S7: stabil, wartbar und für die Leute geschrieben, die an der Anlage stehen.' },
        { title: 'Steuerungsschränke', text: 'Normgerecht verdrahtet, geprüft und vollständig dokumentiert, bereit für den Einbau vor Ort.' },
        { title: 'Montage & Installation vor Ort', text: 'Wir montieren und installieren die Steuerung direkt in Ihrem Betrieb, sauber verlegt und beschriftet.' },
        { title: 'Inbetriebnahme', text: 'Inbetriebnahme, Optimierung und Schulung bei Ihnen vor Ort, bis die Anlage läuft.' },
        {
          title: 'Retrofit von Steuerungen',
          tagline: 'Aus alt mach neu',
          text: 'Ältere SPS-Systeme (S5) durch S7 ersetzen. Dank Modernisierung sorgen wir für Zeit-, Geld- und Ressourceneinsparungen. So können Sie Neuanschaffungen umgehen und Ihre altbewährte Anlagensteuerung noch lange Zeit weiterbetreiben.',
        },
      ],
      gallery: [
        { pic: 'schaltschrank', size: 'half', caption: 'Steuerungsschrank einer Produktionsanlage in der Lebensmittelindustrie' },
        { pic: 'demoturm', size: 'half', caption: 'Demoturm mit Steuerung und Visualisierung aus einer Hand' },
      ],
      beforeAfter: {
        overline: 'Retrofit von Steuerungen',
        title: 'Aus alt mach neu.',
        text: 'Derselbe Steuerungsschrank vor und nach dem Umbau: Die alte Omron-Steuerung ist durch eine Siemens-Steuerung ersetzt, die Anlage läuft weiter.',
        before: 'Vorher',
        after: 'Nachher',
      },
      industries: ['Wasseraufbereitung für Schwimmbäder', 'Lebensmittelindustrie', 'Transport- und Förderanlagen', 'Sonderanlagen'],
      meta: {
        title: 'Automation: SPS-/HMI-Programmierung & Steuerungsbau | Porzi Tech GmbH',
        description:
          'SPS- und HMI-Programmierung im TIA-Portal (Siemens S7), Elektroschema, Steuerungsschränke, Montage, Inbetriebnahme und Retrofit von S5-Steuerungen – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
    {
      slug: 'anlagenservice',
      navLabel: 'Anlagenservice',
      title: 'Revisionen, Reparaturen & Retrofit',
      lead: 'Anlagenservice mit kurzen Ausfallzeiten, für Betriebe, die sich keinen Stillstand leisten können.',
      intro:
        'Wenn eine Anlage steht, zählt jede Stunde. Revisionen, schnelle Störungsbehebung, Umbauten und Retrofit halten sie verfügbar und sparsam.',
      picture: 'bedienpanel',
      items: [
        { title: 'Revisionen', text: 'Regelmässige Überprüfung und Wartung für eine lange Lebensdauer und hohe Verfügbarkeit.' },
        { title: 'Störungsreparaturen', text: 'Fehler finden und beheben, mit kurzer Reaktionszeit und direkter Kommunikation.' },
        { title: 'Umbauten & Retrofit', text: 'Bestehende Anlagen modernisieren statt ersetzen und an neue Anforderungen, Prozesse oder Normen anpassen, auch ältere S5-Steuerungen.' },
        { title: 'Energieeffizienz-Optimierung', text: 'Wir prüfen, wo Ihre Anlage unnötig Energie braucht, und passen Steuerung und Abläufe an.' },
        { title: 'Montagen', text: 'Fachgerechte Montage und Installation von Anlagenteilen und Steuerungseinheiten.' },
      ],
      gallery: [],
      industries: [],
      meta: {
        title: 'Anlagenservice, Retrofit & Energieeffizienz | Porzi Tech GmbH',
        description:
          'Revisionen, Störungsreparaturen, Umbauten & Retrofit, Energieeffizienz-Optimierung und Montagen von Produktionsanlagen – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
    {
      slug: 'schweisstechnik',
      navLabel: 'Schweisstechnik',
      title: 'Anlagen- und Prototypenbau · Planung · Service',
      lead: 'Sonderanlagenbau für Schweissmechanisierung und Automatisierung, und TIG-Engspaltschweissbrenner aus eigener Herstellung.',
      intro:
        'Sonderanlagenbau für Schweissmechanisierung und Automatisierung. Herstellung von TIG-Engspaltschweissbrennern für das Rotorschweissen von Gasturbinen.',
      picture: 'engspaltNah',
      items: [
        { title: 'Planung & Projektierung', text: 'Vom Pflichtenheft bis zum Konzept: Wir legen die Anlage so aus, dass sie zu Ihrem Werkstück und Ihrem Prozess passt.' },
        { title: 'Montage & Inbetriebnahme', text: 'Aufbau, Verdrahtung und Inbetriebnahme der Anlage, bis die erste Naht sitzt.' },
        { title: 'Umbauten & Retrofit', text: 'Bestehende Schweissanlagen erweitern, modernisieren und mit neuer Steuerung ausrüsten.' },
        { title: 'Reparaturen & Service', text: 'Wartung und Reparatur von Schweissanlagen, damit die Produktion weiterläuft.' },
        { title: 'TIG-Engspaltschweissbrenner', aka: 'Narrow Gap TIG welding torch', text: 'Eigene Herstellung von TIG-Engspaltbrennern für das Rotorschweissen von Gasturbinen.' },
      ],
      gallery: [
        { clip: 'rotorschweissen', size: 'third', caption: 'Unser Team beim Rotorschweissen' },
        { pic: 'rotorElblag', size: 'third', caption: 'Gasturbinen-Rotor beim TIG-Engspaltschweissen' },
        { pic: 'rotorBrenner', size: 'medium', caption: 'Engspaltbrenner in der Schweissfuge' },
        { clip: 'lasersensor', size: 'medium', caption: 'Laser-Nahtführung am Schweissportal' },
      ],
      feature: {
        overline: 'Eigene Konstruktion',
        title: 'Vom CAD-Modell an den Rotor.',
        text: 'Unsere TIG-Engspaltschweissbrenner konstruieren und bauen wir selbst. Sie sind schmal genug für die tiefen Fugen, in denen Gasturbinen-Rotoren verschweisst werden.',
        sheet: { companyLabel: 'Firma', company: 'Porzi Tech', nameLabel: 'Benennung', name: 'TIG-Engspaltschweissbrenner', view: 'Ansicht isometrisch', note: 'Eigene Konstruktion' },
        steps: [
          { title: 'Konstruktion', text: 'Jeder Brenner entsteht im eigenen CAD, konstruiert und gezeichnet bei Porzi Tech.' },
          { title: 'Herstellung', text: 'Aus der Zeichnung wird der fertige Brenner, gebaut in eigener Herstellung.' },
          { title: 'Einsatz', text: 'Beim Rotorschweissen arbeiten mehrere Brenner gleichzeitig in den Fugen des Rotors.' },
        ],
      },
      industries: [
        'MSG-Schweissportale für Fahrzeugbau & Hebebühnen',
        'TIG-Engspaltbrenner für das Rotorschweissen von Gasturbinen',
        'Plasmaschweissmast für den Apparatebau',
      ],
      meta: {
        title: 'Schweisstechnik: Sonderanlagen & TIG-Engspaltbrenner | Porzi Tech GmbH',
        description:
          'Anlagen- und Prototypenbau für Schweissmechanisierung, TIG-Engspaltschweissbrenner für Gasturbinen-Rotoren, Planung, Montage und Service – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
  ],
  servicePage: { scope: 'Leistungen', industries: 'Branchen', gallery: 'Aus der Praxis' },
  steps: {
    title: 'So arbeiten wir',
    items: [
      { title: 'Anfrage', text: 'Sie rufen an oder schreiben uns. Wir klären Ihr Anliegen rasch und fragen nach, was wir für eine Einschätzung brauchen.' },
      { title: 'Offerte', text: 'Sie erhalten eine Offerte mit klarem Leistungsumfang. Transparent kalkuliert und ohne versteckte Zusatzkosten.' },
      { title: 'Umsetzung', text: 'Wir führen die Arbeit fachgerecht aus, halten Termine und sagen es Ihnen früh, wenn sich etwas ändert.' },
      { title: 'Übergabe', text: 'Sie bekommen eine vollständige Dokumentation. Und wenn später eine Frage auftaucht, rufen Sie dieselbe Nummer an.' },
    ],
  },
  cta: {
    title: 'Sprechen Sie direkt mit uns.',
    text: 'Ob Störung, Umbau oder neues Projekt: Rufen Sie an oder schreiben Sie uns.',
  },
  status: {
    open: (until) => `Jetzt erreichbar, bis ${until}.`,
    closingSoon: (m) => `Jetzt erreichbar, noch ${m} Minuten.`,
    lunch: (at) => `Mittagspause, ab ${at} wieder am Telefon.`,
    laterToday: (at) => `Heute ab ${at} wieder am Telefon.`,
    tomorrow: (at) => `Morgen ab ${at} wieder am Telefon.`,
    onDay: (day, at) => `${day} ab ${at} wieder am Telefon.`,
    days: ['Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'],
  },
  about: {
    meta: {
      title: 'Über uns – seit 1991 im Steuerungsbau | Porzi Tech GmbH',
      description:
        'Von der Flex-Control in Wollerau zur Porzi Tech GmbH in Pfäffikon SZ: über 30 Jahre Steuerungsbau, Automation und Schweisstechnik.',
    },
    overline: 'Über uns',
    title: 'Seit 1991 im Steuerungsbau.',
    lead: 'Von der Flex-Control in Wollerau zur Porzi Tech GmbH in Pfäffikon SZ.',
    name: 'Fabio Porzi',
    role: 'Inhaber und Geschäftsführer, Porzi Tech GmbH',
    photoPending: 'Foto folgt',
    paragraphs: [
      'Bereits 1991 gründete Fabio Porzi das Unternehmen Flex-Control in Wollerau SZ, spezialisiert auf Steuerungsbau und Software-Erstellung. Während fast 30 Jahren baute er ein tiefes Fachwissen auf und betreute zahlreiche Industriekunden aus verschiedensten Branchen.',
      '2020 folgte der nächste Schritt: die Gründung der Porzi Tech GmbH. Die bewährten Kompetenzen in Automation und Steuerungsbau werden fortgeführt und um zusätzliche Dienstleistungsbereiche erweitert.',
    ],
    references: { overline: 'Referenzen', title: 'Hier eine Auswahl unserer namhaften Kunden.' },
    timelineTitle: 'Unsere Geschichte',
    timeline: [
      { year: '1991', title: 'Gründung Flex-Control', lines: ['Start im Steuerungsbau und in der Software-Erstellung in Wollerau SZ.'] },
      {
        year: '2000+',
        title: 'Wachstum & Expertise',
        lines: [
          'Ausbau der Kompetenzen in Industrieautomation und SPS-Programmierung.',
          'Einstieg in den Anlagen- und Prototypenbau für die Schweisstechnik.',
          'Herstellung von TIG-Engspaltschweissbrennern.',
        ],
      },
      { year: '2006', title: 'Umzug nach Pfäffikon SZ', lines: ['Die Flex-Control verlegt ihren Standort nach Pfäffikon SZ.'] },
      { year: '2020', title: 'Porzi Tech GmbH', lines: ['Ein neues Kapitel mit erweitertem Leistungsspektrum und neuem Namen.'] },
      { year: 'Heute', title: 'Ihr kompetenter Partner', lines: ['Automation, Anlagenservice und Schweisstechnik aus einer Hand.'] },
    ],
  },
  contactPage: {
    meta: {
      title: 'Kontakt | Porzi Tech GmbH, Pfäffikon SZ',
      description:
        'Porzi Tech GmbH, Churerstrasse 160A, 8808 Pfäffikon SZ. Telefon 055 525 98 08, info@porzi-tech.ch. Mo–Fr 08:00–12:00 und 13:00–17:30.',
    },
    overline: 'Kontakt',
    title: 'Sprechen Sie direkt mit uns.',
    reach: 'Wir sind Mo – Fr von 08:00 bis 17:30 Uhr erreichbar – per Telefon oder E-Mail.',
    address: 'Adresse',
    hours: 'Geschäftszeiten',
    hoursLines: ['Mo – Fr: 08:00 – 12:00', '13:00 – 17:30', 'Sa – So: Geschlossen'],
    register: 'Handelsregister',
    mapTitle: 'Anfahrt',
    mapOpen: 'In Google Maps öffnen',
    mapFrameTitle: 'Karte: Porzi Tech GmbH, Churerstrasse 160A, Pfäffikon SZ',
  },
  footer: {
    tagline: 'Automation, Anlagenservice und Schweisstechnik aus Pfäffikon SZ. Seit 1991.',
    services: 'Leistungen',
    company: 'Unternehmen',
    contact: 'Kontakt',
    rights: 'Alle Rechte vorbehalten',
    agb: 'AGB',
  },
  legalNav: { impressum: 'Impressum', datenschutz: 'Datenschutz' },
  notFound: {
    meta: { title: 'Seite nicht gefunden | Porzi Tech GmbH', description: '' },
    title: 'Seite nicht gefunden.',
    text: 'Die gewünschte Seite existiert nicht oder wurde verschoben.',
    home: 'Zur Startseite',
  },
}

const en: Content = {
  ui: {
    skip: 'Skip to content',
    mainNav: 'Main navigation',
    home: 'Porzi Tech GmbH, home',
    menu: 'Menu',
    close: 'Close',
    language: 'Language',
    more: 'Learn more',
    allServices: 'Services',
    otherServices: 'Other fields',
    call: 'Call us',
    writeEmail: 'Send an email',
  },
  nav: { about: 'About us', contact: 'Contact' },
  alts: {
    schaltschrank: 'Open control cabinet with Siemens PLC, frequency converter and terminal blocks',
    schaltschrankHero: 'Open control cabinet with Siemens PLC, frequency converter and terminal blocks',
    bedienoberflaeche: 'Tablet showing a process visualisation: plant diagram with lines and valves',
    bedienpanel: 'Touchscreen operator panel on a production line',
    engspaltNah: 'Narrow gap TIG torch in the weld groove of a gas turbine rotor',
    engspaltbrenner: 'Four narrow gap TIG welding torches of our own manufacture',
    rotorZweiBrenner: 'Two narrow gap torches welding a gas turbine rotor at the same time',
    rotorBrenner: 'Narrow gap torch in the groove of a gas turbine rotor',
    rotorElblag: 'Gas turbine rotor with two arcs during narrow gap TIG welding',
    demoturm: 'Demonstration tower with pipework, valves and tanks',
    spsVorher: 'Control cabinet before the upgrade, with the old Omron PLC and dense wiring',
    spsNachher: 'The same control cabinet after the upgrade, with a Siemens control system',
  },
  clipAlts: {
    heroRotor: 'Video: a Porzi Tech technician watching narrow gap TIG welding on a gas turbine rotor',
    rotorschweissen: 'Video: a Porzi Tech technician with a welding shield watching narrow gap TIG welding on a gas turbine rotor',
    lasersensor: 'Video: a laser sensor tracking the seam on a welding gantry, next to the welding torch',
  },
  home: {
    meta: {
      title: 'Porzi Tech GmbH – Automation, Plant Service & Welding Technology | Pfäffikon SZ',
      description:
        'Porzi Tech GmbH, Pfäffikon SZ, Switzerland: PLC programming and control panel building, plant service and retrofit, special-purpose machines for welding. Since 1991.',
    },
    eyebrow: 'Pfäffikon SZ · since 1991',
    title: 'Controls that keep running.',
    text:
      'Automation, plant service and welding technology from a single source: we design, program and build control systems, keep production plants running and build special-purpose machines for mechanised welding.',
    primary: 'Send an enquiry',
    secondary: 'About us',
    servicesTitle: 'Three fields, one point of contact.',
    servicesText: 'From the wiring diagram to the welding torch: we design, build, install and service it ourselves.',
    industriesTitle: 'Industries',
    industriesText: 'These are the industries we mainly work in.',
    historyYear: '1991',
    historyTitle: 'Over 30 years of control engineering.',
    historyText:
      'Fabio Porzi founded Flex-Control in Wollerau SZ in 1991. Since 2020, Porzi Tech GmbH has carried that knowledge forward and added plant service and welding technology.',
    historyLink: 'Our history',
    inAction: {
      overline: 'In action',
      title: 'From control cabinet to turbine rotor.',
      text: 'A few glimpses of plants and projects by Porzi Tech.',
      items: [
        { pic: 'rotorZweiBrenner', service: 'schweisstechnik', caption: 'Gas turbine rotor welding with narrow gap TIG torches' },
        { clip: 'lasersensor', service: 'schweisstechnik', caption: 'Welding gantry with laser seam tracking' },
        { pic: 'demoturm', service: 'automation', caption: 'Demonstration tower with controls and visualisation' },
      ],
    },
  },
  services: [
    {
      slug: 'automation',
      navLabel: 'Automation',
      title: 'PLC/HMI Programming & Control Panel Building',
      lead: 'Control systems for production plants: designed, programmed, built, installed and commissioned on site.',
      intro: 'Tailor-made control systems for your plants.',
      picture: 'bedienoberflaeche',
      items: [
        { title: 'Electrical schematics', text: 'Documentation to current EN standards, drawn so that someone can still work with it in ten years.' },
        { title: 'PLC programming', text: 'Software in TIA Portal for Siemens S7: stable, maintainable and written for the people who operate the plant.' },
        { title: 'Control cabinets', text: 'Wired to standard, tested and fully documented, ready for installation on site.' },
        { title: 'On-site installation', text: 'We mount and install the control system directly at your plant, cleanly routed and labelled.' },
        { title: 'Commissioning', text: 'Commissioning, optimisation and training at your site, until the plant is running.' },
        {
          title: 'Control system retrofit',
          tagline: 'Old made new',
          text: 'Replacing older PLC systems (S5) with S7. Modernisation saves time, money and resources, so you can avoid buying new and keep your proven plant control running for a long time to come.',
        },
      ],
      gallery: [
        { pic: 'schaltschrank', size: 'half', caption: 'Control cabinet for a production line in the food industry' },
        { pic: 'demoturm', size: 'half', caption: 'Demonstration tower: controls and visualisation from a single source' },
      ],
      beforeAfter: {
        overline: 'Control system retrofit',
        title: 'Old made new.',
        text: 'The same control cabinet before and after the upgrade: the old Omron PLC has been replaced by a Siemens control system, and the plant keeps running.',
        before: 'Before',
        after: 'After',
      },
      industries: ['Water treatment for swimming pools', 'Food industry', 'Transport and conveyor systems', 'Special-purpose machines'],
      meta: {
        title: 'Automation: PLC/HMI Programming & Control Panels | Porzi Tech GmbH',
        description:
          'PLC and HMI programming in TIA Portal (Siemens S7), electrical schematics, control cabinets, installation, commissioning and retrofit of S5 controls – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
    {
      slug: 'anlagenservice',
      navLabel: 'Plant Service',
      title: 'Overhauls, Repairs & Retrofit',
      lead: 'Plant service with short downtimes, for operations that cannot afford a standstill.',
      intro:
        'When a plant stops, every hour counts. Overhauls, fast troubleshooting, modifications and retrofits keep it available and efficient.',
      picture: 'bedienpanel',
      items: [
        { title: 'Overhauls', text: 'Regular inspection and maintenance for a long service life and high availability.' },
        { title: 'Breakdown repairs', text: 'Finding and fixing faults, with short response times and direct communication.' },
        { title: 'Modifications & retrofit', text: 'Modernising existing plants instead of replacing them, and adapting them to new requirements, processes or standards, including older S5 controls.' },
        { title: 'Energy efficiency optimisation', text: 'We check where your plant uses energy it does not need and adapt the controls and sequences.' },
        { title: 'Installation', text: 'Professional installation of plant components and control units.' },
      ],
      gallery: [],
      industries: [],
      meta: {
        title: 'Plant Service, Retrofit & Energy Efficiency | Porzi Tech GmbH',
        description:
          'Overhauls, breakdown repairs, modifications & retrofit, energy efficiency optimisation and installation of production plants – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
    {
      slug: 'schweisstechnik',
      navLabel: 'Welding Technology',
      title: 'Machine & Prototype Building · Engineering · Service',
      lead: 'Special-purpose machines for mechanised and automated welding, and narrow gap TIG welding torches of our own manufacture.',
      intro:
        'Special-purpose machine building for mechanised and automated welding. Manufacture of narrow gap TIG welding torches for gas turbine rotor welding.',
      picture: 'engspaltNah',
      items: [
        { title: 'Planning & engineering', text: 'From the specification to the concept: we design the machine to fit your workpiece and your process.' },
        { title: 'Installation & commissioning', text: 'Assembly, wiring and commissioning of the machine, until the first seam is right.' },
        { title: 'Modifications & retrofit', text: 'Extending and modernising existing welding machines and fitting them with new controls.' },
        { title: 'Repairs & service', text: 'Maintenance and repair of welding machines, so production keeps going.' },
        { title: 'Narrow gap TIG welding torch', aka: 'TIG-Engspaltschweissbrenner', text: 'Our own narrow gap TIG torches for gas turbine rotor welding.' },
      ],
      gallery: [
        { clip: 'rotorschweissen', size: 'third', caption: 'Our team welding a rotor' },
        { pic: 'rotorElblag', size: 'third', caption: 'Gas turbine rotor during narrow gap TIG welding' },
        { pic: 'rotorBrenner', size: 'medium', caption: 'Narrow gap torch in the weld groove' },
        { clip: 'lasersensor', size: 'medium', caption: 'Laser seam tracking on a welding gantry' },
      ],
      feature: {
        overline: 'Our own design',
        title: 'From CAD model to rotor.',
        text: 'We design and build our narrow gap TIG welding torches ourselves. They are slim enough for the deep grooves in which gas turbine rotors are welded.',
        sheet: { companyLabel: 'Company', company: 'Porzi Tech', nameLabel: 'Title', name: 'Narrow gap TIG welding torch', view: 'Isometric view', note: 'Our own design' },
        steps: [
          { title: 'Design', text: 'Every torch starts in our own CAD, designed and drawn at Porzi Tech.' },
          { title: 'Manufacture', text: 'The drawing becomes a finished torch, built in-house.' },
          { title: 'In use', text: 'In rotor welding, several torches work in the grooves of the rotor at the same time.' },
        ],
      },
      industries: [
        'MAG/MIG welding gantries for vehicle construction & vehicle lifts',
        'Narrow gap TIG torches for gas turbine rotor welding',
        'Plasma welding column for apparatus engineering',
      ],
      meta: {
        title: 'Welding Technology: Special Machines & Narrow Gap TIG Torches | Porzi Tech GmbH',
        description:
          'Machine and prototype building for mechanised welding, narrow gap TIG welding torches for gas turbine rotors, engineering, installation and service – Porzi Tech GmbH, Pfäffikon SZ.',
      },
    },
  ],
  servicePage: { scope: 'Services', industries: 'Industries', gallery: 'In practice' },
  steps: {
    title: 'How we work',
    items: [
      { title: 'Enquiry', text: 'You call or write to us. We clarify your request quickly and ask for what we need to make an assessment.' },
      { title: 'Quotation', text: 'You receive a quotation with a clear scope. Transparently calculated, with no hidden extra costs.' },
      { title: 'Execution', text: 'We carry out the work professionally, keep to deadlines and tell you early if anything changes.' },
      { title: 'Handover', text: 'You receive complete documentation. And if a question comes up later, you call the same number.' },
    ],
  },
  cta: {
    title: 'Talk to us directly.',
    text: 'Breakdown, modification or a new project: give us a call or send us an email.',
  },
  status: {
    open: (until) => `Available now, until ${until}.`,
    closingSoon: (m) => `Available now, for another ${m} minutes.`,
    lunch: (at) => `Lunch break, back on the phone at ${at}.`,
    laterToday: (at) => `Back on the phone today from ${at}.`,
    tomorrow: (at) => `Back on the phone tomorrow from ${at}.`,
    onDay: (day, at) => `Back on the phone on ${day} from ${at}.`,
    days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
  },
  about: {
    meta: {
      title: 'About us – control engineering since 1991 | Porzi Tech GmbH',
      description:
        'From Flex-Control in Wollerau to Porzi Tech GmbH in Pfäffikon SZ: over 30 years of control engineering, automation and welding technology.',
    },
    overline: 'About us',
    title: 'Control engineering since 1991.',
    lead: 'From Flex-Control in Wollerau to Porzi Tech GmbH in Pfäffikon SZ.',
    name: 'Fabio Porzi',
    role: 'Owner and Managing Director, Porzi Tech GmbH',
    photoPending: 'Photo to follow',
    paragraphs: [
      'Fabio Porzi founded Flex-Control in Wollerau SZ back in 1991, specialising in control panel building and software development. Over almost 30 years he built up deep expertise and looked after numerous industrial customers from a wide range of sectors.',
      'The next step followed in 2020: the founding of Porzi Tech GmbH. The proven skills in automation and control engineering carry on, extended by further service areas.',
    ],
    references: { overline: 'References', title: 'A selection of our well-known customers.' },
    timelineTitle: 'Our history',
    timeline: [
      { year: '1991', title: 'Flex-Control founded', lines: ['Start in control panel building and software development in Wollerau SZ.'] },
      {
        year: '2000+',
        title: 'Growth & expertise',
        lines: [
          'Expanding our skills in industrial automation and PLC programming.',
          'Entry into machine and prototype building for welding technology.',
          'Manufacture of narrow gap TIG welding torches.',
        ],
      },
      { year: '2006', title: 'Move to Pfäffikon SZ', lines: ['Flex-Control moves to Pfäffikon SZ.'] },
      { year: '2020', title: 'Porzi Tech GmbH', lines: ['A new chapter with a wider range of services and a new name.'] },
      { year: 'Today', title: 'Your competent partner', lines: ['Automation, plant service and welding technology from a single source.'] },
    ],
  },
  contactPage: {
    meta: {
      title: 'Contact | Porzi Tech GmbH, Pfäffikon SZ',
      description:
        'Porzi Tech GmbH, Churerstrasse 160A, 8808 Pfäffikon SZ, Switzerland. Phone +41 55 525 98 08, info@porzi-tech.ch. Mon–Fri 08:00–12:00 and 13:00–17:30.',
    },
    overline: 'Contact',
    title: 'Talk to us directly.',
    reach: 'You can reach us Monday to Friday from 08:00 to 17:30, by phone or email.',
    address: 'Address',
    hours: 'Office hours',
    hoursLines: ['Mon – Fri: 08:00 – 12:00', '13:00 – 17:30', 'Sat – Sun: closed'],
    register: 'Commercial register',
    mapTitle: 'Directions',
    mapOpen: 'Open in Google Maps',
    mapFrameTitle: 'Map: Porzi Tech GmbH, Churerstrasse 160A, Pfäffikon SZ',
  },
  footer: {
    tagline: 'Automation, plant service and welding technology from Pfäffikon SZ. Since 1991.',
    services: 'Services',
    company: 'Company',
    contact: 'Contact',
    rights: 'All rights reserved',
    agb: 'Terms (AGB)',
  },
  legalNav: { impressum: 'Legal notice', datenschutz: 'Privacy policy' },
  notFound: {
    meta: { title: 'Page not found | Porzi Tech GmbH', description: '' },
    title: 'Page not found.',
    text: 'The page you are looking for does not exist or has moved.',
    home: 'Back to the homepage',
  },
}

export const content: Record<Lang, Content> = { de, en }
