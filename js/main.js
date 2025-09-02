// Lógica para mostrar/esconder campos nos formulários
function toggleFields() {
    const tipo = document.getElementById('tipo') ? document.getElementById('tipo').value : null;
    const estado = document.getElementById('estado') ? document.getElementById('estado').value : null;

    if (tipo && document.getElementById('nomeMae-field')) {
        document.getElementById('nomeMae-field').style.display = (tipo === 'cria') ? 'block' : 'none';
    }

    if (estado && document.getElementById('troca-field')) {
        document.getElementById('troca-field').style.display = (estado === 'trocado') ? 'block' : 'none';
    }
}

// Lógica para carregar bois por pasto (usando AJAX)
function loadBoisByPasto(pasto) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', `gerenciar_gado.php?pasto=${pasto}&ajax=true`, true);
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById('bois-listagem').innerHTML = this.responseText;
        }
    };
    xhr.send();
}

document.addEventListener('DOMContentLoaded', () => {
    toggleFields();
    
    // Adiciona evento de mudança aos selects de tipo e estado
    const tipoSelect = document.getElementById('tipo');
    const estadoSelect = document.getElementById('estado');
    if (tipoSelect) tipoSelect.addEventListener('change', toggleFields);
    if (estadoSelect) estadoSelect.addEventListener('change', toggleFields);
});