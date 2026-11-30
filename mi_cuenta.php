<?php
// ============================================================
// mi_cuenta.php — Cambiar contraseña del propio usuario
// ============================================================

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/permisos.php';

// Debe estar logueado y tener permiso
if (!isset($_SESSION['empleado_logueado']) || $_SESSION['empleado_logueado'] !== true) {
    header('Location: /rem_system/login_empleados.php');
    exit;
}
if (!tiene_permiso('cuenta.password')) {
    header('Location: /rem_system/sistema-sms/index.php?err=sin_permiso');
    exit;
}

$uid = usuario_id();
$msg_ok = null;
$msg_err = null;

// Datos del usuario
$usuario_data = null;
$pdo = permisos_db();
if ($pdo) {
    try {
        $st = $pdo->prepare("SELECT id_usuario, cedula, nombre, apellido, usuario, correo, rol, ultimo_acceso FROM usuarios_sistema WHERE id_usuario = ?");
        $st->execute([$uid]);
        $usuario_data = $st->fetch();
    } catch (Throwable $e) {}
}

// ═══════════════════════════════════════════════════════════
// CAMBIAR CONTRASEÑA
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cambiar_password') {
    $actual   = $_POST['actual'] ?? '';
    $nueva    = $_POST['nueva'] ?? '';
    $confirm  = $_POST['confirmar'] ?? '';

    if ($actual === '' || $nueva === '' || $confirm === '') {
        $msg_err = 'Todos los campos son obligatorios';
    } elseif (strlen($nueva) < 6) {
        $msg_err = 'La nueva contraseña debe tener al menos 6 caracteres';
    } elseif ($nueva !== $confirm) {
        $msg_err = 'Las contraseñas no coinciden';
    } elseif ($nueva === $actual) {
        $msg_err = 'La nueva contraseña debe ser diferente a la actual';
    } elseif (!$pdo) {
        $msg_err = 'Error de conexión a la base de datos';
    } else {
        try {
            // Verificar contraseña actual
            $st = $pdo->prepare("SELECT password_hash FROM usuarios_sistema WHERE id_usuario = ?");
            $st->execute([$uid]);
            $u = $st->fetch();

            if (!$u || !password_verify($actual, $u['password_hash'])) {
                $msg_err = 'La contraseña actual es incorrecta';
            } else {
                $hash = password_hash($nueva, PASSWORD_DEFAULT);
                $st = $pdo->prepare("UPDATE usuarios_sistema SET password_hash = ? WHERE id_usuario = ?");
                $st->execute([$hash, $uid]);
                $msg_ok = '¡Contraseña actualizada correctamente!';
            }
        } catch (Throwable $e) {
            $msg_err = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Mi Cuenta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-ok  { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }
        .alert-err { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }

        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; padding-bottom: 9px; border-bottom: 1px solid #dfe5ea; flex-wrap: wrap; gap: 8px; }
        .card-head h3 { margin: 0; color: #465d73; font-size: 13px; font-weight: 650; display: flex; align-items: center; gap: 6px; }
        .card-head h3 i { color: #526b82; font-size: 12px; }

        .layout { display: grid; grid-template-columns: 320px 1fr; gap: 11px; }
        @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }

        .profile-card { text-align: center; padding: 20px 14px; }
        .profile-avatar {
            width: 72px; height: 72px;
            background: #526b82;
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; font-weight: 700;
            margin: 0 auto 12px;
            letter-spacing: .02em;
        }
        .profile-name {
            font-size: 15px; font-weight: 700;
            color: #465d73; margin: 0 0 3px;
        }
        .profile-username {
            font-size: 11px; color: #7b8895;
            font-family: 'Consolas', monospace;
            margin: 0 0 12px;
        }
        .profile-role {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 9.5px; font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .profile-role.admin  { background: #fce7f3; color: #be185d; }
        .profile-role.super  { background: #ede9fe; color: #6d28d9; }
        .profile-role.ejec   { background: #eaf3fb; color: #0f6cbd; }

        .profile-info { margin-top: 16px; padding-top: 14px; border-top: 1px solid #eef2f6; text-align: left; }
        .profile-info .row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0; font-size: 11px;
            border-bottom: 1px solid #f8f9fa;
        }
        .profile-info .row:last-child { border-bottom: none; }
        .profile-info .lbl { color: #7b8895; font-weight: 600; }
        .profile-info .val { color: #465d73; font-weight: 600; font-family: 'Consolas', monospace; }

        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 10px; font-weight: 700; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
        .field label .req { color: #a64d55; }
        .field .input-wrap { position: relative; }
        .field .input-wrap input {
            width: 100%; padding: 9px 40px 9px 12px;
            border: 1px solid #dfe5ea; border-radius: 7px;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 12px; color: #405469; background: #fff;
            transition: border-color .12s, box-shadow .12s;
        }
        .field .input-wrap input:focus {
            border-color: #526b82; outline: none;
            box-shadow: 0 0 0 3px rgba(82,107,130,.08);
        }
        .field .toggle {
            position: absolute; right: 5px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #7b8895; cursor: pointer;
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 5px;
        }
        .field .toggle:hover { background: #f8f9fa; color: #526b82; }
        .field .help { font-size: 9.5px; color: #94a0af; margin-top: 4px; }

        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 8px 16px; border: none; border-radius: 6px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .12s; text-decoration: none; }
        .btn-primary { background: #526b82; color: #fff; }
        .btn-primary:hover { background: #435a70; }
        .btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .btn-secondary:hover { background: #dfe5ea; }
    </style>
</head>
<body class="has-cobrosec-sidebar">

    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-user-cog"></i></div>
            <div>
                <h1>Mi Cuenta</h1>
                <p>COBROSEC · Administración de tu perfil</p>
            </div>
        </div>

        <?php if ($msg_ok): ?>
            <div class="alert alert-ok"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg_ok) ?></div>
        <?php endif; ?>
        <?php if ($msg_err): ?>
            <div class="alert alert-err"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($msg_err) ?></div>
        <?php endif; ?>

        <div class="layout">

            <!-- ═══════════ PERFIL ═══════════ -->
            <div class="ui-card">
                <div class="profile-card">
                    <div class="profile-avatar">
                        <?= strtoupper(substr($usuario_data['nombre'] ?? 'U', 0, 1) . substr($usuario_data['apellido'] ?? '', 0, 1)) ?>
                    </div>
                    <p class="profile-name">
                        <?= htmlspecialchars(trim(($usuario_data['nombre'] ?? '') . ' ' . ($usuario_data['apellido'] ?? ''))) ?>
                    </p>
                    <p class="profile-username">@<?= htmlspecialchars($usuario_data['usuario'] ?? '—') ?></p>

                    <?php
                    $rol = $usuario_data['rol'] ?? 'ejecutivo';
                    $rolClass = 'ejec';
                    $rolIcono = 'fa-user';
                    $rolTexto = 'Ejecutivo';
                    if ($rol === 'administrador') { $rolClass = 'admin'; $rolIcono = 'fa-shield-halved'; $rolTexto = 'Administrador'; }
                    elseif ($rol === 'supervisor') { $rolClass = 'super'; $rolIcono = 'fa-user-tie'; $rolTexto = 'Supervisor'; }
                    ?>
                    <span class="profile-role <?= $rolClass ?>">
                        <i class="fas <?= $rolIcono ?>"></i> <?= $rolTexto ?>
                    </span>

                    <div class="profile-info">
                        <div class="row">
                            <span class="lbl"><i class="fas fa-id-card"></i> Cédula</span>
                            <span class="val"><?= htmlspecialchars($usuario_data['cedula'] ?? '—') ?></span>
                        </div>
                        <div class="row">
                            <span class="lbl"><i class="fas fa-envelope"></i> Correo</span>
                            <span class="val" style="font-size:10px"><?= htmlspecialchars($usuario_data['correo'] ?? '—') ?></span>
                        </div>
                        <div class="row">
                            <span class="lbl"><i class="fas fa-clock"></i> Último acceso</span>
                            <span class="val" style="font-size:10px">
                                <?= $usuario_data['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($usuario_data['ultimo_acceso'])) : '—' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═══════════ CAMBIAR CONTRASEÑA ═══════════ -->
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-key"></i> Cambiar contraseña</h3>
                </div>

                <form method="POST" autocomplete="off">
                    <input type="hidden" name="accion" value="cambiar_password">

                    <div class="field">
                        <label>Contraseña actual <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="password" name="actual" id="actual" required placeholder="Ingresa tu contraseña actual">
                            <button type="button" class="toggle" onclick="togglePass('actual', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="field">
                        <label>Nueva contraseña <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="password" name="nueva" id="nueva" required minlength="6" placeholder="Mínimo 6 caracteres">
                            <button type="button" class="toggle" onclick="togglePass('nueva', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="help"><i class="fas fa-info-circle"></i> Mínimo 6 caracteres. Usa mayúsculas, números y símbolos para mayor seguridad.</div>
                    </div>

                    <div class="field">
                        <label>Confirmar nueva contraseña <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="password" name="confirmar" id="confirmar" required minlength="6" placeholder="Repite la nueva contraseña">
                            <button type="button" class="toggle" onclick="togglePass('confirmar', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div style="display:flex;gap:7px;flex-wrap:wrap;margin-top:18px;padding-top:16px;border-top:1px solid #eef2f6">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar contraseña
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>

        </div>

        <div class="ui-card" style="text-align:center;padding:12px;font-size:10px;color:#94a0af">
            <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong style="color:#526b82">COBROSEC</strong> · Mi Cuenta
        </div>
    </div>

<script>
function togglePass(id, btn) {
    var input = document.getElementById(id);
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Validar que las contraseñas coincidan antes de enviar
document.querySelector('form').addEventListener('submit', function(e) {
    var nueva = document.getElementById('nueva').value;
    var confirmar = document.getElementById('confirmar').value;
    if (nueva !== confirmar) {
        e.preventDefault();
        alert('⚠️ Las contraseñas no coinciden');
        document.getElementById('confirmar').focus();
    }
});
</script>

</body>
</html>