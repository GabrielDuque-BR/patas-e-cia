const botao = document.querySelector('.menu-btn');
const menu = document.querySelector('.menu');
botao.addEventListener('click', function () {
    menu.classList.toggle('visivel');
    botao.setAttribute('aria-expanded', menu.classList.contains('visivel'));
});
