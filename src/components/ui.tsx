import { useEffect, useRef, useState, type ReactNode } from 'react'
import { Link } from 'react-router'
import { pictures, clips, contact, type ClipKey, type PictureKey } from '../lib/site'
import type { GalleryItem } from '../lib/content'
import { useLang } from '../lib/i18n'
import { useOpenStatus } from '../hooks/useOpenStatus'

/** A photograph inside the Porzi Tech hexagon. */
export function HexPicture({
  pic,
  className = '',
  eager = false,
  drift = false,
  delay = 0,
}: {
  pic: PictureKey
  className?: string
  eager?: boolean
  drift?: boolean
  delay?: number
}) {
  const { c } = useLang()
  const p = pictures[pic]
  return (
    <div className={`hex ${className}`}>
      {/* The shutter sits inside, so its clip-path does not replace the hexagon's */}
      <div data-shutter className="h-full w-full" style={{ ['--d' as string]: delay }}>
        <img
          src={p.src}
          width={p.width}
          height={p.height}
          alt={c.alts[pic]}
          loading={eager ? 'eager' : 'lazy'}
          fetchPriority={eager ? 'high' : 'auto'}
          decoding="async"
          className={drift ? 'drift' : undefined}
          style={{ objectPosition: p.focus }}
        />
      </div>
    </div>
  )
}

/** Resolves once the page itself has finished loading, so clips never compete with text and pictures. */
const pageLoaded = new Promise<void>((resolve) => {
  if (typeof window === 'undefined' || document.readyState === 'complete') resolve()
  else window.addEventListener('load', () => resolve(), { once: true })
})

/**
 * A short muted loop. Only the small poster loads with the page; the clip itself is fetched
 * once it comes near the screen (after the page has loaded), plays only while visible,
 * and never for people who ask for reduced motion.
 */
export function LoopVideo({ clip, className = '', eager = false }: { clip: ClipKey; className?: string; eager?: boolean }) {
  const { c } = useLang()
  const v = clips[clip]
  const ref = useRef<HTMLVideoElement>(null)
  const [still] = useState(() => typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches)

  useEffect(() => {
    const el = ref.current
    if (!el || still) return
    let visible = false
    let alive = true
    const io = new IntersectionObserver(
      ([entry]) => {
        visible = entry.isIntersecting
        if (!visible) el.pause()
        else pageLoaded.then(() => { if (alive && visible) el.play().catch(() => {}) })
      },
      { threshold: 0.1, rootMargin: '200px 0px' },
    )
    io.observe(el)
    return () => { alive = false; io.disconnect() }
  }, [still])

  return (
    <video
      ref={ref}
      className={className}
      width={v.width}
      height={v.height}
      poster={v.poster}
      muted
      loop
      playsInline
      preload="none"
      data-eager={eager || undefined}
      aria-label={c.clipAlts[clip]}
      role="img"
      disablePictureInPicture
    >
      <source src={v.webm} type="video/webm" />
      <source src={v.mp4} type="video/mp4" />
    </video>
  )
}

/** A video loop inside the Porzi Tech hexagon. */
export function HexClip({ clip, className = '', eager = false, delay = 0 }: { clip: ClipKey; className?: string; eager?: boolean; delay?: number }) {
  return (
    <div className={`hex ${className}`}>
      <div data-shutter className="h-full w-full" style={{ ['--d' as string]: delay }}>
        <LoopVideo clip={clip} eager={eager} />
      </div>
    </div>
  )
}

const tileSize: Record<GalleryItem['size'], string> = {
  tall: 'aspect-[3/4] md:aspect-auto md:col-span-5 md:row-span-2',
  wide: 'aspect-[4/3] md:aspect-auto md:col-span-7',
  narrow: 'aspect-[4/3] md:aspect-auto md:col-span-3',
  medium: 'aspect-[4/3] md:aspect-auto md:col-span-4',
  half: 'aspect-[4/3] md:aspect-auto md:col-span-6 md:row-span-2',
  third: 'aspect-[3/4] md:aspect-auto md:col-span-4 md:row-span-2',
}

