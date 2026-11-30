<?php
// public/admin_cuentas.php
// Módulo de Administración de Cuentas de Correo
// v3: Estilo unificado con formatos.css (SMS style)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/mail_config.php';

// ═══════════════════════════════════════════════════════════
// SIDEBAR
// ═══════════════════════════════════════════════════════════
$__menu_path = $_SERVER['DOCUMENT_ROOT'] . '/rem_system/sistema-sms/menu.php';
if (file_exists($__menu_path)) {
    require_once $__menu_path;
}

$usuario_actual = $_SESSION['empleado_usuario'] ?? $_SESSION['usuario'] ?? 'admin';
$mensaje_error = null;
$mensaje_exito = null;

// ═══════════════════════════════════════════════════════════
// CONEXIÓN
// ═══════════════════════════════════════════════════════════
$conn = null;
try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
} catch (Exception $e) {
    $mensaje_error = 'Error de conexión: ' . $e->getMessage();
}

// ═══════════════════════════════════════════════════════════
// ACCIONES POST
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $conn !== null) {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $email = trim($_POST['email'] ?? '');
        $nombre_mostrar = trim($_POST['nombre_mostrar'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $tipo = $_POST['tipo'] ?? 'gmail';
        $limite_diario = (int)($_POST['limite_diario'] ?? 500);
        $prioridad = (int)($_POST['prioridad'] ?? 1);

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensaje_error = 'Email inválido';
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO cuentas_correo (email, nombre_mostrar, password, tipo, limite_diario, prioridad, activo) VALUES (?, ?, ?, ?, ?, ?, 1)");
                $stmt->execute([$email, $nombre_mostrar, $password, $tipo, $limite_diario, $prioridad]);
                $mensaje_exito = 'Cuenta agregada: ' . $email;
            } catch (Exception $e) {
                $mensaje_error = 'Error al agregar: ' . $e->getMessage();
            }
        }
    }

    if ($accion === 'editar') {
        $id = (int)($_POST['id'] ?? 0);
        $email = trim($_POST['email'] ?? '');
        $nombre_mostrar = trim($_POST['nombre_mostrar'] ?? '');
        $tipo = $_POST['tipo'] ?? 'gmail';
        $limite_diario = (int)($_POST['limite_diario'] ?? 500);
        $prioridad = (int)($_POST['prioridad'] ?? 1);
        $activo = isset($_POST['activo']) ? 1 : 0;

        if ($id > 0 && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                $stmt = $conn->prepare("UPDATE cuentas_correo SET email = ?, nombre_mostrar = ?, tipo = ?, limite_diario = ?, prioridad = ?, activo = ? WHERE id = ?");
                $stmt->execute([$email, $nombre_mostrar, $tipo, $limite_diario, $prioridad, $activo, $id]);
                $mensaje_exito = 'Cuenta actualizada';
            } catch (Exception $e) {
                $mensaje_error = 'Error al actualizar: ' . $e->getMessage();
            }
        } else {
            $mensaje_error = 'Datos inválidos';
        }
    }

    if ($accion === 'actualizar_password') {
        $id = (int)($_POST['id'] ?? 0);
        $password = trim($_POST['password'] ?? '');
        if ($id > 0 && !empty($password)) {
            try {
                $stmt = $conn->prepare("UPDATE cuentas_correo SET password = ? WHERE id = ?");
                $stmt->execute([$password, $id]);
                $mensaje_exito = 'Contraseña actualizada';
            } catch (Exception $e) {
                $mensaje_error = 'Error: ' . $e->getMessage();
            }
        } else {
            $mensaje_error = 'Datos inválidos';
        }
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $stmt = $conn->prepare("SELECT COUNT(*) FROM campanas_envio WHERE cuenta_id = ?");
                $stmt->execute([$id]);
                $en_uso = $stmt->fetchColumn();
                if ($en_uso > 0) {
                    $mensaje_error = "No se puede eliminar. Está en uso en $en_uso campaña(s).";
                } else {
                    $stmt = $conn->prepare("DELETE FROM cal_cuentas WHERE cuenta_id = ?");
                    $stmt->execute([$id]);
                    $stmt = $conn->prepare("DELETE FROM cuentas_correo WHERE id = ?");
                    $stmt->execute([$id]);
                    header('Location: admin_cuentas.php?mensaje=' . urlencode('Cuenta eliminada'));
                    exit;
                }
            } catch (Exception $e) {
                $mensaje_error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

if (isset($_GET['mensaje'])) $mensaje_exito = $_GET['mensaje'];

// ═══════════════════════════════════════════════════════════
// DATOS
// ═══════════════════════════════════════════════════════════
$cuentas = [];
if ($conn !== null) {
    try {
        $stmt = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM campanas_envio WHERE cuenta_id = c.id) as campañas_usadas FROM cuentas_correo c ORDER BY c.id ASC");
        $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $mensaje_error = 'Error: ' . $e->getMessage();
    }
}

