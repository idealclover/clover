if (window.pangu) pangu.spacingElementById('main');
if (window.LazyLoad) window.lazyLoadInstance = new LazyLoad();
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
  jQuery('p img').each(function () {
    if (this.closest('a') || this.getAttribute('type') === 'memo') return;
    const src = this.dataset.src || this.currentSrc || this.src;
    if (!src) return;
    jQuery(this).wrap(jQuery('<a>', { href: src, 'data-fancybox': 'fancybox', 'data-caption': jQuery('<span>').text(this.alt).html() }));
  });
  jQuery('[data-fancybox]').fancybox();
}
