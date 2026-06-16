document.getElementById('open_btn').addEventListener('click', function (){
    document.getElementById('sidebar').classList.toggle('open-sidebar');
});

//Mostar imagem Mer........................................

const linkmer = document.getElementById('linkMer');
const imagemmer = document.getElementById('mer');

let estaVisivelmer = false;

linkmer.addEventListener('click', function() {
    if (estaVisivelmer) {
        imagemmer.style.display = 'none';
      
        
    } else {
        imagemmer.style.display = 'block';
        imagemder.style.display = 'none';
        imagemml.style.display = 'none';
        
    }
    estaVisivelmer = !estaVisivelmer;
});

//Mostar imagem Der........................................


const linkder = document.getElementById('linkDer');
const imagemder = document.getElementById('der');

let estaVisivelder = false;

linkder.addEventListener('click', function() {
    if (estaVisivelder) {
        imagemder.style.display = 'none';
        
    } else {
        imagemder.style.display = 'block';
        imagemmer.style.display = 'none';
        imagemml.style.display = 'none';
        
    }
    estaVisivelder = !estaVisivelder;
});

//Mostar imagem Ml........................................


const linkml = document.getElementById('linkMl');
const imagemml = document.getElementById('ml');

let estaVisivelml = false;

linkml.addEventListener('click', function() {
    if (estaVisivelml) {
        imagemml.style.display = 'none';
        
    } else {
        imagemml.style.display = 'block';
        imagemder.style.display = 'none';
        imagemmer.style.display = 'none';
        
    }
    estaVisivelml = !estaVisivelml;
});

