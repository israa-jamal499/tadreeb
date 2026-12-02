/* منصة التدريب الميداني — تفاعلات بسيطة بدون مكتبات */
(() => {
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];

  // ظهور العناصر عند التمرير
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: .12 });
  $$('.reveal').forEach(el => io.observe(el));

  // عدّاد الأرقام
  const cio = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    const el = e.target, end = parseFloat(el.dataset.count) || 0; let t0;
    const step = t => { t0 ??= t; const p = Math.min((t - t0) / 1200, 1);
      el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); };
    requestAnimationFrame(step); cio.unobserve(el);
  }), { threshold: .5 });
  $$('[data-count]').forEach(el => cio.observe(el));

  // تأكيد قبل الإجراءات الحساسة
  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  // التبويبات
  $$('[data-tabs]').forEach(box => {
    const heads = $$('.tab-heads button', box);
    const open = id => {
      heads.forEach(h => h.classList.toggle('on', h.dataset.tab === id));
      $$('.tab-body', box).forEach(b => b.classList.toggle('on', b.id === id));
      history.replaceState(null, '', '#' + id);
    };
    heads.forEach(h => h.addEventListener('click', () => open(h.dataset.tab)));
    const hash = location.hash.slice(1);
    if (hash && heads.some(h => h.dataset.tab === hash)) open(hash);
  });

  // المحادثة: النزول لآخر رسالة + إرسال بـ Enter
  const thread = document.getElementById('thread');
  if (thread) thread.scrollTop = thread.scrollHeight;
  $$('.chat-form textarea').forEach(t => t.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); if (t.value.trim()) t.form.submit(); }
  }));
})();
