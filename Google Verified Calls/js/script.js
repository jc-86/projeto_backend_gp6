//responsividade do menu
function menuShow() {
  let menuMobile = document.querySelector('.mobile-menu')
  if (menuMobile.classList.contains('open')) {
      menuMobile.classList.remove('open')
      document.querySelector('.icon').src = "imagens/menu_white_36dp.svg"
  } else {
      menuMobile.classList.add('open')
      document.querySelector('.icon').src = "imagens/close_white_36dp.svg"
  }
}

//modo aumento/dimunuição de fonte
var $btnAumentar = $("#btnAumentar");
var $btnDiminuir = $("#btnDiminuir");
var $elemento = $("body #content").find("*"); //encontra todos os elementos dentro do #content
var fonts = [];

function obterTamanhoFonte() {
  for (var i = 0; i < $elemento.length; i++) {
    fonts.push(parseFloat($elemento.eq(i).css('font-size')));
  }
}
obterTamanhoFonte();
$btnAumentar.on('click', function() {
  for (var i = 0; i < $elemento.length; i++) {
    ++fonts[i];
    $elemento.eq(i).css('font-size', fonts[i]);
  }
});

$btnDiminuir.on('click', function() {
  for (var i = 0; i < $elemento.length; i++) {
    --fonts[i];
    $elemento.eq(i).css('font-size', fonts[i]);
  }
});

//modo noturno
const bodyElement = document.querySelector('body');
const darkModeButtonElement = document.querySelector('#darkModeButton');

darkModeButtonElement.addEventListener('click', () => {
  bodyElement.classList.toggle('dark-mode');
});