(() => {
  const $ = selector => document.querySelector(selector);
  const theme = $('#darkSwitch');
  const menu = $('.menu-toggle');
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const system = matchMedia('(prefers-color-scheme: dark)');
  function watch(query, callback) {
    if (query.addEventListener) query.addEventListener('change', callback);
    else query.addListener(callback);
  }
  const banner = $('#banner');
  if (banner) {
    try { banner.hidden = localStorage.getItem('alert-box') === 'closed'; }
    catch (_) { banner.hidden = false; }
    banner.addEventListener('click', event => {
      if (!event.target.closest('button,a')) return;
      banner.hidden = true;
      try { localStorage.setItem('alert-box', 'closed'); } catch (_) {}
    });
  }
  const apply = mode => {
    document.body.dataset.theme = mode;
    theme.setAttribute('aria-pressed', String(mode === 'dark'));
    $('meta[name="theme-color"]').content = getComputedStyle(document.body).getPropertyValue('--paper').trim();
  };
  apply(document.body.dataset.theme);
  let mode = document.body.dataset.theme;
  theme.onclick = () => {
    mode = mode === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem('darkSwitch', mode); } catch (_) {}
    if (motion.matches || !document.startViewTransition) return apply(mode);
    const rect = theme.getBoundingClientRect();
    const x = rect.left + rect.width / 2;
    const y = rect.top + rect.height / 2;
    const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
    const root = document.documentElement;
    root.style.setProperty('--theme-origin', `${x}px ${y}px`);
    root.style.setProperty('--theme-radius', `${Math.ceil(radius)}px`);
    document.startViewTransition(() => apply(mode));
  };
  watch(system, () => {
    try { if (localStorage.getItem('darkSwitch')) return; } catch (_) {}
    mode = system.matches ? 'dark' : 'light';
    apply(mode);
  });
  menu.hidden = false;
  const open = () => menu.getAttribute('aria-expanded') === 'true';
  const toggle = state => menu.setAttribute('aria-expanded', String(state));
  menu.onclick = () => toggle(!open());
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && open()) { toggle(false); menu.focus(); }
  });
  document.addEventListener('click', e => { if (!menu.contains(e.target)) toggle(false); });
  $('.site-nav').addEventListener('focusout', e => {
    if (!e.currentTarget.contains(e.relatedTarget)) toggle(false);
  });

  function replay(button) {
    const text = button.dataset.text;
    if (motion.matches || button.dataset.playing) return;
    button.dataset.playing = '1';
    const start = performance.now();
    let last = -1;
    function frame(now) {
      const tick = Math.floor((now - start) / 55);
      if (tick >= 16 || motion.matches) {
        button.textContent = text;
        delete button.dataset.playing;
        return;
      }
      if (last !== tick) {
        last = tick;
        button.textContent = Array.from(text, (c, i) => i < tick * text.length / 16 || c === '，' ? c : text[Math.floor(Math.random() * text.length)]).join('');
      }
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  function initSidebar(side) {
    const toggle = $('.sidebar-toggle');
    if (!side || !toggle) return;
    const row = side.parentElement;
    toggle.hidden = false;
    toggle.onclick = () => {
      const body = content || row.firstElementChild;
      const anchor = Array.from(body.children).find(el => el.getBoundingClientRect().bottom >= 88) || $('.post-near') || body;
      const before = anchor.getBoundingClientRect().top;
      const closed = row.classList.toggle('sidebar-closed');
      toggle.setAttribute('aria-expanded', String(!closed));
      toggle.title = closed ? '展开侧栏' : '收起侧栏';
      toggle.setAttribute('aria-label', toggle.title);
      window.scrollBy({top: anchor.getBoundingClientRect().top - before, behavior: 'instant'});
      update();
      if (!closed) follow();
    };
    const content = $('.single-post .post-content');
    const toc = $('#toc');
    const narrow = matchMedia('(max-width:991px)');
    const progress = $('.read-progress');
    const headings = Array.from(content?.querySelectorAll('h2,h3') || []);
    const groups = [];
    const details = document.createElement('details');
    const label = document.createElement('summary');
    label.textContent = '文章目录';
    details.append(label);
    let parent;
    const entries = headings.map((heading, i) => {
      const target = heading.querySelector('a[id]') || heading;
      if (!target.id) target.id = `section-${i + 1}`;
      const link = document.createElement('a');
      link.href = '#' + encodeURIComponent(target.id);
      link.textContent = heading.textContent.trim();
      link.onclick = () => { if (narrow.matches) details.open = false; };
      if (heading.localName === 'h3' && parent) {
        if (!parent.children) {
          const children = document.createElement('div');
          children.id = `toc-children-${i}`;
          children.className = 'toc-children';
          children.hidden = true;
          const button = document.createElement('button');
          button.type = 'button';
          button.setAttribute('aria-label', `${parent.link.textContent} 子目录`);
          button.setAttribute('aria-controls', children.id);
          button.setAttribute('aria-expanded', 'false');
          parent.row.append(button);
          details.append(children);
          parent.children = children;
          parent.expand = open => {
            children.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
          };
          const group = parent;
          groups.push(group);
          button.onclick = () => group.expand(children.hidden);
        }
        parent.children.append(link);
        return { link, group: parent };
      }
      const row = document.createElement('div');
      row.className = 'toc-row';
      row.append(link);
      details.append(row);
      const group = { link, row };
      if (heading.localName === 'h2') parent = group;
      return { link, group };
    });

    let active;
    let atEnd = false;
    function follow() {
      if (narrow.matches || !details.open || !active || !side.clientHeight) return;
      const link = active.link.getBoundingClientRect();
      const rail = side.getBoundingClientRect();
      const top = rail.top + label.offsetHeight + 12;
      const bottom = rail.bottom - 12;
      const delta = link.top < top ? link.top - top : Math.max(0, link.bottom - bottom);
      if (delta) side.scrollBy({ top: delta, behavior: motion.matches ? 'instant' : 'smooth' });
    }
    function update() {
      if (progress && content) {
        const rect = content.getBoundingClientRect();
        const ratio = (innerHeight - rect.top) / Math.max(1, rect.height);
        progress.style.transform = `scaleX(${Math.max(0, Math.min(1, ratio))})`;
      }
      const end = scrollY + innerHeight >= document.documentElement.scrollHeight - 2;
      let i = headings.length - 1;
      if (!end) while (i > 0 && headings[i].getBoundingClientRect().top > 130) i--;
      const next = entries[i];
      if (active !== next) {
        if (active?.group !== next.group) {
          groups.forEach(group => group.expand(group === next.group));
        }
        active?.link.removeAttribute('aria-current');
        active = next;
        active.link.setAttribute('aria-current', 'location');
        follow();
      }
      if (end && !atEnd && !narrow.matches) {
        side.scrollTo({ top: side.scrollHeight, behavior: motion.matches ? 'instant' : 'smooth' });
      } else if (!end && atEnd) follow();
      atEnd = end;
    }
    function place() {
      if (entries.length) {
        if (narrow.matches) content.before(toc);
        else side.prepend(toc);
        details.open = !narrow.matches;
      }
      update();
    }
    if (entries.length) {
      toc.append(details);
      toc.hidden = false;
      details.addEventListener('toggle', follow);
    }
    watch(narrow, place);
    place();
    addEventListener('scroll', update, {passive:true});
    addEventListener('resize', update);
    addEventListener('load', update);
  }

  function initReading() {
    const code = $('#wechat-mini');
    const trigger = $('[aria-controls="wechat-mini"]');
    if (trigger && code?.showModal) {
      trigger.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        code.showModal();
      });
      code.querySelector('button').onclick = () => code.close();
      code.addEventListener('click', event => {
        if (event.target !== code) return;
        const rect = code.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right ||
            event.clientY < rect.top || event.clientY > rect.bottom) code.close();
      });
    }
    initSidebar($('.sidebar'));
    document.querySelectorAll('.post-content a[href="https://idealclover.top/feed"],.post-content a[href="/feed"]').forEach(link => {
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
    });
    document.querySelectorAll('.network').forEach(group => {
      function load() {
        if (!group.open) return;
        group.removeEventListener('toggle',load);
        group.querySelectorAll('[data-url]').forEach(link => {
          fetch(link.dataset.url).then(response => response.json()).then(data => {
            const count = link.dataset.query.split('.').slice(1).reduce((obj,key) => obj?.[key],data);
            if (data.failed || !Number.isSafeInteger(count) || count < 0) return;
            const number = link.querySelector('.shield-number');
            number.textContent = String(count);
            number.removeAttribute('title');
          }).catch(() => {});
        });
      }
      group.addEventListener('toggle',load);
      load();
    });
  }
  document.addEventListener('DOMContentLoaded', () => {
    const search = $('.search-toggle');
    const input = $('.ins-search .ins-search-input');
    if (search && window.ExSearchConfig && input) {
      input.setAttribute('aria-label', '全文搜索');
      input.placeholder = '搜索文章标题和正文';
      $('.ins-search-container').setAttribute('role', 'dialog');
      $('.ins-search-container').setAttribute('aria-label', '搜索');
      // ExSearch listens to focus as well as click. Only forward explicit activation.
      const trigger = document.createElement('span');
      trigger.className = 'search-form-input';
      trigger.hidden = true;
      document.body.append(trigger);
      search.onclick = () => trigger.click();
      search.hidden = false;
    }
    const back = $('.turn-up');
    const showBack = () => back?.classList.toggle('active', scrollY > innerHeight / 2);
    showBack();
    addEventListener('scroll', showBack, {passive:true});
    addEventListener('resize', showBack);
    const title = document.title;
    let titleTimer;
    document.addEventListener('visibilitychange', () => {
      clearTimeout(titleTimer);
      document.title = document.hidden ? '|ω･) 哎呦~页面不见了~' : '(/≧▽≦)/ 呦吼~肥来啦！';
      if (!document.hidden) titleTimer = setTimeout(() => { document.title = title; }, 1000);
    });
    if (location.origin === 'https://idealclover.top' && 'serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js').catch(error => console.warn('Service worker:', error));
    }
    document.querySelectorAll('.scramble').forEach(button => {
      button.dataset.text = button.textContent;
      button.onclick = () => replay(button);
      replay(button);
    });
    const clock = $('#span_dt_dt');
    if (clock) {
      const tick = () => {
        const s = Math.floor((Date.now() - new Date('2017-05-24T13:14:15+08:00').getTime()) / 1000);
        clock.textContent = `博客已悄悄运行 ${Math.floor(s/86400)} 天 ${Math.floor(s/3600)%24} 小时 ${Math.floor(s/60)%60} 分 ${s%60} 秒`;
      };
      tick(); setInterval(tick, 1000);
    }
    if (!document.querySelector('.portal')) initReading();
  });
})();
