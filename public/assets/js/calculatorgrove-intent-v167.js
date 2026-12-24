/* V167: opt-in, bounded public document hints; never intercept navigation. */
(() => {
  'use strict';
  if (typeof HTMLScriptElement === 'undefined' ||
      typeof HTMLScriptElement.supports !== 'function' ||
      !HTMLScriptElement.supports('speculationrules') ||
      document.querySelector('script[type="speculationrules"]')) return;

  const categories = new Set(['finance', 'math', 'health', 'everyday', 'construction', 'converters', 'science', 'sports']);
  const topics = new Set(['loans', 'savings-investments', 'business', 'shopping-tax', 'money-planning', 'geometry', 'numbers', 'statistics', 'grades', 'dates-time', 'travel']);
  const slug = /^[a-z0-9]+(?:-[a-z0-9]+)*$/;
  const attempted = new Set();
  const maxHints = 2;
  const dwellMs = 140;
  const expireMs = 6000;
  let pending = null;
  let timer = null;

  function publicPath(path) {
    if (path === '/') return true;
    const pieces = path.replace(/\/$/, '').split('/').slice(1);
    if (!pieces.length || !pieces.every(x => slug.test(x))) return false;
    if (pieces.length === 1) {
      const x = pieces[0];
      return categories.has(x) || x === 'blog' || x === 'guides' ||
        x === 'race-time-predictor' || /-(calculator|converter)$/.test(x);
    }
    if (pieces.length !== 2) return false;
    if (['blog', 'guides', 'authors'].includes(pieces[0])) return true;
    return categories.has(pieces[0]) && topics.has(pieces[1]);
  }
  // Unknown, sensitive, non-public or query-bearing current paths do not speculate.
  if (!publicPath(location.pathname) || location.search) return;

  function eligibleConnection() {
    const connection = navigator.connection;
    return document.visibilityState === 'visible' &&
      navigator.onLine !== false &&
      !(connection && (connection.saveData || ['slow-2g', '2g', '3g'].includes(connection.effectiveType))) &&
      !(typeof navigator.deviceMemory === 'number' && navigator.deviceMemory <= 1);
  }
  function anchorOf(target) {
    return target && typeof target.closest === 'function' ? target.closest('a[href]') : null;
  }
  function eligibleUrl(anchor) {
    if (!anchor || !anchor.isConnected ||
        anchor.hasAttribute('download') ||
        anchor.closest('[data-no-prefetch], [aria-disabled="true"]') ||
        (anchor.target && anchor.target.toLowerCase() !== '_self') ||
        /(?:^|\s)(?:nofollow|sponsored|external)(?:\s|$)/i.test(anchor.rel || '')) return null;
    let url;
    try { url = new URL(anchor.href, location.href); } catch (_) { return null; }
    if (url.origin !== location.origin ||
        url.username || url.password || url.search || url.hash ||
        !publicPath(url.pathname) ||
        url.pathname.replace(/\/$/, '') === location.pathname.replace(/\/$/, '')) return null;
    return url.href;
  }
  function cancelPending() {
    if (timer !== null) clearTimeout(timer);
    timer = null;
    pending = null;
  }
  function hint(anchor) {
    const url = eligibleUrl(anchor);
    if (!url || !eligibleConnection() || attempted.has(url) || attempted.size >= maxHints) return;
    // Do not add our rules if an independent feature has inserted its own.
    if (document.querySelector('script[type="speculationrules"]:not([data-cg-intent-v167])')) return;
    attempted.add(url);
    const script = document.createElement('script');
    script.type = 'speculationrules';
    script.setAttribute('data-cg-intent-v167', '');
    script.textContent = JSON.stringify({
      prefetch: [{source: 'list', urls: [url], eagerness: 'immediate'}]
    });
    document.head.appendChild(script);
    setTimeout(() => script.remove(), expireMs);
  }

  document.addEventListener('pointerover', (event) => {
    if (!event.isTrusted || event.pointerType !== 'mouse' || event.buttons !== 0 ||
        !eligibleConnection() || attempted.size >= maxHints) return;
    const anchor = anchorOf(event.target);
    if (anchor === pending) return;
    cancelPending();
    if (!eligibleUrl(anchor)) return;
    pending = anchor;
    timer = setTimeout(() => {
      const next = pending;
      cancelPending();
      hint(next);
    }, dwellMs);
  }, {passive: true});
  document.addEventListener('pointerout', (event) => {
    if (!pending || anchorOf(event.target) !== pending) return;
    if (anchorOf(event.relatedTarget) !== pending) cancelPending();
  }, {passive: true});
  // Touch/pen press (or a mouse click without hover) may provide a smaller head start.
  document.addEventListener('pointerdown', (event) => {
    if (!event.isTrusted || !event.isPrimary || event.button !== 0 ||
        event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    const anchor = anchorOf(event.target);
    cancelPending();
    hint(anchor);
  }, {passive: true});
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState !== 'visible') cancelPending();
  });
})();