/** Mosaic of the client's own photos and footage, captions laid over the bottom edge. */
export function Gallery({ title, items }: { title: string; items: GalleryItem[] }) {
  const { c } = useLang()
  if (items.length === 0) return null
  return (
    <section className="on-night bg-night py-[var(--section)] text-on-night">
      <div className="frame">
        <div data-reveal>
          <Overline tone="dark">{title}</Overline>
        </div>
        <ul className="mt-4 grid gap-[3px] md:auto-rows-[clamp(15rem,8rem+15vw,27rem)] md:grid-cols-12">
          {items.map((it, i) => {
            const p = it.pic ? pictures[it.pic] : null
            return (
              <li key={i} data-reveal style={{ ['--d' as string]: i }} className={`tile group relative overflow-hidden bg-night-2 ${tileSize[it.size]}`}>
                {it.clip ? (
                  <LoopVideo clip={it.clip} className="absolute inset-0 h-full w-full object-cover" />
                ) : p ? (
                  <img
                    src={p.src}
                    width={p.width}
                    height={p.height}
                    alt={c.alts[it.pic!]}
                    loading="lazy"
                    decoding="async"
                    className="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-[var(--ease-out)] group-hover:scale-[1.03]"
                    style={{ objectPosition: p.focus }}
                  />
                ) : null}
                <p className="absolute inset-x-0 bottom-0 flex items-baseline gap-2.5 bg-gradient-to-t from-night/90 via-night/55 to-transparent px-5 pb-4 pt-14 font-display text-small font-medium text-on-night md:px-6 md:pb-5">
                  <span className="hex-dot text-accent-pale" aria-hidden />
                  {it.caption}
                </p>
              </li>
            )
          })}
        </ul>
      </div>
    </section>
  )
}

/** Small label above a heading: a hexagon dot and a word. */
export function Overline({ children, tone = 'light' }: { children: ReactNode; tone?: 'light' | 'dark' }) {
  return (
    <p
      className={`mb-5 flex items-center gap-2.5 font-display text-small font-bold uppercase tracking-[0.16em] ${
        tone === 'dark' ? 'text-accent-pale' : 'text-accent-strong'
      }`}
    >
      <span className="hex-dot" aria-hidden />
      {children}
    </p>
  )
}

export function Arrow({ className = '' }: { className?: string }) {
  return (
    <svg viewBox="0 0 20 20" width="20" height="20" fill="none" aria-hidden className={className}>
      <path d="M3 10h13M11 5l5 5-5 5" stroke="currentColor" strokeWidth="1.8" strokeLinecap="square" />
    </svg>
  )
}

/** Header for inner pages: dark ground, title left, optional picture in a hexagon right. */
export function PageHeader({
  overline,
  title,
  lead,
  pic,
}: {
  overline: string
  title: string
  lead?: string
  pic?: PictureKey
}) {
  return (
    <section className="on-night relative overflow-hidden bg-night text-on-night">
      <div className="frame grid-12 items-center gap-y-12 py-[clamp(4rem,3rem+5vw,8rem)]">
        <div className={pic ? 'col-span-12 lg:col-span-7' : 'col-span-12 lg:col-span-9'}>
          <div data-reveal>
            <Overline tone="dark">{overline}</Overline>
          </div>
          <h1 data-reveal style={{ ['--d' as string]: 1 }} className="text-head text-on-night">
            {title}
          </h1>
          {lead && (
            <p data-reveal style={{ ['--d' as string]: 2 }} className="mt-7 max-w-[56ch] text-lead leading-[1.35] text-on-night-soft">
              {lead}
            </p>
          )}
        </div>
        {pic && (
          <div className="col-span-12 sm:col-span-8 sm:col-start-3 lg:col-span-5 lg:col-start-8">
            <HexPicture pic={pic} eager drift />
          </div>
        )}
      </div>
    </section>
  )
}

