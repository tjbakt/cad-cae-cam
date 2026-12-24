/* Общее поведение слайдов (подключается перед app.js) */
document.querySelectorAll('.slide').forEach(s => {
  // Заголовок из titles.php для слайдов 2+, кроме заглушек
  if (s.dataset.n === '1' || s.querySelector('.placeholder')) return;
  const h = document.createElement('h2');
  h.dataset.ru = s.dataset.titleRu;
  h.dataset.uz = s.dataset.titleUz;
  h.textContent = h.dataset.ru;
  s.prepend(h);
});

document.addEventListener('click', e => {
  const b = e.target.closest('.q button');
  if (!b) return;
  b.parentNode.querySelectorAll('button').forEach(x => x.classList.remove('y', 'n'));
  b.classList.add(b.dataset.ok === '1' ? 'y' : 'n');
});