$stats = ['total' => 0, 'activas' => 0, 'configuradas' => 0];
if ($conn !== null) {
    try {
        $stmt = $conn->query("SELECT COUNT(*) as total, SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activas, SUM(CASE WHEN password IS NOT NULL AND password != '' THEN 1 ELSE 0 END) as configuradas FROM cuentas_correo");
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Administrar Cuentas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/rem_system/sistema-sms/formatos.css">
    <style>
        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-error { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }
        .alert-exito { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }

        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; padding-bottom: 9px; border-bottom: 1px solid #dfe5ea; }
        .card-head h3 { margin: 0; color: #465d73; font-size: 13px; font-weight: 650; display: flex; align-items: center; gap: 6px; }
        .card-head h3 i { color: #526b82; font-size: 12px; }

        /* Stats cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 9px; margin-bottom: 11px; }
        .stat { background: #fff; padding: 12px 14px; border-radius: 8px; border: 1px solid #dfe5ea; position: relative; overflow: hidden; }
        .stat::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: #526b82; }
        .stat .num { font-size: 20px; font-weight: 700; color: #173a5e; font-family: 'Consolas', monospace; line-height: 1; }
        .stat .lbl { font-size: 9px; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; font-weight: 700; margin-top: 4px; }
        .stat.primary .num { color: #526b82; }
        .stat.success .num { color: #50715e; }
        .stat.warning .num { color: #c58b1a; }

        /* Tabla densa */
        .sms-table { width: 100%; border-collapse: collapse; font-size: 11px; }
        .sms-table thead th { background: #f8f9fa; color: #7b8895; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 8px 10px; text-align: left; border-bottom: 1px solid #dfe5ea; }
        .sms-table tbody td { padding: 8px 10px; border-bottom: 1px solid #eef2f6; color: #405469; vertical-align: middle; }
        .sms-table tbody tr:hover td { background: #f8f9fa; }

        /* Badges */
        .st { display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: 700; text-transform: uppercase; }
        .st-ok { background: #e6f4ec; color: #50715e; }
        .st-err { background: #fcf3f4; color: #a64d55; }
        .st-warn { background: #fdf3e3; color: #c58b1a; }
        .st-info { background: #eaf3fb; color: #0f6cbd; }

        /* Botones */
        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border: none; border-radius: 6px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .12s; text-decoration: none; }
        .btn-primary { background: #526b82; color: #fff; }
        .btn-primary:hover { background: #435a70; }
        .btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .btn-secondary:hover { background: #dfe5ea; }
        .btn-success { background: #50715e; color: #fff; }
        .btn-success:hover { background: #40594b; }
        .btn-sm { padding: 4px 10px; font-size: 10px; border-radius: 5px; }
        .btn-sm-pl { background: #eaf3fb; color: #0f6cbd; }
        .btn-sm-pl:hover { background: #d4e6f6; }
        .btn-sm-edit { background: #fdf3e3; color: #c58b1a; }
        .btn-sm-edit:hover { background: #f8e8c8; }
        .btn-sm-del { background: #fcf3f4; color: #a64d55; }
        .btn-sm-del:hover { background: #f3d3d6; }

        /* Empty */
        .empty-mini { text-align: center; padding: 34px 16px; color: #94a0af; font-size: 11px; }
        .empty-mini i { font-size: 28px; color: #c8d1da; display: block; margin-bottom: 8px; }

        /* Modal */
        .modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,.4); z-index: 9999; justify-content: center; align-items: center; padding: 20px; }
        .modal-bg.active { display: flex; }
        .modal-box { background: #fff; border-radius: 10px; max-width: 520px; width: 100%; max-height: 90vh; overflow-y: auto; }
        .modal-head { padding: 14px 20px; border-bottom: 1px solid #dfe5ea; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; }
        .modal-head h3 { font-size: 13px; font-weight: 700; color: #465d73; margin: 0; display: flex; align-items: center; gap: 6px; }
        .modal-head .close { background: none; border: none; font-size: 20px; color: #7b8895; cursor: pointer; padding: 0 6px; }
        .modal-head .close:hover { color: #a64d55; }
        .modal-body { padding: 20px; }
        .modal-foot { padding: 12px 20px; border-top: 1px solid #dfe5ea; display: flex; justify-content: flex-end; gap: 8px; background: #f8f9fa; }

        /* Campos */
        .field { margin-bottom: 12px; }
        .field label { display: block; font-size: 10px; font-weight: 700; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
        .field label .req { color: #a64d55; margin-left: 2px; }
        .field input, .field select { width: 100%; padding: 8px 11px; border: 1px solid #dfe5ea; border-radius: 7px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11.5px; color: #405469; background: #fff; transition: border-color .12s, box-shadow .12s; }
        .field input:focus, .field select:focus { border-color: #526b82; outline: none; box-shadow: 0 0 0 3px rgba(82,107,130,.08); }
        .field .help { font-size: 9.5px; color: #94a0af; margin-top: 3px; }
        .field-check { display: flex; align-items: center; gap: 6px; font-size: 11px; color: #405469; }
        .field-check input[type=checkbox] { width: 14px; height: 14px; }

        @media (max-width: 700px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .modal-box { max-width: 100%; margin: 10px; }
        }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

    <!-- PAGE TITLE -->
    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas fa-envelope"></i></div>
        <div>
            <h1>Administrar Cuentas</h1>
            <p>COBROSEC · Gestión de cuentas de correo</p>
        </div>
        <div style="display:flex;gap:7px;margin-left:auto">
            <button class="btn btn-primary" onclick="abrirModalAgregar()"><i class="fas fa-plus"></i> Agregar Cuenta</button>
        </div>
    </div>

    <?php if ($mensaje_error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($mensaje_error) ?></div>
    <?php endif; ?>
    <?php if ($mensaje_exito): ?>
        <div class="alert alert-exito"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje_exito) ?></div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="ui-card">
        <div class="stats-grid" style="margin:0">
            <div class="stat primary">
                <div class="num"><?= $stats['total'] ?? 0 ?></div>
                <div class="lbl"><i class="fas fa-envelope"></i> Total Cuentas</div>
            </div>
            <div class="stat success">
                <div class="num"><?= $stats['activas'] ?? 0 ?></div>
                <div class="lbl"><i class="fas fa-circle"></i> Activas</div>
            </div>
            <div class="stat warning">
                <div class="num"><?= $stats['configuradas'] ?? 0 ?></div>
                <div class="lbl"><i class="fas fa-key"></i> Con Contraseña</div>
            </div>
        </div>
    </div>

    <!-- LISTA -->
    <div class="ui-card">
        <div class="card-head">
            <h3><i class="fas fa-list"></i> Lista de Cuentas</h3>
            <span style="font-size:9.5px;color:#7b8895;font-weight:700"><?= count($cuentas) ?> cuentas</span>
        </div>

        <?php if (empty($cuentas)): ?>
            <div class="empty-mini">
                <i class="fas fa-inbox"></i>
                <p>No hay cuentas registradas</p>
                <p style="margin-top:4px">Haz clic en <strong>"Agregar Cuenta"</strong> para comenzar</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto">
                <table class="sms-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Límite</th>
                            <th>Enviados</th>
                            <th>Estado</th>
                            <th>Campañas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cuentas as $c): $tiene_pass = !empty($c['password']); ?>
                        <tr>
                            <td style="color:#7b8895"><?= $c['id'] ?></td>
                            <td><strong style="color:#465d73"><?= htmlspecialchars($c['email']) ?></strong></td>
                            <td><?= htmlspecialchars($c['nombre_mostrar'] ?? '—') ?></td>
                            <td><span class="st st-info"><?= htmlspecialchars($c['tipo'] ?? 'gmail') ?></span></td>
                            <td><?= $c['limite_diario'] ?? 500 ?></td>
                            <td><?= $c['enviados_hoy'] ?? 0 ?></td>
                            <td>
                                <?php if ($c['activo']): ?><span class="st st-ok">Activa</span>
                                <?php else: ?><span class="st st-err">Inactiva</span><?php endif; ?>
                                <?php if (!$tiene_pass): ?> <span class="st st-warn">Sin pass</span><?php endif; ?>
                            </td>
                            <td><?= $c['campañas_usadas'] ?? 0 ?></td>
                            <td>
                                <div style="display:flex;gap:3px;flex-wrap:wrap">
                                    <button class="btn btn-sm btn-sm-edit" onclick="abrirModalEditar(<?= $c['id'] ?>)" title="Editar"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-sm-pl" onclick="abrirModalPassword(<?= $c['id'] ?>)" title="Cambiar contraseña"><i class="fas fa-key"></i></button>
                                    <button class="btn btn-sm btn-sm-del" onclick="eliminarCuenta(<?= $c['id'] ?>, '<?= htmlspecialchars($c['email']) ?>')" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- FOOTER -->
    <div class="ui-card" style="text-align:center;padding:12px;font-size:10px;color:#94a0af">
        <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong style="color:#526b82">COBROSEC</strong> · Administración de Cuentas
    </div>

</div>

<!-- MODAL AGREGAR -->
<div class="modal-bg" id="modalAgregar">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-plus-circle" style="color:#50715e"></i> Agregar Cuenta</h3>
            <button class="close" onclick="cerrarModal('modalAgregar')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formAgregar" method="POST">
                <input type="hidden" name="accion" value="agregar">
                <div class="field">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" name="email" placeholder="ejemplo@gmail.com" required>
                </div>
                <div class="field">
                    <label>Nombre Mostrar</label>
                    <input type="text" name="nombre_mostrar" placeholder="COBROSEC - Principal">
                </div>
                <div class="field">
                    <label>Contraseña de Aplicación <span class="req">*</span></label>
                    <input type="password" name="password" placeholder="Contraseña de 16 caracteres" required>
                    <div class="help"><i class="fas fa-key"></i> Genera en: <a href="https://myaccount.google.com/apppasswords" target="_blank" style="color:#0f6cbd">Google App Passwords</a></div>
                </div>
                <div class="field">
                    <label>Tipo</label>
                    <select name="tipo">
                        <option value="gmail">Gmail</option>
                        <option value="outlook">Outlook</option>
                        <option value="smtp">SMTP</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>
                <div class="field">
                    <label>Límite Diario</label>
                    <input type="number" name="limite_diario" value="500">
                </div>
                <div class="field">
                    <label>Prioridad</label>
                    <input type="number" name="prioridad" value="1">
                    <div class="help">Menor número = mayor prioridad</div>
                </div>
                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalAgregar')">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR -->
<div class="modal-bg" id="modalEditar">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-edit" style="color:#c58b1a"></i> Editar Cuenta</h3>
            <button class="close" onclick="cerrarModal('modalEditar')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formEditar" method="POST">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id" id="edit_id">
                <div class="field">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" name="email" id="edit_email" required>
                </div>
                <div class="field">
                    <label>Nombre Mostrar</label>
                    <input type="text" name="nombre_mostrar" id="edit_nombre">
                </div>
                <div class="field">
                    <label>Tipo</label>
                    <select name="tipo" id="edit_tipo">
                        <option value="gmail">Gmail</option>
                        <option value="outlook">Outlook</option>
                        <option value="smtp">SMTP</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>
                <div class="field">
                    <label>Límite Diario</label>
                    <input type="number" name="limite_diario" id="edit_limite" value="500">
                </div>
                <div class="field">
                    <label>Prioridad</label>
                    <input type="number" name="prioridad" id="edit_prioridad" value="1">
                </div>
                <div class="field">
                    <label class="field-check">
                        <input type="checkbox" name="activo" id="edit_activo" value="1" checked>
                        <span>Activa</span>
                    </label>
                </div>
                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalEditar')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CONTRASEÑA -->
<div class="modal-bg" id="modalPassword">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-key" style="color:#c58b1a"></i> Actualizar Contraseña</h3>
            <button class="close" onclick="cerrarModal('modalPassword')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formPassword" method="POST">
                <input type="hidden" name="accion" value="actualizar_password">
                <input type="hidden" name="id" id="pass_id">
                <div class="field">
                    <label>Nueva Contraseña <span class="req">*</span></label>
                    <input type="password" name="password" id="pass_password" placeholder="Contraseña de 16 caracteres" required>
                    <div class="help"><i class="fas fa-key"></i> Genera en: <a href="https://myaccount.google.com/apppasswords" target="_blank" style="color:#0f6cbd">Google App Passwords</a></div>
                </div>
                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalPassword')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModal(id) { document.getElementById(id).classList.add('active'); document.body.style.overflow = 'hidden'; }
function cerrarModal(id) { document.getElementById(id).classList.remove('active'); document.body.style.overflow = 'auto'; }

function abrirModalAgregar() {
    document.getElementById('formAgregar').reset();
    abrirModal('modalAgregar');
}

function abrirModalEditar(id) {
    var cuentas = <?= json_encode($cuentas) ?>;
    var c = cuentas.find(function(x) { return x.id == id; });
    if (c) {
        document.getElementById('edit_id').value = c.id;
        document.getElementById('edit_email').value = c.email;
        document.getElementById('edit_nombre').value = c.nombre_mostrar || '';
        document.getElementById('edit_tipo').value = c.tipo || 'gmail';
        document.getElementById('edit_limite').value = c.limite_diario || 500;
        document.getElementById('edit_prioridad').value = c.prioridad || 1;
        document.getElementById('edit_activo').checked = c.activo == 1;
        abrirModal('modalEditar');
    }
}

function abrirModalPassword(id) {
    document.getElementById('pass_id').value = id;
    document.getElementById('pass_password').value = '';
    abrirModal('modalPassword');
}

function eliminarCuenta(id, email) {
    if (confirm('¿Eliminar la cuenta "' + email + '"?\n\nEsta acción no se puede deshacer.')) {
        var f = document.createElement('form');
        f.method = 'POST';
        f.style.display = 'none';
        f.innerHTML = '<input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="' + id + '">';
        document.body.appendChild(f);
        f.submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { cerrarModal('modalAgregar'); cerrarModal('modalEditar'); cerrarModal('modalPassword'); }
});

document.querySelectorAll('.modal-bg').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (e.target === this) { this.classList.remove('active'); document.body.style.overflow = 'auto'; }
    });
});
</script>

</body>
</html>