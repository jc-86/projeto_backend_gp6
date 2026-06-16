const cepInput = document.getElementById('cep');
const addressInput = document.getElementById('address');
const addressNumberInput = document.getElementById('addressNumber');
const neighborhoodInput = document.getElementById('neighborhood');
const cityInput = document.getElementById('city');
const ufInput = document.getElementById('uf');


cepInput.addEventListener('blur', ()=> {

    let cep = cepInput.value;
    if (cep.length !== 8) {
        return;
    }

    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(resposta => resposta.json())
        .then(json => {
            addressInput.value = json.logradouro;
            neighborhoodInput.value = json.bairro;
            cityInput.value = json.localidade;
            ufInput.value = json.uf;

            addressNumberInput.focus()
        })
})