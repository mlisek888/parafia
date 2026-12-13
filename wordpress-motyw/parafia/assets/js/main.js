// Menu mobilne
(function () {
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  function loadScript(src) {
    return new Promise(function (ok, fail) {
      if (window.html2pdf) return ok();
      var s = document.createElement('script');
      s.src = src; s.onload = ok; s.onerror = fail;
      document.head.appendChild(s);
    });
  }

  // Pobierz PDF / Drukuj / Udostępnij / Wyślij
  document.querySelectorAll('.toolbar').forEach(function (bar) {
    var msg = bar.querySelector('.toolbar-msg');
    var say = function (t) { if (msg) { msg.textContent = t; setTimeout(function () { msg.textContent = ''; }, 4000); } };
    var url = location.href.split('#')[0];
    var area = bar.nextElementSibling && bar.nextElementSibling.classList.contains('pdf-area') ? bar.nextElementSibling : document.querySelector('.pdf-area');

    var pdf = bar.querySelector('[data-action="pdf"]');
    if (pdf) pdf.addEventListener('click', function () {
      if (!area) return window.print();
      var file = pdf.dataset.file || 'parafia.pdf';
      pdf.disabled = true; say('Przygotowuję PDF…');
      loadScript((window.PARAFIA && PARAFIA.html2pdf) || '').then(function () {
        area.classList.add('pdf-export');
        return html2pdf().set({
          margin: [12, 12, 12, 12],
          filename: file,
          image: { type: 'jpeg', quality: 0.95 },
          html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
          pagebreak: { mode: ['css', 'legacy'], avoid: ['tr', 'li'] }
        }).from(area).save();
      }).then(function () { say(''); }).catch(function () {
        say('Nie udało się — otwieram drukowanie.'); window.print();
      }).finally(function () { area.classList.remove('pdf-export'); pdf.disabled = false; });
    });

    var pr = bar.querySelector('[data-action="print"]');
    if (pr) pr.addEventListener('click', function () { window.print(); });

    var mail = bar.querySelector('[data-action="mail"]');
    if (mail) mail.href += '&body=' + encodeURIComponent(url);

    var share = bar.querySelector('[data-action="share"]');
    if (share) share.addEventListener('click', function () {
      var title = share.dataset.title || document.title;
      if (navigator.share) { navigator.share({ title: title, url: url }).catch(function () {}); return; }
      if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function () { say('Link skopiowany do schowka.'); }, function () { say(url); });
      } else { say(url); }
    });
  });
})();
