<?php
// public/gestionar_plantillas.php
// Gestión de plantillas - Estilo formatos.css (SMS style)
// v3: Sidebar unificado + estilo sobrio

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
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
$plantillas = [];
$plantilla_editar = null;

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
    $plantilla_id = $_POST['plantilla_id'] ?? null;

    // CREAR
    if ($accion === 'crear_plantilla') {
        $nombre = trim($_POST['nombre'] ?? '');
        $cuerpo = trim($_POST['cuerpo'] ?? '');
        if (empty($nombre) || empty($cuerpo)) {
            $mensaje_error = 'Nombre y cuerpo son obligatorios';
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO plantillas_correo (nombre, asunto, cuerpo, usuario) VALUES (?, '', ?, ?)");
                $stmt->execute([$nombre, $cuerpo, $usuario_actual]);
                $mensaje_exito = 'Plantilla creada correctamente';
            } catch (Exception $e) {
                $mensaje_error = 'Error al crear: ' . $e->getMessage();
            }
        }
    }

    // EDITAR
    if ($accion === 'editar_plantilla') {
        $nombre = trim($_POST['nombre'] ?? '');
        $cuerpo = trim($_POST['cuerpo'] ?? '');
        if (empty($nombre) || empty($cuerpo) || !$plantilla_id) {
            $mensaje_error = 'Todos los campos son obligatorios';
        } else {
            try {
                $stmt = $conn->prepare("UPDATE plantillas_correo SET nombre = ?, cuerpo = ? WHERE id = ? AND usuario = ?");
                $stmt->execute([$nombre, $cuerpo, $plantilla_id, $usuario_actual]);
                $mensaje_exito = 'Plantilla actualizada correctamente';
            } catch (Exception $e) {
                $mensaje_error = 'Error al actualizar: ' . $e->getMessage();
            }
        }
    }
}

// ELIMINAR (GET)
if (isset($_GET['eliminar']) && isset($_GET['id']) && $conn !== null) {
    $id = (int)$_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM plantillas_correo WHERE id = ? AND usuario = ?");
        $stmt->execute([$id, $usuario_actual]);
        header('Location: gestionar_plantillas.php?msg=' . urlencode('Plantilla eliminada'));
        exit;
    } catch (Exception $e) {
        $mensaje_error = 'Error al eliminar: ' . $e->getMessage();
    }
}

if (isset($_GET['msg'])) $mensaje_exito = $_GET['msg'];

// ═══════════════════════════════════════════════════════════
// OBTENER PLANTILLAS
// ═══════════════════════════════════════════════════════════
if ($conn !== null) {
    try {
        $stmt = $conn->prepare("SELECT id, nombre, cuerpo, created_at FROM plantillas_correo WHERE usuario = ? AND activo = 1 ORDER BY id DESC");
        $stmt->execute([$usuario_actual]);
        $plantillas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $plantillas = [];
    }
}

