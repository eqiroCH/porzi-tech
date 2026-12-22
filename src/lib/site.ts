/** Language-neutral facts: pictures, contact data, routes. All wording lives in content.ts. */

export interface Picture {
  src: string
  width: number
  height: number
  /** CSS object-position, to crop the picture into the hexagon */
  focus?: string
}

export const pictures = {
  schaltschrank: { src: '/media/schaltschrank.webp', width: 1600, height: 1200, focus: '40% 45%' },
  /** Same cabinet, smaller file for the home hero (the first picture a visitor waits for) */
  schaltschrankHero: { src: '/media/schaltschrank-hero.webp', width: 900, height: 675, focus: '40% 45%' },
  bedienoberflaeche: { src: '/media/bedienoberflaeche.webp', width: 1300, height: 1018, focus: '50% 50%' },
  bedienpanel: { src: '/media/bedienpanel.webp', width: 1200, height: 1600, focus: '45% 32%' },
  engspaltNah: { src: '/media/engspalt-nahaufnahme.webp', width: 1300, height: 975, focus: '55% 45%' },
  engspaltbrenner: { src: '/media/engspaltbrenner.webp', width: 1400, height: 1050, focus: '50% 40%' },
  rotorLichtboegen: { src: '/media/rotor-lichtboegen.webp', width: 1400, height: 875, focus: '50% 50%' },
  rotorBrenner: { src: '/media/rotor-brenner.webp', width: 1100, height: 1467, focus: '30% 55%' },
  /** Rotor with two arcs, cropped so that nobody is in the frame: 3:4 for tall tiles, 16:10 for the torch story */
  rotorHoch: { src: '/media/rotor-hoch.webp', width: 1100, height: 1467, focus: '50% 50%' },
  /** Retrofit, same cabinet: the old Omron PLC (the client's photo is only 360 px) and the new Siemens */
  spsVorher: { src: '/media/sps-vorher.webp', width: 360, height: 480, focus: '50% 40%' },
  spsNachher: { src: '/media/sps-nachher.webp', width: 900, height: 1200, focus: '50% 40%' },
  demoturm: { src: '/media/demoturm.webp', width: 1800, height: 1350, focus: '50% 40%' },
} satisfies Record<string, Picture>

export type PictureKey = keyof typeof pictures

export interface Clip {
  webm: string
  mp4: string
  poster: string
  width: number
  height: number
}

/** Short muted loops from Porzi Tech's own footage (WeTransfer, 26.11.2026). */
export const clips = {
  /** Home hero: rotor welding, a technician with the Porzi Tech logo on his back (centred stretch, played forward and back) */
  heroRotor: { webm: '/media/hero-schweissen.webm', mp4: '/media/hero-schweissen.mp4', poster: '/media/hero-schweissen-poster.webp', width: 770, height: 660 },
  /** Narrow gap TIG welding of a gas turbine rotor, team in Porzi Tech jackets, portrait */
  rotorschweissen: { webm: '/media/schweisskontrolle.webm', mp4: '/media/schweisskontrolle.mp4', poster: '/media/schweisskontrolle-poster.webp', width: 880, height: 1100 },
  /** Laser seam tracking sensor running along a seam on a welding gantry, portrait */
  lasersensor: { webm: '/media/lasersensor.webm', mp4: '/media/lasersensor.mp4', poster: '/media/lasersensor-poster.webp', width: 900, height: 1200 },
} satisfies Record<string, Clip>

/** CAD rendering of the narrow gap torch, cut out of Porzi Tech's own 3D PDF (white made transparent: light grounds only). */
export const torchCad = { src: '/media/engspaltbrenner-cad.webp', width: 1600, height: 638 }

/**
 * Reference customers on the about page, shown with logo but without a link (client's brief).
 * Only customers who agreed in writing (mails in the client's WeTransfer of 01.12.2026).
 * Add further customers only once the client has their written approval.
 * h = logo height in px on the tile, so wide and compact logos look equally heavy.
 */
export const references = [
  { name: 'Geberit', src: '/media/kunden/geberit.svg', w: 225, h: 31, show: 30 },
  { name: 'Apaco', src: '/media/kunden/apaco.png', w: 1147, h: 142, show: 30 },
  { name: 'Trösch Fahrzeugbau', src: '/media/kunden/troesch.png', w: 448, h: 91, show: 36 },
  { name: 'Swiss Holiday Park', src: '/media/kunden/swiss-holiday-park.svg', w: 328, h: 200, show: 64 },
]

export type ClipKey = keyof typeof clips

export const contact = {
  company: 'Porzi Tech GmbH',
  street: 'Churerstrasse 160A',
  city: '8808 Pfäffikon SZ',
  phone: '055 525 98 08',
  phoneHref: 'tel:+41555259808',
  email: 'info@porzi-tech.ch',
  emailHref: 'mailto:info@porzi-tech.ch',
  uid: 'CHE-137.297.616',
  register: 'HR Schwyz',
  mapsUrl:
    'https://www.google.com/maps/place/Porzi+Tech+Gmbh/@47.2014516,8.7982958,17z/data=!3m1!4b1!4m6!3m5!1s0x479ab7c48f4ffbfb:0x6ed4b78955a9cc3a!8m2!3d47.2014516!4d8.7982958!16s%2Fg%2F11ll7c284c',
  mapsEmbed: 'https://maps.google.com/maps?q=Porzi+Tech+GmbH,+Churerstrasse+160A,+8808+Pf%C3%A4ffikon+SZ&z=16&output=embed',
}

/** Office hours in minutes after midnight, Monday to Friday. */
export const officeHours = [
  { from: 8 * 60, to: 12 * 60 },
  { from: 13 * 60, to: 17 * 60 + 30 },
]

/**
 * AGB: set to the PDF path (e.g. '/agb-porzi-tech.pdf', placed in /public) once the client sends it.
 * The footer shows the AGB link only when this is set.
 */
export const agbUrl: string | null = '/agb-porzi-tech.pdf'

export type ServiceSlug = 'automation' | 'anlagenservice' | 'schweisstechnik'

export const servicePaths: Record<ServiceSlug, string> = {
  automation: '/automation',
  anlagenservice: '/anlagenservice',
  schweisstechnik: '/schweisstechnik',
}

export const serviceOrder: ServiceSlug[] = ['automation', 'anlagenservice', 'schweisstechnik']
