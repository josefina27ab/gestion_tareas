// fetch_tareas.js — Para el panel de ADMINISTRADOR (index.php)

function showToast(msg, type = 'success') {
    const container = document.getElementById('toastContainer');
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-times-circle';
    const div = document.createElement('div');
    div.className = `toast-msg ${type}`;
    div.innerHTML = `<i class="fas ${icon}"></i> ${msg}`;
    container.appendChild(div);
    setTimeout(() => {
        div.style.opacity = '0'; div.style.transition = 'opacity 0.4s';
        setTimeout(() => div.remove(), 400);
    }, 3500);
}

// Crear tarea
const form = document.getElementById('formTarea');
if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnGuardar');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;

        const formData = new FormData(form);
        const response = await fetch('index.php?action=crear', { method: 'POST', body: formData });
        const data = await response.json();

        if (data.status === 'success') {
            showToast('Tarea creada correctamente.');
            window.location.reload();
        } else {
            showToast(data.message || 'Error al guardar la tarea.', 'error');
            btn.innerHTML = orig; btn.disabled = false;
        }
    });
}

// Eliminar tarea
async function eliminarTarea(id) {
    if (!confirm('¿Eliminar esta tarea permanentemente?')) return;
    const response = await fetch(`index.php?action=eliminar&id=${id}`);
    const data = await response.json();
    if (data.status === 'success') {
        showToast('Tarea eliminada.');
        window.location.reload();
    } else {
        showToast('Error al eliminar.', 'error');
    }
}

// Abrir modal de edición
function editarTarea(id, titulo, descripcion, fecha) {
    document.getElementById('edit_id').value    = id;
    document.getElementById('edit_titulo').value = titulo;
    document.getElementById('edit_descripcion').value = descripcion;
    document.getElementById('edit_fecha').value  = fecha ? fecha.split(' ')[0] : '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// Guardar edición
const formEdit = document.getElementById('formEditTarea');
if (formEdit) {
    formEdit.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = formEdit.querySelector('button[type=submit]');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;

        const formData = new FormData(formEdit);
        const response = await fetch('index.php?action=editar', { method: 'POST', body: formData });
        const data = await response.json();

        if (data.status === 'success') {
            showToast('Tarea actualizada.');
            window.location.reload();
        } else {
            showToast(data.message || 'Error al actualizar.', 'error');
            btn.innerHTML = orig; btn.disabled = false;
        }
    });
}