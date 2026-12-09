// Show two notices on desktop and one on mobile, including wrapped text.
document.addEventListener('DOMContentLoaded', () => {
  const list = document.querySelector('.yafuso_notice_list_029');
  if (!list) return;
  const items = [...list.children];
  const mobile = window.matchMedia('(max-width: 896px)');
  const updateHeight = () => {
    const last = items[Math.min(mobile.matches ? 1 : 2, items.length) - 1];
    if (!last) return;
    const height = last.getBoundingClientRect().bottom - items[0].getBoundingClientRect().top;
    list.style.setProperty('--yafuso_notice_height', `${Math.ceil(height)}px`);
  };
  const observer = new ResizeObserver(updateHeight);
  items.forEach(item => observer.observe(item));
  mobile.addEventListener('change', updateHeight);
  document.fonts.ready.then(updateHeight);
  updateHeight();
});
