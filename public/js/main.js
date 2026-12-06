function eliminarTarea(id) {
    if (confirm('¿Eliminar esta tarea?')) {
        fetch(`index.php?action=delete&id=${id}`, { method: 'GET' })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') location.reload();
                else alert('Error al eliminar');
            });
    }
}