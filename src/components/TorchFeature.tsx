import { pictures, torchCad, type PictureKey } from '../lib/site'
import type { TorchFeature as Feature } from '../lib/content'
import { useLang } from '../lib/i18n'
import { Overline } from './ui'

const columns = ['1', '2', '3', '4', '5', '6', '7', '8']
const rows = ['A', 'B', 'C', 'D']

/** Coordinate band along one edge of the drawing sheet, like the frame of Porzi Tech's own drawings. */
function Ruler({ marks, side }: { marks: string[]; side: 'top' | 'bottom' | 'left' | 'right' }) {
  const across = side === 'top' || side === 'bottom'
  const place = {
    top: 'inset-x-[var(--sheet-m)] top-0 h-[var(--sheet-m)] flex-row',
    bottom: 'inset-x-[var(--sheet-m)] bottom-0 h-[var(--sheet-m)] flex-row',
    left: 'inset-y-[var(--sheet-m)] left-0 w-[var(--sheet-m)] flex-col',
    right: 'inset-y-[var(--sheet-m)] right-0 w-[var(--sheet-m)] flex-col',
  }[side]
  return (
    <div className={`absolute flex ${place}`} aria-hidden>
      {marks.map((m) => (
        <span
          key={m}
          className={`grid flex-1 place-items-center font-display text-[0.6rem] font-medium leading-none text-ink-soft ${
            across ? 'border-r border-ink/25 last:border-r-0' : 'border-b border-ink/25 last:border-b-0'
          }`}
        >
          {m}
        </span>
      ))}
    </div>
  )
}

/** The CAD rendering on a technical drawing sheet, drawn in by a "plotter" line when it scrolls into view. */
function Sheet({ f, alt }: { f: Feature; alt: string }) {
  const s = f.sheet
  return (
    <div className="sheet relative border border-ink/70 bg-white text-ink shadow-[0_30px_60px_-30px_rgba(15,29,30,0.35)]">
      <Ruler marks={columns} side="top" />
      <Ruler marks={columns} side="bottom" />
      <Ruler marks={rows} side="left" />
      <Ruler marks={rows} side="right" />
      <div className="relative m-[var(--sheet-m)] border border-ink/80">
        <div className="plot relative px-[4%] pb-[6%] pt-[6%] sm:pb-[clamp(4.5rem,3rem+5vw,6.5rem)]">
          <img
            src={torchCad.src}
            width={torchCad.width}
            height={torchCad.height}
            alt={alt}
            loading="lazy"
            decoding="async"
            className="relative block h-auto w-full"
          />
        </div>
        {/* Title block, bottom right as on the original drawing; under the drawing on phones */}
        <dl className="grid grid-cols-[1fr_1.7fr] border-t border-ink/80 bg-white text-left sm:absolute sm:bottom-0 sm:right-0 sm:w-[min(100%,27rem)] sm:border-l">
          <div className="border-b border-r border-ink/40 px-2.5 py-1.5">
            <dt className="text-[0.6rem] italic leading-tight text-ink-soft">{s.companyLabel}</dt>
            <dd className="font-display text-small font-bold leading-tight tracking-[-0.01em]">{s.company}</dd>
          </div>
          <div className="border-b border-ink/40 px-2.5 py-1.5">
            <dt className="text-[0.6rem] italic leading-tight text-ink-soft">{s.nameLabel}</dt>
            <dd className="font-display text-[clamp(0.8rem,0.7rem+0.45vw,1.05rem)] font-bold leading-tight tracking-[-0.015em]">{s.name}</dd>
          </div>
          <div className="border-r border-ink/40 px-2.5 py-1.5 font-display text-[0.65rem] font-medium leading-tight text-ink-soft">{s.view}</div>
          <div className="px-2.5 py-1.5 font-display text-[0.65rem] font-medium leading-tight text-accent-strong">{s.note}</div>
        </dl>
      </div>
    </div>
  )
}

function Step({ n, title, text }: { n: number; title: string; text: string }) {
  return (
    <figcaption className="mt-6 border-t-2 border-ink pt-5">
      <span className="font-display text-small font-bold tabular-nums text-accent-strong">0{n}</span>
      <span className="mt-2 block text-lead font-display font-bold tracking-[-0.02em]">{title}</span>
      <span className="mt-3 block max-w-[46ch] text-ink-soft">{text}</span>
    </figcaption>
  )
}

function Photo({ pic, n, title, text, delay }: { pic: PictureKey; n: number; title: string; text: string; delay: number }) {
  const { c } = useLang()
  const p = pictures[pic]
  return (
    <figure className="col-span-12 md:col-span-6" data-reveal style={{ ['--d' as string]: delay }}>
      <div className="relative aspect-[16/10] overflow-hidden bg-paper">
        <div data-shutter className="h-full w-full">
          <img
            src={p.src}
            width={p.width}
            height={p.height}
            alt={c.alts[pic]}
            loading="lazy"
            decoding="async"
            className="h-full w-full object-cover"
            style={{ objectPosition: p.focus }}
          />
        </div>
      </div>
      <Step n={n} title={title} text={text} />
    </figure>
  )
}

/** Welding page: the narrow gap torch from the drawing board to the rotor. */
export function TorchFeature({ f }: { f: Feature }) {
  const { c } = useLang()
  const [design, build, use] = f.steps
  return (
    <section className="bg-paper-2 py-[var(--section)]">
      <div className="frame">
        <div className="grid-12 gap-y-6">
          <div className="col-span-12 lg:col-span-6" data-reveal>
            <Overline>{f.overline}</Overline>
            <h2 className="text-head">{f.title}</h2>
          </div>
          <p className="col-span-12 max-w-[48ch] text-ink-soft lg:col-span-5 lg:col-start-8 lg:self-end" data-reveal style={{ ['--d' as string]: 1 }}>
            {f.text}
          </p>
        </div>

        <figure className="mt-[clamp(3rem,2rem+4vw,6rem)] grid-12 items-end gap-y-2" data-reveal>
          <div className="col-span-12 lg:col-span-8">
            <Sheet f={f} alt={c.alts.engspaltbrenner} />
          </div>
          <div className="col-span-12 lg:col-span-4">
            <Step n={1} title={design.title} text={design.text} />
          </div>
        </figure>

        <div className="mt-[clamp(3rem,2rem+3vw,5rem)] grid-12 gap-y-14">
          <Photo pic="engspaltbrenner" n={2} title={build.title} text={build.text} delay={0} />
          <Photo pic="rotorZweiBrenner" n={3} title={use.title} text={use.text} delay={1} />
        </div>
      </div>
    </section>
  )
}