// ═══════════════════════════════════════════════════════════
// PLANTILLA PARA EDITAR
// ═══════════════════════════════════════════════════════════
if (isset($_GET['editar']) && isset($_GET['id']) && $conn !== null) {
    $id = (int)$_GET['id'];
    try {
        $stmt = $conn->prepare("SELECT id, nombre, cuerpo FROM plantillas_correo WHERE id = ? AND usuario = ?");
        $stmt->execute([$id, $usuario_actual]);
        $plantilla_editar = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $plantilla_editar = null;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Gestionar Plantillas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/rem_system/sistema-sms/formatos.css">
    <style>
        /* Alertas */
        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-error { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }
        .alert-exito { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }

        /* Card head */
        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; padding-bottom: 9px; border-bottom: 1px solid #dfe5ea; }
        .card-head h3 { margin: 0; color: #465d73; font-size: 13px; font-weight: 650; display: flex; align-items: center; gap: 6px; }
        .card-head h3 i { color: #526b82; font-size: 12px; }

        /* Tabla densa */
        .sms-table { width: 100%; border-collapse: collapse; font-size: 11px; font-family: "Segoe UI", Arial, sans-serif; }
        .sms-table thead th { background: #f8f9fa; color: #7b8895; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 8px 10px; text-align: left; border-bottom: 1px solid #dfe5ea; }
        .sms-table tbody td { padding: 8px 10px; border-bottom: 1px solid #eef2f6; color: #405469; vertical-align: middle; }
        .sms-table tbody tr:hover td { background: #f8f9fa; }

        .cuerpo-preview { max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #7b8895; font-size: 10.5px; }

        /* Botones */
        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border: none; border-radius: 6px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .12s; text-decoration: none; }
        .btn-primary { background: #526b82; color: #fff; }
        .btn-primary:hover { background: #435a70; }
        .btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .btn-secondary:hover { background: #dfe5ea; }
        .btn-success { background: #50715e; color: #fff; }
        .btn-success:hover { background: #40594b; }
        .btn-sm { padding: 4px 10px; font-size: 10px; border-radius: 5px; }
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
        .modal-box { background: #fff; border-radius: 10px; max-width: 640px; width: 100%; max-height: 90vh; overflow-y: auto; }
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
        .field input, .field textarea { width: 100%; padding: 8px 11px; border: 1px solid #dfe5ea; border-radius: 7px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11.5px; color: #405469; background: #fff; transition: border-color .12s, box-shadow .12s; }
        .field input:focus, .field textarea:focus { border-color: #526b82; outline: none; box-shadow: 0 0 0 3px rgba(82,107,130,.08); }
        .field textarea { min-height: 140px; resize: vertical; line-height: 1.5; font-family: Consolas, monospace; font-size: 11px; }
        .field .help { font-size: 9.5px; color: #94a0af; margin-top: 4px; }

        /* Variables pills */
        .var-bar { display: flex; gap: 5px; flex-wrap: wrap; padding: 8px 10px; background: #f8f9fa; border: 1px dashed #dfe5ea; border-radius: 7px; margin-bottom: 8px; }
        .var-bar .lbl { font-size: 9px; color: #7b8895; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; align-self: center; margin-right: 3px; }
        .var-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; background: #fff; border: 1px solid #d4dde5; border-radius: 5px; font-size: 10px; font-weight: 700; color: #465d73; cursor: pointer; transition: all .12s; font-family: 'Consolas', monospace; user-select: none; }
        .var-pill:hover { background: #eaf3fb; border-color: #0f6cbd; color: #0f6cbd; }

        @media (max-width: 700px) {
            .modal-box { max-width: 100%; margin: 10px; }
            .cuerpo-preview { max-width: 150px; }
        }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

    <!-- PAGE TITLE -->
    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas fa-file-alt"></i></div>
        <div>
            <h1>Gestionar Plantillas</h1>
            <p>COBROSEC · Crear y editar plantillas</p>
        </div>
        <div style="display:flex;gap:7px;margin-left:auto">
            <button class="btn btn-primary" onclick="abrirModalCrearPlantilla()">
                <i class="fas fa-plus"></i> Nueva Plantilla
            </button>
        </div>
    </div>

    <!-- MENSAJES -->
    <?php if ($mensaje_error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($mensaje_error) ?></div>
    <?php endif; ?>
    <?php if ($mensaje_exito): ?>
        <div class="alert alert-exito"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje_exito) ?></div>
    <?php endif; ?>

    <!-- LISTA -->
    <div class="ui-card">
        <div class="card-head">
            <h3><i class="fas fa-list"></i> Mis Plantillas</h3>
            <span style="font-size:9.5px;color:#7b8895;font-weight:700"><?= count($plantillas) ?> plantillas</span>
        </div>

        <?php if (empty($plantillas)): ?>
            <div class="empty-mini">
                <i class="fas fa-file-alt"></i>
                <p>No tienes plantillas creadas</p>
                <button class="btn btn-primary" style="margin-top:8px" onclick="abrirModalCrearPlantilla()">
                    <i class="fas fa-plus"></i> Crear primera plantilla
                </button>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto">
                <table class="sms-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th style="width:130px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plantillas as $p): ?>
                        <tr>
                            <td><strong style="color:#465d73"><?= htmlspecialchars($p['nombre']) ?></strong></td>
                            <td>
                                <div class="cuerpo-preview">
                                    <?= htmlspecialchars(substr($p['cuerpo'], 0, 80)) ?>...
                                </div>
                            </td>
                            <td style="font-size:10px;color:#7b8895">
                                <?= date('d/m/Y H:i', strtotime($p['created_at'] ?? 'now')) ?>
                            </td>
                            <td>
                                <div style="display:flex;gap:3px;flex-wrap:wrap">
                                    <a href="gestionar_plantillas.php?editar&id=<?= $p['id'] ?>" class="btn btn-sm btn-sm-edit" title="Editar">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="gestionar_plantillas.php?eliminar&id=<?= $p['id'] ?>" class="btn btn-sm btn-sm-del"
                                       onclick="return confirm('¿Eliminar la plantilla <?= htmlspecialchars($p['nombre']) ?>?')" title="Eliminar">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- FORMULARIO DE EDICIÓN -->
    <?php if ($plantilla_editar): ?>
    <div class="ui-card">
        <div class="card-head">
            <h3><i class="fas fa-edit"></i> Editar Plantilla</h3>
        </div>

        <form method="POST" action="gestionar_plantillas.php">
            <input type="hidden" name="accion" value="editar_plantilla">
            <input type="hidden" name="plantilla_id" value="<?= $plantilla_editar['id'] ?>">

            <div class="field">
                <label>Nombre de la plantilla <span class="req">*</span></label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($plantilla_editar['nombre']) ?>" required>
            </div>

            <div class="field">
                <label>Cuerpo del mensaje <span class="req">*</span></label>
                <div class="var-bar">
                    <span class="lbl">Insertar:</span>
                    <span class="var-pill" onclick="insVar('{NOMBRE}', this)">{NOMBRE}</span>
                    <span class="var-pill" onclick="insVar('{CORREO}', this)">{CORREO}</span>
                    <span class="var-pill" onclick="insVar('{CI}', this)">{CI}</span>
                    <span class="var-pill" onclick="insVar('{REFERENCIA}', this)">{REFERENCIA}</span>
                    <span class="var-pill" onclick="insVar('{TELEFONOS_EJECUTIVO}', this)">{TELEFONOS_EJECUTIVO}</span>
                    <span class="var-pill" onclick="insVar('{CORREO_EJECUTIVO}', this)">{CORREO_EJECUTIVO}</span>
                    <span class="var-pill" onclick="insVar('{FECHA}', this)">{FECHA}</span>
                    <span class="var-pill" onclick="insVar('{EMPRESA}', this)">{EMPRESA}</span>
                </div>
                <textarea name="cuerpo" id="cuerpo_editar" rows="8" required><?= htmlspecialchars($plantilla_editar['cuerpo']) ?></textarea>
                <div class="help">
                    <i class="fas fa-info-circle"></i> Variables: {NOMBRE}, {CORREO}, {CI}, {REFERENCIA}, {TELEFONOS_EJECUTIVO}, {CORREO_EJECUTIVO}, {FECHA}, {EMPRESA}
                </div>
            </div>

            <div style="display:flex;gap:7px;flex-wrap:wrap;margin-top:14px">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Actualizar Plantilla</button>
                <a href="gestionar_plantillas.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- FOOTER -->
    <div class="ui-card" style="text-align:center;padding:12px;font-size:10px;color:#94a0af">
        <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?>
        <strong style="color:#526b82">COBROSEC</strong> · Sistema de Plantillas
    </div>

</div>

<!-- ═══════════════════════════════════════════════════════════ -->
<!-- MODAL CREAR PLANTILLA -->
<!-- ═══════════════════════════════════════════════════════════ -->
<div class="modal-bg" id="modalCrearPlantilla">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-plus-circle" style="color:#526b82"></i> Crear Plantilla</h3>
            <button class="close" onclick="cerrarModalCrearPlantilla()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formCrearPlantilla" method="POST" action="gestionar_plantillas.php">
                <input type="hidden" name="accion" value="crear_plantilla">

                <div class="field">
                    <label>Nombre de la plantilla <span class="req">*</span></label>
                    <input type="text" name="nombre" id="plantilla_nombre" placeholder="Ej: Regularización de Deuda" required>
                </div>

                <div class="field">
                    <label>Cuerpo del mensaje <span class="req">*</span></label>
                    <div class="var-bar">
                        <span class="lbl">Insertar:</span>
                        <span class="var-pill" onclick="insVar2('{NOMBRE}')">{NOMBRE}</span>
                        <span class="var-pill" onclick="insVar2('{CORREO}')">{CORREO}</span>
                        <span class="var-pill" onclick="insVar2('{CI}')">{CI}</span>
                        <span class="var-pill" onclick="insVar2('{REFERENCIA}')">{REFERENCIA}</span>
                        <span class="var-pill" onclick="insVar2('{TELEFONOS_EJECUTIVO}')">{TELEFONOS_EJECUTIVO}</span>
                        <span class="var-pill" onclick="insVar2('{CORREO_EJECUTIVO}')">{CORREO_EJECUTIVO}</span>
                        <span class="var-pill" onclick="insVar2('{FECHA}')">{FECHA}</span>
                        <span class="var-pill" onclick="insVar2('{EMPRESA}')">{EMPRESA}</span>
                    </div>
                    <textarea name="cuerpo" id="plantilla_cuerpo" rows="8" placeholder="Escribe el contenido aquí. Usa variables como {NOMBRE}, {CI}, etc." required></textarea>
                    <div class="help">
                        <i class="fas fa-info-circle"></i> Variables: {NOMBRE}, {CORREO}, {CI}, {REFERENCIA}, {TELEFONOS_EJECUTIVO}, {CORREO_EJECUTIVO}, {FECHA}, {EMPRESA}
                    </div>
                </div>

                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModalCrearPlantilla()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Guardar Plantilla
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalCrearPlantilla() {
    document.getElementById('modalCrearPlantilla').classList.add('active');
    document.body.style.overflow = 'hidden';
    document.getElementById('plantilla_nombre').value = '';
    document.getElementById('plantilla_cuerpo').value = '';
}

function cerrarModalCrearPlantilla() {
    document.getElementById('modalCrearPlantilla').classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Insertar variable en el textarea de EDITAR
function insVar(v) {
    var ta = document.getElementById('cuerpo_editar');
    if (!ta) return;
    var s = ta.selectionStart, e = ta.selectionEnd;
    ta.value = ta.value.substring(0, s) + v + ta.value.substring(e);
    ta.focus();
    ta.selectionStart = ta.selectionEnd = s + v.length;
}

// Insertar variable en el textarea del MODAL CREAR
function insVar2(v) {
    var ta = document.getElementById('plantilla_cuerpo');
    if (!ta) return;
    var s = ta.selectionStart, e = ta.selectionEnd;
    ta.value = ta.value.substring(0, s) + v + ta.value.substring(e);
    ta.focus();
    ta.selectionStart = ta.selectionEnd = s + v.length;
}

document.getElementById('modalCrearPlantilla').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalCrearPlantilla();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarModalCrearPlantilla();
});
</script>

</body>
</html>