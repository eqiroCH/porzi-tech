/** Language-neutral facts: pictures, contact data, routes. All wording lives in content.ts. */

export interface Picture {
  src: string
  width: number
  height: number
  /** CSS object-position, to crop the picture into the hexagon */
  focus?: string
}

export const pictures = {
  schaltschrank: { src: '/media/schaltschrank.webp', width: 1100, height: 825, focus: '40% 45%' },
  bedienoberflaeche: { src: '/media/bedienoberflaeche.webp', width: 1100, height: 825, focus: '50% 50%' },
  bedienpanel: { src: '/media/bedienpanel.webp', width: 825, height: 1100, focus: '45% 32%' },
  engspaltNah: { src: '/media/engspalt-nahaufnahme.webp', width: 1100, height: 825, focus: '55% 45%' },
  engspaltbrenner: { src: '/media/engspaltbrenner.webp', width: 1200, height: 900, focus: '50% 40%' },
  rotorZweiBrenner: { src: '/media/rotor-zwei-brenner.webp', width: 1200, height: 900, focus: '50% 42%' },
  rotorBrenner: { src: '/media/rotor-brenner.webp', width: 750, height: 1000, focus: '30% 55%' },
  schweissportal: { src: '/media/schweissportal.webp', width: 1200, height: 900, focus: '45% 50%' },
  demoturm: { src: '/media/demoturm.webp', width: 1100, height: 825, focus: '50% 40%' },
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
  /** Home hero: rotor welding, a technician with the Porzi Tech logo on his back; 4 s, crossfaded so the loop has no seam */
  heroRotor: { webm: '/media/hero-rotor.webm', mp4: '/media/hero-rotor.mp4', poster: '/media/hero-rotor-poster.webp', width: 700, height: 600 },
  /** Narrow gap TIG welding of a gas turbine rotor, team in Porzi Tech jackets, portrait */
  rotorschweissen: { webm: '/media/rotorschweissen.webm', mp4: '/media/rotorschweissen.mp4', poster: '/media/rotorschweissen-poster.webp', width: 540, height: 960 },
  /** Laser seam tracking sensor running along a seam on a welding gantry, portrait */
  lasersensor: { webm: '/media/lasersensor.webm', mp4: '/media/lasersensor.mp4', poster: '/media/lasersensor-poster.webp', width: 540, height: 960 },
  /** Glowing gas turbine rotor between two narrow gap arcs, slowed to 60 %, portrait (the source is only 480 px wide) */
  rotorGlut: { webm: '/media/rotor-glut.webm', mp4: '/media/rotor-glut.mp4', poster: '/media/rotor-glut-poster.webp', width: 480, height: 848 },
} satisfies Record<string, Clip>

/** CAD rendering of the narrow gap torch, cut out of Porzi Tech's own 3D PDF (white made transparent: light grounds only). */
export const torchCad = { src: '/media/engspaltbrenner-cad.webp', width: 1400, height: 558 }

/** Wide crop of the Flex-Control welding gantry for the history band on the about page. */
export const flexControlWide = { src: '/media/flex-control-portal.webp', width: 1600, height: 686 }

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
