if (window.pangu) pangu.spacingElementById('main');
if (window.jQuery && jQuery.fn.popover) jQuery('[data-toggle="popover"]').popover();

// Keep the original code as the clipboard source, independent of line numbers.
const sources = new WeakMap();
document.querySelectorAll('pre > code').forEach(code => {
  const source = code.textContent;
  const pre = code.parentElement;
  pre.classList.add('code-toolbar');
  const toolbar = document.createElement('div');
  toolbar.className = 'toolbar';
  const label = document.createElement('span');
  toolbar.append(label);
  if (window.ClipboardJS) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'btn-copycode';
    button.textContent = 'Copy';
    sources.set(button, source);
    toolbar.append(button);
  }
  pre.append(toolbar);
  if (window.hljs) hljs.highlightBlock(code);
  const language = Array.from(code.classList).find(name => name.startsWith('language-'));
  label.textContent = language ? language.slice(9) : code.result?.language || '';
  const lines = document.createElement('ul');
  lines.className = 'code-lines';
  lines.setAttribute('aria-hidden', 'true');
  for (let i = 0; i < source.replace(/\n$/, '').split('\n').length; i++) {
    lines.append(document.createElement('li'));
  }
  pre.prepend(lines);
});
if (window.ClipboardJS) {
  const clipboard = new ClipboardJS('.btn-copycode', { text: button => sources.get(button) });
  clipboard.on('success', event => {
    event.trigger.textContent = 'Copied!';
    setTimeout(() => { event.trigger.textContent = 'Copy'; }, 2000);
    event.clearSelection();
  });
}

if (window.jQuery && jQuery.fn.fancybox) {
  jQuery('p img, .post-content img[data-clover-preview]').each(function () {
    if (this.closest('a, picture') || this.getAttribute('type') === 'memo') return;
    const src = this.dataset.src || this.src;
    if (!src) return;
    jQuery(this).wrap(jQuery('<a>', { href: src, 'data-fancybox': 'fancybox', 'data-caption': jQuery('<span>').text(this.alt).html() }));
  });
  jQuery('[data-fancybox]').fancybox();
}

function loadLazyImages(container) {
  container.querySelectorAll('img.lazy[data-src]:not([src])').forEach(img => {
    img.loading = 'lazy';
    img.src = img.dataset.src;
  });
}
loadLazyImages(document);

function prepareArticleImages() {
  const images = document.querySelectorAll('.post-content img[data-clover-image]');
  if (!images.length) return;

  const savingData = () => navigator.connection?.saveData || matchMedia('(prefers-reduced-data: reduce)').matches;
  const visible = img => !img.closest('details:not([open]), .collapse:not(.show), [hidden], dialog:not([open])') && img.getClientRects().length;
  const pending = [];
  for (const img of images) {
    if (img.complete || !visible(img)) continue;
    const rect = img.getBoundingClientRect();
    if (rect.top < innerHeight && rect.bottom > 0) {
      img.fetchPriority = 'high';
      img.loading = 'eager';
    } else pending.push(img);
  }
  if (!pending.length || savingData()) return;

  const nearby = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
    for (const {target, isIntersecting} of entries) {
      if (!isIntersecting || savingData() || !visible(target)) continue;
      nearby.unobserve(target);
      if (target.complete) continue;
      target.fetchPriority = 'high';
      target.loading = 'eager';
    }
  }, {rootMargin: '500px'}) : null;
  pending.forEach(img => nearby?.observe(img));

  let index = 0;
  function next() {
    if (savingData()) return;
    while (index < pending.length) {
      const img = pending[index++];
      if (img.complete || img.loading === 'eager' || !visible(img)) continue;
      img.fetchPriority = img.getBoundingClientRect().top < innerHeight + 500 ? 'high' : 'low';
      img.loading = 'eager';
      const done = () => {
        nearby?.unobserve(img);
        img.removeEventListener('load', done);
        img.removeEventListener('error', done);
        setTimeout(next, 150);
      };
      img.addEventListener('load', done);
      img.addEventListener('error', done);
      break;
    }
  }
  window.addEventListener('load', () => {
    setTimeout(() => { next(); next(); }, 200);
  }, {once: true});
}
prepareArticleImages();

const picker = document.querySelector('.OwO');
const textarea = document.querySelector('.OwO-textarea');
if (picker && textarea && picker.querySelector('button')) {
  const base = new URL('../../libs/OwO/', document.currentScript.src);
  const button = picker.querySelector('button');
  let loading = false;
  let open = false;
  function loadPicker() {
    if (loading) return;
    loading = true;
    const style = document.createElement('link');
    style.rel = 'stylesheet';
    style.href = new URL('OwO.min.css', base);
    const script = document.createElement('script');
    script.src = new URL('OwO.min.js', base);
    script.onerror = () => {
      loading = false;
      style.remove();
      script.remove();
    };
    script.onload = () => {
      const ready = new MutationObserver(() => {
        ready.disconnect();
        loadLazyImages(picker);
        if (open) picker.querySelector('.OwO-logo').click();
      });
      ready.observe(picker, {childList: true});
      new OwO({
        logo: 'OωO表情', container: picker, target: textarea,
        api: new URL('OwO.json', base).href,
        position: 'down', width: '100%', maxHeight: '250px'
      });
    };
    document.head.append(style, script);
  }
  textarea.addEventListener('focus', loadPicker);
  button.addEventListener('click', () => { open = true; loadPicker(); });
}