/** The four steps from enquiry to handover. */
export function Steps() {
  const { c } = useLang()
  return (
    <section className="py-[var(--section)]">
      <div className="frame">
        <div data-reveal>
          <Overline>{c.steps.title}</Overline>
        </div>
        <ol className="mt-4 grid gap-x-[var(--gutter)] gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
          {c.steps.items.map((s, i) => (
            <li key={s.title} data-reveal style={{ ['--d' as string]: i }} className="border-t-2 border-ink pt-6">
              <span className="font-display text-small font-bold tabular-nums text-accent-strong">0{i + 1}</span>
              <h3 className="mt-3 text-lead">{s.title}</h3>
              <p className="mt-4 max-w-[34ch] text-ink-soft">{s.text}</p>
            </li>
          ))}
        </ol>
      </div>
    </section>
  )
}

/** Phone and email as two big targets, with the live office status. */
export function ContactActions({ tone = 'light' }: { tone?: 'light' | 'dark' }) {
  const { c } = useLang()
  const status = useOpenStatus()
  const dark = tone === 'dark'
  const cell = `group flex min-h-[7.5rem] flex-col justify-between gap-6 p-6 md:p-8 transition-colors duration-200`
  return (
    <div>
      <div className="grid gap-[3px] sm:grid-cols-2">
        <a href={contact.phoneHref} className={`${cell} bg-accent text-white hover:bg-accent-strong`}>
          <span className="flex items-center justify-between font-display text-small font-bold uppercase tracking-[0.14em] text-white/80">
            {c.ui.call}
            <Arrow className="transition-transform duration-200 group-hover:translate-x-1" />
          </span>
          <span className="font-display text-lead font-bold tracking-[-0.02em]">{contact.phone}</span>
        </a>
        <a
          href={contact.emailHref}
          className={`${cell} ${dark ? 'bg-night-2 text-on-night hover:bg-tint-1' : 'bg-paper-2 text-ink hover:bg-tint-5'}`}
        >
          <span
            className={`flex items-center justify-between font-display text-small font-bold uppercase tracking-[0.14em] ${
              dark ? 'text-on-night-soft' : 'text-ink-soft'
            }`}
          >
            {c.ui.writeEmail}
            <Arrow className="transition-transform duration-200 group-hover:translate-x-1" />
          </span>
          <span className="break-words font-display text-lead font-bold tracking-[-0.02em]">{contact.email}</span>
        </a>
      </div>
      <p className={`mt-5 flex items-center gap-2.5 font-display text-small font-medium ${dark ? 'text-on-night-soft' : 'text-ink-soft'}`} aria-live="polite">
        <span className={`hex-dot ${status.open ? 'text-[#3FB27F]' : dark ? 'text-on-night-soft/60' : 'text-ink-soft/60'}`} aria-hidden />
        {status.text}
      </p>
    </div>
  )
}

/** Closing band on most pages. */
export function CtaBand() {
  const { c } = useLang()
  return (
    <section className="on-night bg-night py-[var(--section)] text-on-night">
      <div className="frame grid-12 gap-y-10">
        <div className="col-span-12 xl:col-span-5" data-reveal>
          <h2 className="text-head text-on-night">{c.cta.title}</h2>
          <p className="mt-6 max-w-[40ch] text-on-night-soft">{c.cta.text}</p>
        </div>
        <div className="col-span-12 xl:col-span-7 xl:self-end" data-reveal style={{ ['--d' as string]: 1 }}>
          <ContactActions tone="dark" />
        </div>
      </div>
    </section>
  )
}

export function TextLink({ to, children, tone = 'light' }: { to: string; children: ReactNode; tone?: 'light' | 'dark' }) {
  return (
    <Link
      to={to}
      className={`group inline-flex items-center gap-2 font-display font-bold ${tone === 'dark' ? 'text-accent-pale' : 'text-accent-strong'}`}
    >
      <span className="link">{children}</span>
      <Arrow className="transition-transform duration-200 group-hover:translate-x-1" />
    </Link>
  )
}
