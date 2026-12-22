/* Editor: every block shows its real look, the fields sit in the sidebar. Built from the list in inc/schema.php. */
(function (wp) {
  'use strict'
  const { createElement: h, Fragment, useState } = wp.element
  const { registerBlockType } = wp.blocks
  const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } = wp.blockEditor
  const { PanelBody, TextControl, TextareaControl, SelectControl, Button, BaseControl, FocalPointPicker, Disabled, Notice, Placeholder } = wp.components
  const { useSelect } = wp.data
  const ServerSideRender = wp.serverSideRender.ServerSideRender || wp.serverSideRender
  const keep = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true }

  const useMedia = (id) => useSelect((s) => (id ? s('core').getEntityRecord('postType', 'attachment', id, { context: 'view' }) : null), [id])

  const usePages = () => useSelect((s) => s('core').getEntityRecords('postType', 'page', { per_page: 100, status: 'publish', orderby: 'title', order: 'asc', _fields: 'id,title,link' }), [])

  function PageField({ label, value, onChange, help }) {
    const pages = usePages() || []
    const path = (p) => { try { return new URL(p.link).pathname } catch { return '' } }
    const options = [{ value: 0, label: 'Keine' }].concat(pages.map((p) => ({ value: p.id, label: p.title.rendered.replace(/&amp;|&#038;/g, '&') + '  ' + path(p) })))
    return h(SelectControl, { ...keep, label, help, value: value || 0, options, onChange: (v) => onChange(Number(v)) })
  }

  function Pick({ id, types, label, onPick, onClear }) {
    return h(MediaUploadCheck, null, h(MediaUpload, {
      allowedTypes: types, value: id, onSelect: onPick,
      render: ({ open }) => h('div', { style: { display: 'flex', gap: 8, margin: '8px 0' } },
        h(Button, { variant: 'secondary', onClick: open }, id ? label + ' wechseln' : label + ' wählen'),
        id ? h(Button, { variant: 'tertiary', isDestructive: true, onClick: onClear }, 'Entfernen') : null),
    }))
  }

  function ImageField({ label, value, onChange }) {
    const v = value || {}
    const media = useMedia(v.id)
    const url = media && media.source_url
    return h(BaseControl, { __nextHasNoMarginBottom: true, className: 'pt-field' },
      h(BaseControl.VisualLabel, null, label),
      url ? h(FocalPointPicker, { __nextHasNoMarginBottom: true, url, label: 'Punkt auf das Wichtigste im Bild ziehen', value: { x: v.x ?? 0.5, y: v.y ?? 0.5 }, onChange: (p) => onChange({ ...v, x: p.x, y: p.y }) }) : null,
      h(Pick, { id: v.id, types: ['image'], label: 'Bild', onPick: (m) => onChange({ id: m.id, alt: m.alt || '', x: 0.5, y: 0.5 }), onClear: () => onChange({}) }),
      v.id ? h(TextControl, { ...keep, label: 'Bildbeschreibung (für Google und Vorleseprogramme)', value: v.alt || '', onChange: (alt) => onChange({ ...v, alt }) }) : null)
  }

  function ClipField({ label, value, onChange }) {
    const v = value || {}
    const set = (k) => (m) => onChange({ ...v, [k]: m.id })
    const clear = (k) => () => { const n = { ...v }; delete n[k]; onChange(n) }
    const poster = useMedia(v.poster)
    const name = useMedia(v.mp4 || v.webm)
    return h(BaseControl, { __nextHasNoMarginBottom: true, className: 'pt-field' },
      h(BaseControl.VisualLabel, null, label),
      poster ? h('img', { src: poster.source_url, alt: '', style: { display: 'block', maxHeight: 120 } }) : null,
      name ? h('p', { style: { margin: '6px 0', fontSize: 12 } }, name.slug) : null,
      h(Pick, { id: v.mp4, types: ['video'], label: 'MP4', onPick: (m) => onChange({ mp4: m.id, poster: v.poster, alt: v.alt }), onClear: clear('mp4') }),
      h(Pick, { id: v.poster, types: ['image'], label: 'Standbild', onPick: set('poster'), onClear: clear('poster') }),
      v.mp4 ? h(Pick, { id: v.webm, types: ['video'], label: 'WebM (freiwillig)', onPick: set('webm'), onClear: clear('webm') }) : null,
      v.mp4 || v.webm ? h(TextControl, { ...keep, label: 'Videobeschreibung (für Vorleseprogramme)', value: v.alt || '', onChange: (alt) => onChange({ ...v, alt }) }) : null)
  }

  function ListField({ f, value, onChange }) {
    const items = value || []
    const [open, setOpen] = useState(-1)
    const set = (i, item) => onChange(items.map((x, j) => (j === i ? item : x)))
    const move = (i, d) => { const n = items.slice(); n.splice(i + d, 0, n.splice(i, 1)[0]); onChange(n); setOpen(i + d) }
    return h('div', { className: 'pt-list' },
      h(BaseControl.VisualLabel, null, f.label),
      items.map((item, i) => h('div', { key: i, style: { border: '1px solid #ddd', marginBottom: 8 } },
        h(Button, { onClick: () => setOpen(open === i ? -1 : i), 'aria-expanded': open === i, style: { width: '100%', height: 'auto', minHeight: 40, textAlign: 'left', whiteSpace: 'normal' } }, i + 1 + '. ' + (item[f.item] || 'Ohne Titel')),
        open === i ? h('div', { style: { padding: 12 } },
          h(Fields, { fields: f.fields, values: item, set: (k, v) => set(i, { ...item, [k]: v }) }),
          h('div', { style: { display: 'flex', flexWrap: 'wrap', gap: 4 } },
            h(Button, { variant: 'secondary', size: 'compact', disabled: i === 0, onClick: () => move(i, -1) }, 'Nach oben'),
            h(Button, { variant: 'secondary', size: 'compact', disabled: i === items.length - 1, onClick: () => move(i, 1) }, 'Nach unten'),
            h(Button, { variant: 'tertiary', size: 'compact', isDestructive: true, onClick: () => { onChange(items.filter((_, j) => j !== i)); setOpen(-1) } }, 'Löschen'))) : null)),
      h(Button, { variant: 'secondary', onClick: () => { onChange(items.concat({})); setOpen(items.length) } }, 'Eintrag hinzufügen'))
  }

  function Fields({ fields, values, set }) {
    return h(Fragment, null, Object.entries(fields).map(([key, f]) => {
      const p = { label: f.label, value: values[key], onChange: (v) => set(key, v) }
      let field
      if (f.type === 'textarea') field = h(TextareaControl, { __nextHasNoMarginBottom: true, rows: 4, ...p, value: p.value || '' })
      else if (f.type === 'page') field = h(PageField, p)
      else if (f.type === 'image') field = h(ImageField, p)
      else if (f.type === 'clip') field = h(ClipField, p)
      else if (f.type === 'list') field = h(ListField, { f, value: p.value, onChange: p.onChange })
      else if (f.type === 'select') field = h(SelectControl, { ...keep, ...p, value: p.value || Object.keys(f.options)[0], options: Object.entries(f.options).map(([value, label]) => ({ value, label })) })
      else field = h(TextControl, { ...keep, ...p, value: p.value || '', type: f.type === 'number' ? 'number' : 'text' })
      return h('div', { key, style: { marginBottom: 16 } }, field)
    }))
  }

  Object.entries(window.ptBlocks).forEach(([name, def]) => {
    registerBlockType('pt/' + name, {
      edit({ attributes, setAttributes }) {
        const postId = useSelect((s) => { const e = s('core/editor'); return e ? e.getCurrentPostId() : 0 }, [])
        const query = Number(postId) ? { post_id: Number(postId) } : {}
        return h(Fragment, null,
          h(InspectorControls, null, h(PanelBody, { title: 'Inhalt' },
            def.help ? h('div', { style: { marginBottom: 16 } }, h(Notice, { status: 'info', isDismissible: false }, def.help)) : null,
            h(Fields, { fields: def.fields, values: attributes, set: (k, v) => setAttributes({ [k]: v }) }))),
          h('div', useBlockProps(), h(Disabled, null, h(ServerSideRender, {
            block: 'pt/' + name, attributes, httpMethod: 'POST', urlQueryArgs: query,
            EmptyResponsePlaceholder: () => h(Placeholder, { label: def.title }, 'Noch leer. Rechts in der Seitenleiste ausfüllen.'),
          }))))
      },
      save: () => null,
    })
  })

  /* Page settings: Google texts and the counterpart in the other language */
  const Panel = (wp.editor && wp.editor.PluginDocumentSettingPanel) || null
  if (Panel && wp.plugins) {
    wp.plugins.registerPlugin('porzi-tech', {
      icon: null,
      render() {
        const type = useSelect((s) => s('core/editor').getCurrentPostType(), [])
        const meta = useSelect((s) => s('core/editor').getEditedPostAttribute('meta'), [])
        const { editPost } = wp.data.useDispatch('core/editor')
        if (type !== 'page' || !meta) return null
        const set = (k) => (v) => editPost({ meta: { ...meta, [k]: v } })
        return h(Panel, { name: 'porzi-tech', title: 'Porzi Tech: Google und Sprache' },
          h(TextControl, { ...keep, label: 'Titel bei Google', value: meta.pt_title || '', onChange: set('pt_title'), help: (meta.pt_title || '').length + ' Zeichen, gut sind bis etwa 60' }),
          h(TextareaControl, { __nextHasNoMarginBottom: true, label: 'Beschreibung bei Google', value: meta.pt_description || '', onChange: set('pt_description'), help: (meta.pt_description || '').length + ' Zeichen, gut sind bis etwa 155' }),
          h(PageField, { label: 'Diese Seite in der anderen Sprache', value: meta.pt_translation, onChange: set('pt_translation') }))
      },
    })
  }
})(window.wp)
