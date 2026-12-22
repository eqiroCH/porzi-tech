/* Porzi Tech: menu, fade-ins, video loops, office status. No library, no request to other servers. */
(function () {
  'use strict'
  const $ = (s) => Array.from(document.querySelectorAll(s))
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches

  /* Menu on small screens */
  const button = document.getElementById('menu-button')
  const menu = document.getElementById('menu')
  if (button && menu) {
    const set = (open) => {
      menu.hidden = !open
      button.setAttribute('aria-expanded', String(open))
      button.textContent = open ? button.dataset.close : button.dataset.open
    }
    button.addEventListener('click', () => set(menu.hidden))
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !menu.hidden) { set(false); button.focus() }
    })
  }

  /* Reveal once. A picture waits for its file (at most 1.2 s), so it never opens on an empty frame. */
  const whenLoaded = (el, done) => {
    const img = el.hasAttribute('data-shutter') ? el.querySelector('img') : null
    if (!img || img.complete) return done()
    img.addEventListener('load', done, { once: true })
    img.addEventListener('error', done, { once: true })
    setTimeout(done, 1200)
  }
  const els = $('[data-reveal], [data-shutter]')
  if ('IntersectionObserver' in window) {
    const targets = new Map()
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return
        io.unobserve(e.target)
        const el = targets.get(e.target)
        if (el) whenLoaded(el, () => el.classList.add('is-in'))
      })
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 })
    els.forEach((el) => {
      const watch = el.hasAttribute('data-shutter') && el.parentElement ? el.parentElement : el
      targets.set(watch, el)
      io.observe(watch)
    })
  } else {
    els.forEach((el) => el.classList.add('is-in'))
  }

  /* Loops: fetched after the page has loaded, near the screen only, never with reduced motion */
  if (!still && 'IntersectionObserver' in window) {
    const loaded = new Promise((r) => (document.readyState === 'complete' ? r() : window.addEventListener('load', r, { once: true })))
    $('video[data-loop]').forEach((v) => {
      let visible = false
      new IntersectionObserver(([e]) => {
        visible = e.isIntersecting
        if (!visible) v.pause()
        else loaded.then(() => { if (visible) v.play().catch(() => {}) })
      }, { threshold: 0.1, rootMargin: '200px 0px' }).observe(v)
    })
  }

  /* Office status in Swiss time, whatever the visitor's clock says */
  const minutes = (s) => { const [h, m] = s.split(':').map(Number); return h * 60 + m }
  const status = (hours, t) => {
    const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Zurich', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date())
    const get = (k) => (parts.find((p) => p.type === k) || {}).value || ''
    const day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'))
    const now = Number(get('hour')) * 60 + Number(get('minute'))
    const first = hours[0][0]
    if (day >= 1 && day <= 5) {
      const open = hours.find((h) => now >= minutes(h[0]) && now < minutes(h[1]))
      if (open) {
        const left = minutes(open[1]) - now
        return [true, left < 60 ? t.closingSoon.replace('{m}', left) : t.open.replace('{t}', open[1])]
      }
      const next = hours.find((h) => now < minutes(h[0]))
      if (next) return [false, (next[0] === first ? t.laterToday : t.lunch).replace('{t}', next[0])]
    }
    const nextDay = day === 5 || day === 6 ? 1 : (day + 1) % 7
    return [false, nextDay === (day + 1) % 7 ? t.tomorrow.replace('{t}', first) : t.onDay.replace('{d}', t.days[nextDay]).replace('{t}', first)]
  }
  const paint = () => $('[data-status]').forEach((el) => {
    const d = JSON.parse(el.dataset.status)
    const [open, text] = status(d.hours, d.t)
    const label = el.querySelector('[data-status-text]')
    if (label.textContent !== text) label.textContent = text
    const dot = el.querySelector('.hex-dot')
    dot.style.color = open ? '#3FB27F' : ''
    dot.style.opacity = open ? '1' : ''
  })
  paint()
  setInterval(paint, 30000)
})()
