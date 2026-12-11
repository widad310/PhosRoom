<script>
(function() {
  if (window.__aiTranslateInitialized) return; // idempotent
  window.__aiTranslateInitialized = true;

  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const defaultLocale = 'fr';
  const currentLocale = "{{ app()->getLocale() }}" || defaultLocale;
  const translateEndpoint = "{{ route('api.translate') }}";
  const setLanguageEndpoint = "{{ route('set-language') }}";

  function getCacheKey(locale, text) {
    return `ai_tr:${locale}:${text}`;
  }

  function fromCache(locale, texts) {
    const hits = [];
    const misses = [];
    const indices = [];
    texts.forEach((t, i) => {
      const key = getCacheKey(locale, t);
      const cached = localStorage.getItem(key);
      if (cached !== null) {
        hits.push(cached);
        indices.push(i);
      } else {
        misses.push(t);
      }
    });
    return { hits, misses, indices };
  }

  function toCache(locale, originals, translations) {
    originals.forEach((orig, i) => {
      const key = getCacheKey(locale, orig);
      localStorage.setItem(key, translations[i] ?? orig);
    });
  }

  function collectTranslatableNodes(root) {
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode: function(node) {
        if (!node.nodeValue) return NodeFilter.FILTER_REJECT;
        const text = node.nodeValue.replace(/\s+/g, ' ').trim();
        if (!text) return NodeFilter.FILTER_REJECT;
        const el = node.parentElement;
        if (!el) return NodeFilter.FILTER_REJECT;
        const tag = el.tagName;
        if ([
          'SCRIPT','STYLE','NOSCRIPT','META','TITLE','IFRAME','SVG','PATH'
        ].includes(tag)) return NodeFilter.FILTER_REJECT;
        return NodeFilter.FILTER_ACCEPT;
      }
    });

    const textNodes = [];
    const textContents = [];
    let current;
    while (current = walker.nextNode()) {
      const norm = current.nodeValue.replace(/\s+/g, ' ').trim();
      textNodes.push(current);
      textContents.push(norm);
    }

    // Attribute candidates
    const attrElements = Array.from(document.querySelectorAll('[placeholder], [title], img[alt], [aria-label], button[value], input[type="submit"][value]'));
    const attrEntries = [];
    attrElements.forEach(el => {
      [
        'placeholder','title','alt','aria-label','value'
      ].forEach(attr => {
        if (!el.hasAttribute(attr)) return;
        const v = (el.getAttribute(attr) || '').trim();
        if (v) attrEntries.push({ el, attr, v });
      });
    });

    return { textNodes, textContents, attrEntries };
  }

  async function translateArray(locale, texts) {
    if (!texts.length) return [];

    // Use cache first
    const { hits, misses, indices } = fromCache(locale, texts);
    let results = new Array(texts.length).fill('');
    // Place cache hits
    indices.forEach((idx, j) => { results[idx] = hits[j]; });

    if (misses.length) {
      // Chunk requests to avoid payload limits
      const chunkSize = 100;
      let start = 0;
      let translatedMisses = [];
      while (start < misses.length) {
        const chunk = misses.slice(start, start + chunkSize);
        const resp = await fetch(translateEndpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({ target: locale, texts: chunk })
        });
        const data = await resp.json();
        translatedMisses = translatedMisses.concat(Array.isArray(data.translations) ? data.translations : chunk);
        start += chunkSize;
      }
      // Cache misses
      toCache(locale, misses, translatedMisses);

      // Fill results for misses in order
      let k = 0;
      for (let i = 0; i < results.length; i++) {
        if (!results[i]) {
          results[i] = translatedMisses[k++] ?? texts[i];
        }
      }
    }

    return results.map((t, i) => t || texts[i]);
  }

  async function translatePage(locale) {
    const root = document.body;
    const { textNodes, textContents, attrEntries } = collectTranslatableNodes(root);

    if (!textContents.length && !attrEntries.length) return;

    // Translate text nodes
    const translated = await translateArray(locale, textContents);
    translated.forEach((t, i) => {
      if (textNodes[i]) textNodes[i].nodeValue = t;
    });

    // Translate attributes
    if (attrEntries.length) {
      const attrTexts = attrEntries.map(e => e.v);
      const attrTranslated = await translateArray(locale, attrTexts);
      attrEntries.forEach((entry, i) => {
        entry.el.setAttribute(entry.attr, attrTranslated[i] ?? entry.v);
      });
    }

    // Update html lang
    document.documentElement.setAttribute('lang', locale);
  }

  async function persistLocale(locale) {
    try {
      await fetch(setLanguageEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ language: locale })
      });
    } catch {}
  }

  // Click handler for language dropdown links
  document.addEventListener('click', async function(e) {
    const link = e.target.closest('a[href*="/lang/"]');
    if (!link) return;
    e.preventDefault();
    try {
      const url = new URL(link.href, window.location.origin);
      const locale = url.pathname.split('/').pop();
      await persistLocale(locale);
      await translatePage(locale);
      const dd = document.getElementById('langDropdown');
      if (dd) dd.textContent = locale.toUpperCase();
    } catch (err) {
      console.error('AI translate error; falling back to server route', err);
      window.location.href = link.href;
    }
  });

  // Auto-translate on load if session locale is not default
  document.addEventListener('DOMContentLoaded', function() {
    if (currentLocale && currentLocale.toLowerCase() !== defaultLocale.toLowerCase()) {
      translatePage(currentLocale);
    }
  });
})();
</script> 