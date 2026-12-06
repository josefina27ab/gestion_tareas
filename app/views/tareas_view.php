<?php $tareas = $sistema ?? []; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tareas — Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --secondary: #6366f1;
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
        .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
        }
        .brand-name { color: white; font-weight: 700; font-size: 1.05rem; }
        .brand-version {
            background: rgba(99,102,241,0.3); border: 1px solid rgba(99,102,241,0.5);
            color: #a5b4fc; font-size: 0.7rem; font-weight: 700;
            padding: 0.15rem 0.5rem; border-radius: 20px;
        }
        .nav-right { display: flex; align-items: center; gap: 0.75rem; }
        .nav-link-btn {
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.85); padding: 0.45rem 1rem;
            border-radius: 8px; font-size: 0.85rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 0.4rem;
        }
        .nav-link-btn:hover { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: transparent; color: white;
            box-shadow: 0 4px 12px rgba(59,130,246,0.4);
        }
        .nav-user { display: flex; align-items: center; gap: 0.5rem; color: rgba(255,255,255,0.7); font-size: 0.85rem; }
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
            background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5; padding: 0.4rem 0.8rem;
            border-radius: 8px; font-size: 0.8rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 0.3rem;
        }
        .btn-logout:hover { background: rgba(239,68,68,0.3); color: #fca5a5; }

        /* Layout */
        .page-wrapper { padding: 2rem; max-width: 1400px; margin: 0 auto; }
        .page-header { margin-bottom: 2rem; }
        .page-header h2 { font-size: 1.6rem; font-weight: 800; }
        .page-header p { color: var(--muted); font-size: 0.9rem; }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            background: var(--card-bg); border-radius: 16px;
            padding: 1.2rem 1.3rem; border: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 0.9rem;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }
        .stat-icon.blue   { background: rgba(59,130,246,0.12); color: #3b82f6; }
        .stat-icon.yellow { background: rgba(245,158,11,0.12); color: #f59e0b; }
        .stat-icon.red    { background: rgba(239,68,68,0.12);  color: #ef4444; }
        .stat-icon.gray   { background: rgba(100,116,139,0.12); color: #64748b; }
        .stat-val { font-size: 1.7rem; font-weight: 800; line-height: 1; }
        .stat-lbl { font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 0.2rem; }

        /* Content card */
        .content-card {
            background: var(--card-bg); border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            overflow: hidden; margin-bottom: 1.5rem;
        }
        .content-card-header {
            padding: 1.1rem 1.5rem; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .content-card-header h5 { font-weight: 700; font-size: 0.95rem; margin: 0; }
        .content-card-body { padding: 1.5rem; }

        /* Form */
        .form-label { font-size: 0.82rem; font-weight: 600; color: var(--muted); margin-bottom: 0.35rem; }
        .form-control, .form-select {
            border: 1px solid var(--border); border-radius: 10px;
            padding: 0.65rem 0.9rem; font-size: 0.9rem;
            transition: all 0.25s; background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            background: white;
        }
        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; border: none; border-radius: 10px;
            padding: 0.75rem; width: 100%;
            font-weight: 700; font-size: 0.95rem; cursor: pointer;
            transition: all 0.3s; font-family: 'Inter', sans-serif;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }
        .btn-save:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(59,130,246,0.4); }

        /* Report buttons */
        .btn-report {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 0.9rem; border-radius: 8px;
            font-size: 0.8rem; font-weight: 600; text-decoration: none;
            transition: all 0.2s; border: none; cursor: pointer;
        }
        .btn-report.pdf   { background: rgba(239,68,68,0.1);  color: #dc2626; border: 1px solid rgba(239,68,68,0.25); }
        .btn-report.csv   { background: rgba(34,197,94,0.1);  color: #16a34a; border: 1px solid rgba(34,197,94,0.25); }
        .btn-report:hover { filter: brightness(0.9); transform: translateY(-1px); }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            background: #f8fafc; padding: 0.8rem 1rem;
            font-size: 0.75rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border); text-align: left;
        }
        .data-table td {
            padding: 0.95rem 1rem; font-size: 0.88rem;
            border-bottom: 1px solid #f1f5f9; vertical-align: middle;
        }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .status-badge {
            display: inline-block; padding: 0.28rem 0.65rem;
            border-radius: 20px; font-size: 0.72rem; font-weight: 700;
        }
        .status-badge.vencida   { background: rgba(239,68,68,0.1);  color: #dc2626; }
        .status-badge.proxima   { background: rgba(245,158,11,0.1); color: #d97706; }
        .status-badge.pendiente { background: rgba(100,116,139,0.1); color: #475569; }

        .emp-chip {
            display: inline-flex; align-items: center; gap: 0.3rem;
            background: rgba(99,102,241,0.1); color: #4338ca;
            padding: 0.25rem 0.6rem; border-radius: 20px;
            font-size: 0.75rem; font-weight: 600;
        }

        /* Btn icon */
        .btn-icon {
            width: 32px; height: 32px; border: none; border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; font-size: 0.8rem;
        }
        .btn-icon.danger  { background: rgba(239,68,68,0.1);  color: #ef4444; }
        .btn-icon.primary { background: rgba(59,130,246,0.1); color: #3b82f6; }
        .btn-icon:hover { filter: brightness(0.85); transform: scale(1.05); }

        /* Modal */
        .modal-content { border-radius: 18px; border: none; }
        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 18px 18px 0 0; color: white;
        }
        .modal-header .btn-close { filter: invert(1); }
        .modal-title { font-weight: 700; }

        /* Toast */
        .toast-container { position: fixed; bottom: 2rem; right: 2rem; z-index: 999; }
        .toast-msg {
            padding: 0.9rem 1.2rem; border-radius: 12px;
            color: white; font-size: 0.875rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.6rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2); margin-top: 0.5rem;
            animation: slideInR 0.3s ease;
        }
        .toast-msg.success { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .toast-msg.error   { background: linear-gradient(135deg, #ef4444, #dc2626); }
        @keyframes slideInR { from { transform: translateX(100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--muted); }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.35; }

        @media (max-width: 768px) {
            .page-wrapper { padding: 1rem; }
            .app-navbar { padding: 0.75rem 1rem; flex-wrap: wrap; gap: 0.5rem; }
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
        <a href="index.php" class="nav-link-btn active">
            <i class="fas fa-tasks"></i> Tareas
        </a>
        <a href="admin.php" class="nav-link-btn">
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
        <h2><i class="fas fa-clipboard-list" style="color:var(--primary);margin-right:0.5rem;"></i>Panel de Tareas</h2>
        <p>Vista completa de todas las tareas del sistema. Puedes asignar tareas a cualquier empleado.</p>
    </div>

    <!-- Stats -->
    <?php
    $s_total     = $stats['total']      ?? 0;
    $s_pendientes = $stats['pendientes'] ?? 0;
    $s_proximas  = $stats['proximas']   ?? 0;
    $s_vencidas  = $stats['vencidas']   ?? 0;
    ?>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
            <div><div class="stat-val"><?= $s_total ?></div><div class="stat-lbl">Total tareas</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gray"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="stat-val"><?= $s_pendientes ?></div><div class="stat-lbl">Pendientes</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-bell"></i></div>
            <div><div class="stat-val"><?= $s_proximas ?></div><div class="stat-lbl">Próximas a vencer</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div>
            <div><div class="stat-val"><?= $s_vencidas ?></div><div class="stat-lbl">Vencidas</div></div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Crear tarea -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-plus-circle" style="color:var(--primary);margin-right:0.4rem;"></i>Nueva Tarea</h5>
                </div>
                <div class="content-card-body">
                    <form id="formTarea">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control" placeholder="¿Qué hay que hacer?" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2" placeholder="Detalles..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha de vencimiento</label>
                            <input type="date" name="fecha_vencimiento" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Asignar a</label>
                            <select name="asignar_a" class="form-select">
                                <option value="">— Asignar a empleado —</option>
                                <?php foreach ($empleados ?? [] as $emp): ?>
                                <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['nombre_usuario']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-save" id="btnGuardar">
                            <i class="fas fa-save"></i> Guardar Tarea
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabla de tareas -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-table" style="color:var(--primary);margin-right:0.4rem;"></i>Todas las Tareas</h5>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <a href="index.php?action=pdf" target="_blank" class="btn-report pdf">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a href="index.php?action=csv" class="btn-report csv">
                            <i class="fas fa-file-csv"></i> Excel
                        </a>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tarea</th>
                                <th>Empleado</th>
                                <th>Vencimiento</th>
                                <th>Estado</th>
                                <th style="text-align:center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tareas)): ?>
                                <?php foreach ($tareas as $t):
                                    $hoy = new DateTime();
                                    $fechaVence = !empty($t['fecha_vencimiento']) ? new DateTime($t['fecha_vencimiento']) : null;
                                    $estadoTexto = 'Pendiente'; $claseEst = 'pendiente';
                                    if ($fechaVence) {
                                        if ($fechaVence < $hoy->modify('-1 day')) { $estadoTexto = 'Vencida'; $claseEst = 'vencida'; }
                                        elseif ($hoy->diff($fechaVence)->days <= 3) { $estadoTexto = 'Próx. vencer'; $claseEst = 'proxima'; }
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <div style="font-weight:600;"><?= htmlspecialchars($t['titulo']) ?></div>
                                        <?php if (!empty($t['descripcion'])): ?>
                                        <small style="color:#94a3b8;"><?= htmlspecialchars(substr($t['descripcion'], 0, 55)) ?><?= strlen($t['descripcion']) > 55 ? '…' : '' ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="emp-chip">
                                            <i class="fas fa-user" style="font-size:0.65rem;"></i>
                                            <?= htmlspecialchars($t['empleado_nombre'] ?? 'Sin asignar') ?>
                                        </span>
                                    </td>
                                    <td style="color:#64748b;white-space:nowrap;">
                                        <i class="far fa-calendar-alt" style="margin-right:0.3rem;color:var(--primary);"></i>
                                        <?= !empty($t['fecha_vencimiento']) ? date('d/m/Y', strtotime($t['fecha_vencimiento'])) : '—' ?>
                                    </td>
                                    <td><span class="status-badge <?= $claseEst ?>"><?= $estadoTexto ?></span></td>
                                    <td style="text-align:center;">
                                        <button class="btn-icon primary me-1"
                                            onclick="editarTarea(<?= $t['id'] ?>, '<?= htmlspecialchars(addslashes($t['titulo'])) ?>', '<?= htmlspecialchars(addslashes($t['descripcion'])) ?>', '<?= htmlspecialchars(addslashes($t['fecha_vencimiento'] ?? '')) ?>')"
                                            title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-icon danger"
                                            onclick="eliminarTarea(<?= $t['id'] ?>)"
                                            title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-clipboard"></i>
                                        <p>No hay tareas registradas aún.</p>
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

<!-- Modal Editar -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Tarea</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formEditTarea">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" id="edit_titulo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Fecha de vencimiento</label>
                        <input type="date" name="fecha_vencimiento" id="edit_fecha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="toast-container" id="toastContainer"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="public/js/fetch_tareas.js"></script>
</body>
</html>