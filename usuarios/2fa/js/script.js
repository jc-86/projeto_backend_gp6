var perguntas = [
    "1 - Qual o nome da sua mãe?",
    "2 - Qual o seu CEP?",
    "3 - Qual a sua data de nascimento?"
];

var sorteio = Math.floor(Math.random() * perguntas.length);
var perguntaSelecionada = perguntas[sorteio];

document.getElementById('pergunta').innerText = perguntaSelecionada;
document.getElementById('perguntaCampo').value = perguntaSelecionada;


function validacao() {
    var resposta = document.getElementById('resposta').value;
   
    var repostaRegex = /^(?=.*[a-z])[a-zA-Z][0-9][-/]{6,10}$/;
    

    if (resposta === "") {
        $("#msg-error").html('<div class="erro" role="alert">O campo não pode estar vazio.</div>');
        return false;
    }

    
    return true;
}