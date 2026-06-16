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

    function validacao() {
        var login = document.getElementById('login').value;
        var senha = document.getElementById('senha').value;

        var loginRegex = /^(?=.*[a-z])[a-zA-Z]{6,6}$/;
        var senhaRegex = /^(?=.*[a-z])[a-zA-Z]{8,8}$/;

        if (login === "" || senha === "") {
            $("#msg-error").html('<div class="erro" role="alert">Os campos não podem estar vazios.</div>');
            return false;
        }

        if (!loginRegex.test(login)) {
            $("#msg-error").html('<div class="erro" role="alert">O Login deve ter 6 caracteres alfabéticos.</div>');
            return false;
        }

        if (!senhaRegex.test(senha)) {
            $("#msg-error").html('<div class="erro" role="alert">A senha deve 8 caracteres alfabéticos.</div>');	
            
            return false;
        }

        return true;
    }
