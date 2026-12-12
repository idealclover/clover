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
  theme.onclick = () => {
    const mode = document.body.dataset.theme === 'dark' ? 'light' : 'dark';
    apply(mode);
    try { localStorage.setItem('darkSwitch', mode); } catch (_) {}
  };
  watch(system, () => {
    try { if (localStorage.getItem('darkSwitch')) return; } catch (_) {}
    apply(system.matches ? 'dark' : 'light');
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

  function initReading() {
    // ExSearch binds its own click handler before DOMContentLoaded. Keep a native fallback.
    const search = $('.quick-search');
    if (search && window.ExSearchConfig && $('.ins-search .ins-search-input')) {
      $('.search-box').hidden = true;
      search.hidden = false;
    }
    const toc = $('#toc');
    const content = $('.single-post .post-content');
    const progress = $('.read-progress');
    const headings = content && toc ? Array.from(content.querySelectorAll('h2,h3')) : [];
    const links = headings.map((el, i) => {
      const target = el.querySelector('a[id]') || el;
      if (!target.id) target.id = `section-${i + 1}`;
      const link = document.createElement('a');
      link.href = '#' + encodeURIComponent(target.id);
      link.textContent = el.textContent;
      link.className = el.localName;
      link.onclick = () => { if (matchMedia('(max-width:991px)').matches) toc.querySelector('details').open = false; };
      return link;
    });
    if (links.length) {
      const details = document.createElement('details');
      const label = document.createElement('summary');
      label.textContent = '文章目录';
      details.append(label, ...links);
      toc.append(details);
      toc.hidden = false;
      const side = toc.parentElement;
      const narrow = matchMedia('(max-width:991px)');
      const place = () => {
        if (narrow.matches) content.before(toc);
        else side.append(toc);
        details.open = !narrow.matches;
      };
      watch(narrow, place);
      place();
    }
    let active = -1;
    function update() {
      if (progress && content) {
        const rect = content.getBoundingClientRect();
        const ratio = (innerHeight - rect.top) / Math.max(1,rect.height);
        progress.style.transform = `scaleX(${Math.max(0, Math.min(1,ratio))})`;
      }
      let current = -1;
      headings.forEach((h,i) => { if (h.getBoundingClientRect().top <= 130) current = i; });
      if (current === active) return;
      links[active]?.removeAttribute('aria-current');
      active = current;
      links[active]?.setAttribute('aria-current','location');
    }
    if (progress || links.length) {
      update();
      addEventListener('scroll',update,{passive:true});
      addEventListener('resize',update);
      addEventListener('load',update);
    }
    document.querySelectorAll('.network').forEach(group => {
      function load() {
        if (!group.open) return;
        group.removeEventListener('toggle',load);
        group.querySelectorAll('[data-url]').forEach(link => {
          fetch(link.dataset.url).then(response => response.json()).then(data => {
            const count = link.dataset.query.split('.').slice(1).reduce((obj,key) => obj?.[key],data);
            if (!data.failed && Number(count) > 0) link.querySelector('.shield-number').textContent = count;
          }).catch(() => {});
        });
      }
      group.addEventListener('toggle',load);
      load();
    });
  }
  document.addEventListener('DOMContentLoaded', () => {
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
