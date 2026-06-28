document.getElementById('taskForm').addEventListener('submit', function(e) {
    let titulo = document.getElementById('titulo').value;
    let fecha = new Date(document.getElementById('fecha').value);
    let hoy = new Date();
    hoy.setHours(0,0,0,0);
    let errorDiv = document.getElementById('mensajeError');
    
    errorDiv.innerHTML = "";

    if (titulo.length < 5) {
        e.preventDefault();
        errorDiv.innerHTML += "El título debe tener al menos 5 caracteres.<br>";
    }

    if (fecha < hoy) {
        e.preventDefault();
        errorDiv.innerHTML += "La fecha no puede ser anterior a hoy.<br>";
    }
});