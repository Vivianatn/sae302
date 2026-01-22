(function () {
  const modal = document.getElementById('createModal');
  if (!modal) return;

  const url = new URL(window.location.href);
  const shouldOpen = url.searchParams.get('create') === '1';

  function openModal() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';

    const u = new URL(window.location.href);
    u.searchParams.delete('create');
    window.history.replaceState({}, '', u.toString());
  }

  if (shouldOpen) openModal();

  modal.addEventListener('click', (e) => {
    const t = e.target;
    if (t && t.dataset && t.dataset.close === '1') closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
  });
})();
