document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.site-header');
  const burger = document.querySelector('.burger');
  const hero = document.querySelector('.hero');

  if (!header || !burger) return;

  burger.addEventListener('click', function () {
    header.classList.toggle('site-header--menu-open');
    console.log('hello')
    if (hero) {
      hero.classList.toggle('hero--hidden');
    }
  });
});