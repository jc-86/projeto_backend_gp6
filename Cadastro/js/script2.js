const form = document.querySelector("#form");
const nameInput = document.querySelector("#name");
const dateInput = document.querySelector("#date");
const motherNameInput = document.querySelector("#motherName");
const genderSelect = document.querySelector("#gender");
const emailInput = document.querySelector("#email");
const loginInput = document.querySelector("#login");
const passwordInput = document.querySelector("#password");
const confirmPasswordInput = document.querySelector("#confirmPassword");

/*
const cepInput = document.querySelector("#cep");
const addressInput = document.querySelector("#address");
const neighborhoodInput = document.querySelector("#neighborhood");
const cityInput = document.querySelector("#city");
*/

form.addEventListener("submit",(event)=>{
    event.preventDefault();

    //Nome
    if(nameInput.value === "") {
        alert("Por favor, preencha o seu nome");
        return;
    }

    if(nameInput.value.length < 5) {
        alert("O nome precisa ter no mínino 5 caracteres");
        return;
    }

    if(nameInput.value.length > 8) {
        alert("O nome precisa ter no máximo 8 caracteres");
        return;
    }

    //Data de Nascimento
    if(dateInput.value === "") {
        alert("Por favor, preencha a data de nascimento");
        return;
    }

    //Sexo
    if(genderSelect.value === "") {
        alert("Por favor, selecione o seu gênero!");
        return;
    }

    //Nome Materno
    if(motherNameInput.value === "") {
        alert("Por favor, preencha o nome de sua mãe");
        return;
    }

    //E-mail
    if(emailInput.value === "") {
        alert("Por favor, preencha o seu email");
        return;
    }

    function isEmailValid(email) {
        const emailRegex = new RegExp(
            /^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z]{2,}$/
        );

        if(emailRegex.test(email)) {
            return true;
        }
            
        return false;
    }
    
    if(!isEmailValid(emailInput.value)) {
        alert("Por favor, preencha um email válido");
        return;
    }

    //Login
    if(loginInput.value === "") {
        alert("Por favor, preencha o seu login");
        return;
    }

    if(loginInput.value.length < 6 || loginInput.value.length > 6) {
        alert("O login precisa ter 6 caracteres");
        return;
    }

    //Senha 
    function validatePassword(password, digitsPassword) {
        if(password.length == digitsPassword) {
            return true
        }

        return false;
    }

    if(!validatePassword(passwordInput.value, 8)) {
        alert("A senha precisa ter 8 digitos");
        return;
    }
    
    function verifyPassword(password, confpassword) {
        if(password === confpassword) {
            return true;
        }

        return false;
    }

    if(!verifyPassword(passwordInput.value, confirmPasswordInput.value)) {
        alert("As senhas não batem, tente novamente.");
        return;
    }

    //envia o formulário
    form.submit();
})
/*
cepInput.addEventListener("focusout", ()=> {
    const onlyNumbers = /^[0-9]+$/;
    const cepValid = /^[0-9]{8}$/;

    if(onlyNumbers.test(cepInput.value) || !cepValid(cepInput.value)) {
        throw {cep_error: "CEP Inválido"}
    }
})
*/