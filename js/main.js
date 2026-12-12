// Menu mobilne
const toggle = document.querySelector('.nav-toggle');
const nav = document.getElementById('menu');
if (toggle && nav) {
  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
  });
}

// Drukuj / udostępnij / wyślij
document.querySelectorAll('.toolbar').forEach((bar) => {
  const msg = bar.querySelector('.toolbar-msg');
  const say = (t) => { if (msg) { msg.textContent = t; setTimeout(() => (msg.textContent = ''), 4000); } };
  const url = location.href.split('#')[0];

  bar.querySelector('[data-action="print"]')?.addEventListener('click', () => window.print());

  const mail = bar.querySelector('[data-action="mail"]');
  if (mail) mail.href += '&body=' + encodeURIComponent(url);

  bar.querySelector('[data-action="share"]')?.addEventListener('click', async (e) => {
    const title = e.currentTarget.dataset.title || document.title;
    if (navigator.share) {
      try { await navigator.share({ title, url }); } catch (_) { /* anulowano */ }
      return;
    }
    try {
      await navigator.clipboard.writeText(url);
      say('Link skopiowany do schowka.');
    } catch (_) {
      say(url);
    }
  });
});
