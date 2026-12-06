<?php $tareas = $sistema ?? []; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador — Gestión de Tareas 2.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #6366f1;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body { background: var(--bg); font-family: 'Inter', sans-serif; color: var(--text); margin: 0; }

        /* Navbar */
        .app-navbar {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 0.9rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            position: sticky; top: 0; z-index: 100;
        }
        .nav-brand { display: flex; align-items: center; gap: 0.6rem; text-decoration: none; }
        .nav-brand .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .nav-brand .brand-name { color: white; font-weight: 700; font-size: 1.05rem; }
        .nav-brand .brand-version {
            background: rgba(99,102,241,0.3);
            border: 1px solid rgba(99,102,241,0.5);
            color: #a5b4fc;
            font-size: 0.7rem; font-weight: 700;
            padding: 0.15rem 0.5rem; border-radius: 20px;
        }
        .nav-right { display: flex; align-items: center; gap: 0.75rem; }
        .nav-link-btn {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.85);
            padding: 0.45rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 0.4rem;
        }
        .nav-link-btn:hover { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 12px rgba(59,130,246,0.4);
        }
        .nav-user {
            display: flex; align-items: center; gap: 0.5rem;
            color: rgba(255,255,255,0.7); font-size: 0.85rem;
        }
        .nav-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.8rem; font-weight: 700;
        }
        .role-badge-admin {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white; font-size: 0.68rem; font-weight: 700;
            padding: 0.15rem 0.5rem; border-radius: 20px;
        }
        .btn-logout {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
            padding: 0.4rem 0.8rem;
            border-radius: 8px; font-size: 0.8rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 0.3rem;
        }
        .btn-logout:hover { background: rgba(239,68,68,0.3); color: #fca5a5; }

        /* Layout */
        .page-wrapper { padding: 2rem; max-width: 1400px; margin: 0 auto; }

        .page-header { margin-bottom: 2rem; }
        .page-header h2 { font-size: 1.6rem; font-weight: 800; color: var(--text); }
        .page-header p { color: var(--muted); font-size: 0.9rem; }

        /* Stats cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.4rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            border: 1px solid var(--border);
            display: flex; align-items: center; gap: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .stat-icon.blue   { background: rgba(59,130,246,0.12); color: #3b82f6; }
        .stat-icon.violet { background: rgba(99,102,241,0.12); color: #6366f1; }
        .stat-icon.yellow { background: rgba(245,158,11,0.12); color: #f59e0b; }
        .stat-icon.red    { background: rgba(239,68,68,0.12);  color: #ef4444; }
        .stat-icon.green  { background: rgba(34,197,94,0.12);  color: #22c55e; }
        .stat-val { font-size: 1.8rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-lbl { font-size: 0.8rem; color: var(--muted); font-weight: 500; margin-top: 0.2rem; }

        /* Cards */
        .content-card {
            background: var(--card-bg);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .content-card-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .content-card-header h5 { font-weight: 700; font-size: 1rem; margin: 0; color: var(--text); }
        .content-card-body { padding: 1.5rem; }

        /* Form styles */
        .form-label { font-size: 0.82rem; font-weight: 600; color: var(--muted); margin-bottom: 0.4rem; }
        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            transition: all 0.25s;
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            background: white;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; border: none; border-radius: 10px;
            padding: 0.7rem 1.2rem;
            font-weight: 600; font-size: 0.9rem;
            cursor: pointer; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-family: 'Inter', sans-serif;
        }
        .btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(59,130,246,0.4); }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            background: #f8fafc; padding: 0.85rem 1rem;
            font-size: 0.78rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border); text-align: left;
        }
        .data-table td {
            padding: 1rem; font-size: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .role-pill {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.3rem 0.7rem; border-radius: 20px;
            font-size: 0.75rem; font-weight: 700;
        }
        .role-pill.admin    { background: rgba(245,158,11,0.12); color: #d97706; border: 1px solid rgba(245,158,11,0.3); }
        .role-pill.empleado { background: rgba(59,130,246,0.1);  color: #2563eb; border: 1px solid rgba(59,130,246,0.25); }

        .status-badge {
            display: inline-block; padding: 0.3rem 0.65rem;
            border-radius: 20px; font-size: 0.75rem; font-weight: 700;
        }
        .status-badge.vencida   { background: rgba(239,68,68,0.1);  color: #dc2626; }
        .status-badge.proxima   { background: rgba(245,158,11,0.1); color: #d97706; }
        .status-badge.pendiente { background: rgba(100,116,139,0.1); color: #475569; }

        /* Action buttons */
        .btn-icon {
            width: 32px; height: 32px;
            border: none; border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; font-size: 0.8rem;
        }
        .btn-icon.danger  { background: rgba(239,68,68,0.1);  color: #ef4444; }
        .btn-icon.primary { background: rgba(59,130,246,0.1); color: #3b82f6; }
        .btn-icon:hover { filter: brightness(0.85); transform: scale(1.05); }

        /* Empty state */
        .empty-state {
            text-align: center; padding: 3rem 1rem; color: var(--muted);
        }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; }
        .empty-state p { font-size: 0.95rem; }

        /* Toast */
        .toast-container { position: fixed; bottom: 2rem; right: 2rem; z-index: 999; }
        .toast-msg {
            padding: 0.9rem 1.2rem; border-radius: 12px;
            color: white; font-size: 0.875rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.6rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            animation: slideInRight 0.3s ease;
            margin-top: 0.5rem;
        }
        .toast-msg.success { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .toast-msg.error   { background: linear-gradient(135deg, #ef4444, #dc2626); }
        @keyframes slideInRight {
            from { transform: translateX(100px); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }

        .avatar-sm {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            color: #4338ca; font-size: 0.8rem; font-weight: 700;
        }

        @media (max-width: 768px) {
            .page-wrapper { padding: 1rem; }
            .app-navbar { padding: 0.75rem 1rem; flex-wrap: wrap; gap: 0.5rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="app-navbar">
    <a href="index.php" class="nav-brand">
        <div class="brand-icon">📋</div>
        <span class="brand-name">GesTask</span>
        <span class="brand-version">v2.0</span>
    </a>
    <div class="nav-right">
        <a href="index.php" class="nav-link-btn">
            <i class="fas fa-tasks"></i> Mis Tareas
        </a>
        <a href="admin.php" class="nav-link-btn active">
            <i class="fas fa-users-cog"></i> Empleados
        </a>
        <div class="nav-user">
            <div class="nav-avatar"><?= strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)) ?></div>
            <span><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
            <span class="role-badge-admin"><i class="fas fa-crown" style="font-size:0.6rem;"></i> Admin</span>
        </div>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </div>
</nav>

<div class="page-wrapper">
    <!-- Header -->
    <div class="page-header">
        <h2><i class="fas fa-users-cog" style="color:#6366f1;margin-right:0.5rem;"></i>Gestión de Empleados</h2>
        <p>Administra los usuarios del sistema. Solo el administrador puede crear cuentas.</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <?php
        $totalUsuarios = count($usuarios ?? []);
        $totalAdmins   = count(array_filter($usuarios ?? [], fn($u) => $u['rol'] === 'admin'));
        $totalEmpleados = $totalUsuarios - $totalAdmins;
        ?>
        <div class="stat-card">
            <div class="stat-icon violet"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-val"><?= $totalUsuarios ?></div>
                <div class="stat-lbl">Total usuarios</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-crown"></i></div>
            <div>
                <div class="stat-val"><?= $totalAdmins ?></div>
                <div class="stat-lbl">Administradores</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-user-tie"></i></div>
            <div>
                <div class="stat-val"><?= $totalEmpleados ?></div>
                <div class="stat-lbl">Empleados</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
            <div>
                <div class="stat-val"><?= $stats_tareas['total'] ?? 0 ?></div>
                <div class="stat-lbl">Tareas totales</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div>
            <div>
                <div class="stat-val"><?= $stats_tareas['vencidas'] ?? 0 ?></div>
                <div class="stat-lbl">Tareas vencidas</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Crear empleado -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-user-plus" style="color:#6366f1;margin-right:0.4rem;"></i>Nuevo Usuario</h5>
                </div>
                <div class="content-card-body">
                    <form id="formCrearUsuario">
                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" id="u_nombre"
                                   placeholder="Ej: María González" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" id="u_email"
                                   placeholder="correo@empresa.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" id="u_pass"
                                   placeholder="Mínimo 6 caracteres" required minlength="6">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Rol</label>
                            <select name="rol" class="form-select" id="u_rol">
                                <option value="empleado" selected>👤 Empleado</option>
                                <option value="admin">👑 Administrador</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100">
                            <i class="fas fa-plus-circle"></i> Crear Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabla de usuarios -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list-ul" style="color:#3b82f6;margin-right:0.4rem;"></i>Usuarios del Sistema</h5>
                    <span style="font-size:0.8rem;color:#64748b;"><?= $totalUsuarios ?> usuarios</span>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th style="text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaUsuarios">
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $u): ?>
                                <tr id="usuario-row-<?= $u['id'] ?>">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.7rem;">
                                            <div class="avatar-sm"><?= strtoupper(substr($u['nombre_usuario'], 0, 1)) ?></div>
                                            <span style="font-weight:600;"><?= htmlspecialchars($u['nombre_usuario']) ?></span>
                                        </div>
                                    </td>
                                    <td style="color:#64748b;"><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <span class="role-pill <?= $u['rol'] ?>">
                                            <?= $u['rol'] === 'admin'
                                                ? '<i class="fas fa-crown" style="font-size:0.6rem;"></i> Admin'
                                                : '<i class="fas fa-user"></i> Empleado' ?>
                                        </span>
                                    </td>
                                    <td style="text-align:center;">
                                        <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                                        <button class="btn-icon danger"
                                                onclick="eliminarUsuario(<?= $u['id'] ?>, '<?= htmlspecialchars($u['nombre_usuario']) ?>')"
                                                title="Eliminar usuario">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                        <?php else: ?>
                                        <span style="font-size:0.75rem;color:#94a3b8;">(tú)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p>No hay usuarios registrados aún.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<script>
function showToast(msg, type = 'success') {
    const container = document.getElementById('toastContainer');
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-times-circle';
    const div = document.createElement('div');
    div.className = `toast-msg ${type}`;
    div.innerHTML = `<i class="fas ${icon}"></i> ${msg}`;
    container.appendChild(div);
    setTimeout(() => { div.style.opacity = '0'; div.style.transition = 'opacity 0.4s'; setTimeout(() => div.remove(), 400); }, 3500);
}

// Crear usuario
document.getElementById('formCrearUsuario').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type=submit]');
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando...';
    btn.disabled = true;

    const fd = new FormData(this);
    const resp = await fetch('admin.php?action=crear_usuario', { method: 'POST', body: fd });
    const data = await resp.json();

    if (data.status === 'success') {
        showToast('Usuario creado correctamente. Recarga para verlo.');
        this.reset();
        setTimeout(() => location.reload(), 1200);
    } else {
        showToast(data.message || 'Error al crear usuario.', 'error');
    }
    btn.innerHTML = original;
    btn.disabled = false;
});

// Eliminar usuario
async function eliminarUsuario(id, nombre) {
    if (!confirm(`¿Eliminar el usuario "${nombre}"?\nTambién se eliminarán sus tareas asignadas.`)) return;
    const resp = await fetch(`admin.php?action=eliminar_usuario&id=${id}`);
    const data = await resp.json();
    if (data.status === 'success') {
        document.getElementById(`usuario-row-${id}`)?.remove();
        showToast('Usuario eliminado.');
    } else {
        showToast(data.message || 'Error al eliminar.', 'error');
    }
}
</script>
</body>
</html>
