const form = document.querySelector("#form");
const nameInput = document.querySelector("#name");
const dateInput = document.querySelector("#birthdate");
const motherNameInput = document.querySelector("#motherName");
const genderSelect = document.querySelector("#gender");
const cpfInput = document.getElementById("cpf");
const complementInput = document.querySelector("#complement");
const emailInput = document.querySelector("#email");
const telCelInput = document.querySelector("#telCel");
const telFixInput = document.querySelector("#telFix");
const loginInput = document.querySelector("#login");
const passwordInput = document.querySelector("#password");
const confirmPasswordInput = document.querySelector("#confirmPassword");

//validação cep
const cepInput = document.getElementById('cep');
const addressInput = document.getElementById('address');
const addressNumberInput = document.getElementById('addressNumber');
const neighborhoodInput = document.getElementById('neighborhood');
const cityInput = document.getElementById('city');
const ufInput = document.getElementById('uf');

//pop-ups
const modalFail = document.getElementById("fail");
const modalSuccess = document.getElementById("success");
const buttonCloseFail = document.getElementById("closeButtonFail");
const buttonCloseSuccess = document.getElementById("closeButtonSuccess");

cepInput.addEventListener('blur', () => {

    let cep = cepInput.value;

    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(resposta => resposta.json())
        .then(json => {
            addressInput.value = json.logradouro;
            neighborhoodInput.value = json.bairro;
            cityInput.value = json.localidade;
            ufInput.value = json.uf;
        })
})

function showErrorPopUp(texto) {
    modalFail.show();
    document.getElementById("demo").innerHTML = texto;
    buttonCloseFail.onclick = () => {
        modalFail.close()
    }
}

function showSuccessPopUp() {
    modalSuccess.show();
    buttonCloseSuccess.onclick = () => {
        modalSuccess.close()
    }
}

//validação formulário
form.addEventListener("submit", (event) => {
    event.preventDefault();

    //Nome
    if (nameInput.value === "") {
        // alert("Por favor, preencha o seu nome.");
        showErrorPopUp("Nome não informado!");
        return;
    }

    //Data de Nascimento
    if (dateInput.value === "") {
        showErrorPopUp("Data de Nascimento inválida!");
        // alert("Por favor, preencha a data de nascimento");
        return;
    }

    //Nome da mãe
    if (motherNameInput.value === "") {
        showErrorPopUp("Nome da mãe inválido!");
        return;
    }

    //Sexo
    if (genderSelect.value === "") {
        showErrorPopUp("Gênero não selecionado!");
        return;
    }

    //CPF
    function CpfValido(cpf) {
        if (cpf == "00000000000") return false;

        cpf = cpf.replace(/[^\d]+/g, '');

        if (cpf.length != 11) return false;

        var soma = 0;
        var resto;

        for (i = 1; i <= 9; i++) {
            soma = soma + (parseInt(cpf.substring(i - 1, i)) * (11 - i));
        }

        resto = (soma * 10) % 11;
        if ((resto == 10) || (resto == 11))
            resto = 0;

        if (resto != parseInt(cpf.substring(9, 10)))
            return false;

        soma = 0;
        for (i = 1; i <= 10; i++) {
            soma = soma + (parseInt(cpf.substring(i - 1, i)) * (12 - i))
        };

        resto = (soma * 10) % 11;
        if ((resto == 10) || (resto == 11))
            resto = 0;

        if (resto != parseInt(cpf.substring(10, 11)))
            return false;

        return true;
    }

    if (!CpfValido(cpfInput.value)) {
        showErrorPopUp("O CPF informado não é válido!");
        return;
    }

    //E-mail
    if (emailInput.value === "") {
        showErrorPopUp("E-mail não informado!");
        return;
    }

    function isEmailValid(email) {
        const emailRegex = new RegExp(
            /^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z]{2,}$/
        );

        if (emailRegex.test(email)) {
            return true;
        }

        return false;
    }

    if (!isEmailValid(emailInput.value)) {
        showErrorPopUp("E-mail inválido!");
        return;
    }

    //Telefone celular
    if (telCelInput.value === "") {
        showErrorPopUp("Telefone celular não informado!");
        return;
    }

    function isTelCelValid(cel) {

        cel = cel.replace(/\((\+[0-9]{2})\)/, '');

        const telCelRegex = new RegExp(
            /([0-9]{2})\s([0-9]{5}\-[0-9]{4})/
        );

        if (telCelRegex.test(cel)) {
            return true;
        }

        return false;
    }

    if (!isTelCelValid(telCelInput.value)) {
        showErrorPopUp("Telefone celular inválido!");
        return;
    }

    //Telefone fixo
    if (telFixInput.value === "") {
        showErrorPopUp("Telefone fixo não informado!");
        return;
    }

    function isTelFixValid(cel) {

        cel = cel.replace(/\((\+[0-9]{2})\)/, '');

        const telFixRegex = new RegExp(
            /([0-9]{2})\s([0-9]{4}\-[0-9]{4})/
        );

        if (telFixRegex.test(cel)) {
            return true;
        }

        return false;
    }

    if (!isTelFixValid(telFixInput.value)) {
        showErrorPopUp("Telefone fixo inválido!");
        return;
    }

    //cep
    if (cepInput.value === "") {
        showErrorPopUp("CEP não informado!");
        return;
    }

    if (addressNumberInput.value === "") {
        showErrorPopUp("Número não informado!");
        return;
    }

    if (complementInput.value === "") {
        showErrorPopUp("Complemento não informado!");
        return;
    }

    //login
    if (loginInput.value == "") {
        showErrorPopUp("Login não informado!");
        return;
    }

    if (loginInput.value.length != 6) {
        showErrorPopUp("Login inválido!");
        return;
    }

    //senha 
    if (passwordInput.value === "") {
        showErrorPopUp("Senha não informada!");
        return;
    }

    function validatePassword(password, minDigits) {
        if (password.length >= minDigits) {
            return true
        }

        return false;
    }

    if (!validatePassword(passwordInput.value, 8)) {
        showErrorPopUp("Senha inválida");
        return;
    }

    //confirma senha
    if (confirmPasswordInput.value === "") {
        showErrorPopUp("Senha não foi confirmada!");
        return;
    }

    if (confirmPasswordInput.value != passwordInput.value) {
        showErrorPopUp("As senha não batem!");
        return;
    }

    //envia o formulário
    showSuccessPopUp();
    // form.submit();
    
})
