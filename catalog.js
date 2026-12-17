(function () {
  const cards   = Array.from(document.querySelectorAll('.book-card'));
  const counter = document.getElementById('visible-counter');
  const toggle  = document.getElementById('toggle-desc');
  if (!counter) return;

  function updateCounter() {
    const visible = cards.filter(c => !c.classList.contains('is-hidden')).length;
    counter.textContent = String(visible);
  }
  updateCounter();

  if (toggle) {
    let hidden = false;
    toggle.addEventListener('click', () => {
      hidden = !hidden;
      cards.forEach(card => {
        const desc = card.querySelector('.book-excerpt');
        if (desc) desc.hidden = hidden;
      });
      toggle.textContent = hidden ? 'Показать описания' : 'Скрыть описания';
    });
  }
})();