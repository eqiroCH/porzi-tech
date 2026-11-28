import { useEffect } from 'react'

/** The address the site is published under. Search engines index this one, not the Netlify preview. */
const SITE = 'https://www.porzi-tech.ch'

export function usePageMeta(title: string, description?: string) {
  useEffect(() => {
    document.title = title
    if (description) {
      document.querySelector('meta[name="description"]')?.setAttribute('content', description)
    }
    let link = document.querySelector<HTMLLinkElement>('link[rel="canonical"]')
    if (!link) {
      link = document.createElement('link')
      link.rel = 'canonical'
      document.head.appendChild(link)
    }
    link.href = SITE + (window.location.pathname === '/' ? '/' : window.location.pathname.replace(/\/$/, ''))
  }, [title, description])
}
