function menuShow() {
    let menuMobile = document.querySelector('.mobile-menu')
    if (menuMobile.classList.contains('open')) {
        menuMobile.classList.remove('open')
        document.querySelector('.icon').src = "../menu_telecall/imagens/menu_white_36dp.svg"
    } else {
        menuMobile.classList.add('open')
        document.querySelector('.icon').src = "../menu_telecall/imagens/close_white_36dp.svg"
    }
}


function logout() {
    
    window.location.href = "/projeto/usuarios/logout.php";
    document.getElementById('hidden').style.display = 'none';
}