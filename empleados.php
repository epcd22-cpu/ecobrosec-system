<?php
// /rem_system/empleados.php
// CRUD de Usuarios - tabla: cobrosec_db.usuarios_sistema
// Display: APELLIDOS primero, orden por apellido, SIN columna ID

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['empleado_logueado']) || $_SESSION['empleado_logueado'] !== true) {
    header('Location: login_empleados.php');
    exit;
}

$__config = __DIR__ . '/sistema-sms/config.php';
if (file_exists($__config)) {
    require_once $__config;
}

// ═══════════════════════════════════════════════════════════
// GUARDIA DE PERMISOS
// ═══════════════════════════════════════════════════════════
require_once __DIR__ . '/sistema-sms/permisos.php';
if (!tiene_permiso('usuarios')) {
    header('Location: /rem_system/sistema-sms/index.php?err=sin_permiso');
    exit;
}

$usuario_actual = $_SESSION['empleado_usuario'] ?? 'Usuario';
$msg_ok = null;
$msg_err = null;

// ═══════════════════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════════════════
if (!function_exists('mayusculasSinTildes')) {
    function mayusculasSinTildes(string $valor): string {
        $valor = mb_strtoupper(trim($valor), 'UTF-8');
        return strtr($valor, [
            'Á'=>'A','À'=>'A','Ä'=>'A','Â'=>'A','Ã'=>'A',
            'É'=>'E','È'=>'E','Ë'=>'E','Ê'=>'E',
            'Í'=>'I','Ì'=>'I','Ï'=>'I','Î'=>'I',
            'Ó'=>'O','Ò'=>'O','Ö'=>'O','Ô'=>'O','Õ'=>'O',
            'Ú'=>'U','Ù'=>'U','Ü'=>'U','Û'=>'U'
        ]);
    }
}

if (!function_exists('inicialesDesdeNombre')) {
    function inicialesDesdeNombre(string $nombre, string $apellido = ''): string {
        $ini = '';
        if ($apellido !== '') $ini .= mb_substr(mayusculasSinTildes($apellido), 0, 1, 'UTF-8');
        if ($nombre !== '')   $ini .= mb_substr(mayusculasSinTildes($nombre), 0, 1, 'UTF-8');
        return $ini ?: '?';
    }
}

// ▼ Etiquetas legibles por rol
if (!function_exists('etiquetaRol')) {
    function etiquetaRol(string $rol): string {
        static $map = [
            'administrador'            => 'Administrador',
            'supervisor'               => 'Supervisor',
            'jefe_operaciones'         => 'Jefe de Operaciones',
            'jefatura_general'         => 'Jefatura General',
            'asistente_administrativo' => 'Asistente Administrativo',
            'ejecutivo'                => 'Ejecutivo',
        ];
        return $map[strtolower(trim($rol))] ?? ucfirst($rol);
    }
}

// ▼ Lista centralizada de roles válidos
if (!function_exists('rolesValidos')) {
    function rolesValidos(): array {
        return [
            'administrador',
            'supervisor',
            'jefe_operaciones',
            'jefatura_general',
            'asistente_administrativo',
            'ejecutivo'
        ];
    }
}

// ▼ Genera usuario: iniciales del nombre + primer apellido
if (!function_exists('usuarioDesdeNombreApellido')) {
    function usuarioDesdeNombreApellido(string $nombre, string $apellido): string {
        $normalizar = function(string $s): string {
            $s = strtr($s, [
                'Á'=>'A','À'=>'A','Ä'=>'A','Â'=>'A','Ã'=>'A',
                'É'=>'E','È'=>'E','Ë'=>'E','Ê'=>'E',
                'Í'=>'I','Ì'=>'I','Ï'=>'I','Î'=>'I',
                'Ó'=>'O','Ò'=>'O','Ö'=>'O','Ô'=>'O','Õ'=>'O',
                'Ú'=>'U','Ù'=>'U','Ü'=>'U','Û'=>'U',
                'Ñ'=>'N',
                'á'=>'a','à'=>'a','ä'=>'a','â'=>'a','ã'=>'a',
                'é'=>'e','è'=>'e','ë'=>'e','ê'=>'e',
                'í'=>'i','ì'=>'i','ï'=>'i','î'=>'i',
                'ó'=>'o','ò'=>'o','ö'=>'o','ô'=>'o','õ'=>'o',
                'ú'=>'u','ù'=>'u','ü'=>'u','û'=>'u',
                'ñ'=>'n',
            ]);
            return strtoupper(trim($s));
        };

        $nom = $normalizar($nombre);
        $ape = $normalizar($apellido);

        if ($ape === '') return '';

        $palabrasNom = preg_split('/\s+/', $nom, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $iniciales = '';
        foreach ($palabrasNom as $p) {
            $iniciales .= substr($p, 0, 1);
        }

        $palabrasApe = preg_split('/\s+/', $ape, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $primerApellido = $palabrasApe[0] ?? '';

        $resultado = preg_replace('/[^A-Z]/', '', $iniciales . $primerApellido);

        return strtolower($resultado);
    }
}

// ═══════════════════════════════════════════════════════════
// CONEXIÓN
// ═══════════════════════════════════════════════════════════
$conn = null;
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
        "cobrosec_admin",
        "Cobros*001",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Throwable $e) {
    $msg_err = 'Error de conexión: ' . $e->getMessage();
}

// ═══════════════════════════════════════════════════════════
// ACCIONES POST
// ═══════════════════════════════════════════════════════════
if ($conn !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // ── CREAR ──
    if ($accion === 'crear') {
        $cedula   = trim($_POST['cedula'] ?? '');
        $nombre   = mayusculasSinTildes($_POST['nombre'] ?? '');
        $apellido = mayusculasSinTildes($_POST['apellido'] ?? '');
        $usuario  = strtolower(trim($_POST['usuario'] ?? ''));
        $correo   = trim($_POST['correo'] ?? '');
        $rol      = $_POST['rol'] ?? 'ejecutivo';
        $password = trim($_POST['password'] ?? '');
        $estado   = $_POST['estado'] ?? 'activo';

        if ($usuario === '' && $apellido !== '') {
            $usuario = usuarioDesdeNombreApellido($nombre, $apellido);
        }

        if (empty($nombre) || empty($apellido) || empty($usuario) || empty($correo) || empty($password)) {
            $msg_err = 'Nombre, apellido, usuario, correo y contraseña son obligatorios';
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $msg_err = 'Correo inválido';
        } elseif (!in_array($rol, rolesValidos(), true)) {
            $msg_err = 'Rol inválido';
        } elseif (!in_array($estado, ['activo','inactivo'])) {
            $msg_err = 'Estado inválido';
        } else {
            try {
                $sql = "SELECT id_usuario FROM usuarios_sistema WHERE usuario = ? OR correo = ?";
                $par = [$usuario, $correo];
                if ($cedula !== '') {
                    $sql .= " OR cedula = ?";
                    $par[] = $cedula;
                }
                $st = $conn->prepare($sql);
                $st->execute($par);
                if ($st->fetch()) {
                    $msg_err = 'El usuario, correo o cédula ya existen. Probá con otro usuario.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $cedulaVal = $cedula !== '' ? $cedula : null;
                    $st = $conn->prepare("INSERT INTO usuarios_sistema (cedula, nombre, apellido, usuario, correo, password_hash, rol, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $st->execute([$cedulaVal, $nombre, $apellido, $usuario, $correo, $hash, $rol, $estado]);
                    $msg_ok = 'Usuario "' . htmlspecialchars($usuario) . '" creado correctamente';
                }
            } catch (Throwable $e) {
                $msg_err = 'Error al crear: ' . $e->getMessage();
            }
        }
    }

    // ── EDITAR ──
    if ($accion === 'editar') {
        $id       = (int)($_POST['id'] ?? 0);
        $cedula   = trim($_POST['cedula'] ?? '');
        $nombre   = mayusculasSinTildes($_POST['nombre'] ?? '');
        $apellido = mayusculasSinTildes($_POST['apellido'] ?? '');
        $usuario  = strtolower(trim($_POST['usuario'] ?? ''));
        $correo   = trim($_POST['correo'] ?? '');
        $rol      = $_POST['rol'] ?? 'ejecutivo';
        $password = trim($_POST['password'] ?? '');
        $estado   = $_POST['estado'] ?? 'activo';

        if ($id <= 0 || empty($nombre) || empty($apellido) || empty($usuario) || empty($correo)) {
            $msg_err = 'Todos los campos marcados son obligatorios';
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $msg_err = 'Correo inválido';
        } elseif (!in_array($rol, rolesValidos(), true)) {
            $msg_err = 'Rol inválido';
        } else {
            try {
                $sql = "SELECT id_usuario FROM usuarios_sistema WHERE (usuario = ? OR correo = ?";
                $par = [$usuario, $correo];
                if ($cedula !== '') {
                    $sql .= " OR cedula = ?";
                    $par[] = $cedula;
                }
                $sql .= ") AND id_usuario != ?";
                $par[] = $id;
                $st = $conn->prepare($sql);
                $st->execute($par);
                if ($st->fetch()) {
                    $msg_err = 'El usuario, correo o cédula ya están en uso';
                } else {
                    $cedulaVal = $cedula !== '' ? $cedula : null;
                    if (!empty($password)) {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $st = $conn->prepare("UPDATE usuarios_sistema SET cedula=?, nombre=?, apellido=?, usuario=?, correo=?, password_hash=?, rol=?, estado=? WHERE id_usuario=?");
                        $st->execute([$cedulaVal, $nombre, $apellido, $usuario, $correo, $hash, $rol, $estado, $id]);
                    } else {
                        $st = $conn->prepare("UPDATE usuarios_sistema SET cedula=?, nombre=?, apellido=?, usuario=?, correo=?, rol=?, estado=? WHERE id_usuario=?");
                        $st->execute([$cedulaVal, $nombre, $apellido, $usuario, $correo, $rol, $estado, $id]);
                    }
                    $msg_ok = 'Usuario actualizado';
                }
            } catch (Throwable $e) {
                $msg_err = 'Error al actualizar: ' . $e->getMessage();
            }
        }
    }

    // ── ELIMINAR ──
    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                if (($_SESSION['empleado_id'] ?? 0) == $id) {
                    $msg_err = 'No puedes eliminar tu propio usuario';
                } else {
                    $st = $conn->prepare("DELETE FROM usuarios_sistema WHERE id_usuario = ?");
                    $st->execute([$id]);
                    $msg_ok = 'Usuario eliminado';
                }
            } catch (Throwable $e) {
                $msg_err = 'Error: ' . $e->getMessage();
            }
        }
    }

    // ── TOGGLE ESTADO ──
    if ($accion === 'toggle_estado') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $st = $conn->prepare("UPDATE usuarios_sistema SET estado = IF(estado='activo','inactivo','activo') WHERE id_usuario = ?");
                $st->execute([$id]);
                $msg_ok = 'Estado actualizado';
            } catch (Throwable $e) {
                $msg_err = 'Error: ' . $e->getMessage();
            }
        }
    }

    // ── RESET PASSWORD ──
    if ($accion === 'reset_password') {
        $id = (int)($_POST['id'] ?? 0);
        $nueva = trim($_POST['nueva_password'] ?? '');
        if ($id > 0 && !empty($nueva)) {
            try {
                $hash = password_hash($nueva, PASSWORD_DEFAULT);
                $st = $conn->prepare("UPDATE usuarios_sistema SET password_hash = ? WHERE id_usuario = ?");
                $st->execute([$hash, $id]);
                $msg_ok = 'Contraseña actualizada';
            } catch (Throwable $e) {
                $msg_err = 'Error: ' . $e->getMessage();
            }
        }
    }
}

// ═══════════════════════════════════════════════════════════
// LISTA — Ordenada por APELLIDO, luego NOMBRE
// ═══════════════════════════════════════════════════════════
$usuarios = [];
$stats = ['total'=>0, 'activos'=>0, 'inactivos'=>0, 'roles'=>[]];
$busqueda = trim($_GET['q'] ?? '');
$filtro_rol = trim($_GET['rol'] ?? '');

if ($conn !== null) {
    try {
        $st = $conn->query("SELECT COUNT(*) as total, SUM(estado='activo') as activos, SUM(estado='inactivo') as inactivos FROM usuarios_sistema");
        $s = $st->fetch(PDO::FETCH_ASSOC);
        $stats['total']     = (int)($s['total'] ?? 0);
        $stats['activos']   = (int)($s['activos'] ?? 0);
        $stats['inactivos'] = (int)($s['inactivos'] ?? 0);

        $st = $conn->query("SELECT DISTINCT rol FROM usuarios_sistema WHERE rol IS NOT NULL ORDER BY rol ASC");
        $stats['roles'] = $st->fetchAll(PDO::FETCH_COLUMN);

        $sql = "SELECT id_usuario, cedula, nombre, apellido, usuario, correo, rol, estado, fecha_creacion, ultimo_acceso FROM usuarios_sistema WHERE 1=1";
        $par = [];
        if ($busqueda !== '') {
            $sql .= " AND (usuario LIKE ? OR nombre LIKE ? OR apellido LIKE ? OR correo LIKE ? OR cedula LIKE ?)";
            $like = "%{$busqueda}%";
            $par[] = $like; $par[] = $like; $par[] = $like; $par[] = $like; $par[] = $like;
        }
        if ($filtro_rol !== '') {
            $sql .= " AND rol = ?";
            $par[] = $filtro_rol;
        }
        $sql .= " ORDER BY apellido ASC, nombre ASC";
        $st = $conn->prepare($sql);
        $st->execute($par);
        $usuarios = $st->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $msg_err = 'Error al consultar: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Gestión de Usuarios</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/rem_system/sistema-sms/formatos.css">
    <style>
        .rrhh-page-title .page-actions { margin-left: auto; display: flex; gap: 7px; align-items: center; }
        .user-pill { display: inline-flex; align-items: center; gap: 8px; padding: 5px 12px 5px 5px; background: #f8f9fa; border: 1px solid #dfe5ea; border-radius: 20px; font-size: 11px; font-weight: 600; color: #465d73; }
        .user-pill .avatar { width: 26px; height: 26px; background: #526b82; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 10px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 9px; }
        .stat { background: #fff; padding: 12px 14px; border-radius: 8px; border: 1px solid #dfe5ea; position: relative; overflow: hidden; }
        .stat::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: #526b82; }
        .stat.success::before { background: #50715e; }
        .stat.warning::before { background: #c58b1a; }
        .stat .icon { width: 30px; height: 30px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; margin-bottom: 6px; }
        .stat .icon.blue   { background: #eaf3fb; color: #0f6cbd; }
        .stat .icon.green  { background: #e6f4ec; color: #50715e; }
        .stat .icon.orange { background: #fdf3e3; color: #c58b1a; }
        .stat .num { font-size: 20px; font-weight: 700; color: #173a5e; font-family: 'Consolas', monospace; line-height: 1; }
        .stat .lbl { font-size: 9px; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; font-weight: 700; margin-top: 4px; }

        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; padding-bottom: 9px; border-bottom: 1px solid #dfe5ea; flex-wrap: wrap; gap: 8px; }
        .card-head h3 { margin: 0; color: #465d73; font-size: 13px; font-weight: 650; display: flex; align-items: center; gap: 6px; }
        .card-head h3 i { color: #526b82; font-size: 12px; }

        .toolbar{background:#fff;border-radius:8px;padding:10px 12px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:11px;border:1px solid #e0e5e9;box-shadow:0 1px 4px rgba(48,65,82,.03)}
        .filtros-activos{display:flex;flex-wrap:wrap;gap:6px;align-items:center;flex:1;min-width:0}
        .filtro-chip{display:inline-flex;align-items:center;gap:5px;background:#eaf3fb;color:#0f6cbd;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:600;border:1px solid #cfe4f5}
        .filtro-chip i{font-size:8px;cursor:pointer;opacity:.6;transition:.15s}
        .filtro-chip i:hover{opacity:1;color:#a64d55}
        .filtros-vacio{color:#94a0af;font-size:10.5px;font-style:italic}
        .btn-filtros{background:#526b82;color:#fff;border:none;padding:7px 14px;border-radius:7px;font-size:11px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:all .15s;position:relative;font-family:"Segoe UI",Arial,sans-serif}
        .btn-filtros:hover{background:#3f5568}
        .btn-filtros .filtro-badge{background:#c58b1a;color:#fff;border-radius:10px;font-size:9px;font-weight:700;min-width:16px;height:16px;display:inline-flex;align-items:center;justify-content:center;padding:0 5px;font-family:'Consolas',monospace}
        .btn-filtros .filtro-badge.hidden{display:none}

        .overlay-filtro{position:fixed;inset:0;background:rgba(31,48,64,.45);backdrop-filter:blur(2px);opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s;z-index:9998}
        .overlay-filtro.active{opacity:1;visibility:visible}
        .panel-filtro{position:fixed;top:0;right:0;width:380px;max-width:92vw;height:100vh;background:#fff;box-shadow:-8px 0 30px rgba(31,48,64,.18);display:flex;flex-direction:column;transform:translateX(100%);transition:transform .3s cubic-bezier(.4,0,.2,1);z-index:9999;border-left:1px solid #dfe5ea}
        .panel-filtro.active{transform:translateX(0)}
        .panel-filtro-header{padding:14px 20px;background:#526b82;color:#fff;display:flex;align-items:center;justify-content:space-between;border-bottom:3px solid #c58b1a}
        .panel-filtro-header h3{font-size:13px;font-weight:700;margin:0;display:flex;align-items:center;gap:8px;letter-spacing:.02em}
        .panel-filtro-header h3 i{font-size:13px;color:#f0c95b}
        .panel-filtro-header .close-panel{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;width:28px;height:28px;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:12px;transition:all .12s}
        .panel-filtro-header .close-panel:hover{background:#a64d55;border-color:#a64d55}
        .panel-filtro-body{padding:20px;overflow-y:auto;flex:1;display:flex;flex-direction:column;gap:14px}
        .panel-filtro-body .field-f{margin:0}
        .panel-filtro-body .field-f label{display:block;font-size:9.5px;font-weight:700;color:#6b7987;text-transform:uppercase;letter-spacing:.04em;margin-bottom:6px}
        .panel-filtro-body .field-f input,
        .panel-filtro-body .field-f select{width:100%;padding:9px 12px;border:1px solid #d4dde5;border-radius:7px;font-size:11.5px;color:#405469;outline:none;background:#fff;font-family:"Segoe UI",Arial,sans-serif;transition:.15s}
        .panel-filtro-body .field-f input:focus,
        .panel-filtro-body .field-f select:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .panel-filtro-footer{padding:14px 20px;border-top:1px solid #dfe5ea;display:flex;gap:8px;justify-content:space-between;background:#f8f9fa}

        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-ok  { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }
        .alert-err { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }

        .sms-table { width: 100%; border-collapse: collapse; font-size: 11px; }
        .sms-table thead th { background: #f8f9fa; color: #7b8895; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 8px 10px; text-align: left; border-bottom: 1px solid #dfe5ea; }
        .sms-table tbody td { padding: 8px 10px; border-bottom: 1px solid #eef2f6; color: #405469; vertical-align: middle; }
        .sms-table tbody tr:hover td { background: #f8f9fa; }

        .user-nombre { line-height: 1.3; min-width: 0; }
        .user-nombre .ape { display: block; font-weight: 700; color: #294c72; font-size: 12px; letter-spacing: .02em; }
        .user-nombre .nom { display: block; color: #5f7182; font-size: 11px; font-weight: 500; margin-top: 1px; }

        .st { display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: 700; text-transform: uppercase; }
        .st-administrador            { background: #fce7f3; color: #be185d; }
        .st-supervisor               { background: #ede9fe; color: #6d28d9; }
        .st-jefe_operaciones         { background: #fff3e0; color: #b45309; }
        .st-jefatura_general         { background: #ffe4cc; color: #92400e; }
        .st-asistente_administrativo { background: #e0f2fe; color: #0369a1; }
        .st-ejecutivo                { background: #eaf3fb; color: #0f6cbd; }
        .st-ok  { background: #e6f4ec; color: #50715e; }
        .st-err { background: #fcf3f4; color: #a64d55; }

        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border: none; border-radius: 6px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .12s; text-decoration: none; }
        .btn-primary { background: #526b82; color: #fff; }
        .btn-primary:hover { background: #435a70; }
        .btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .btn-secondary:hover { background: #dfe5ea; }
        .btn-success { background: #50715e; color: #fff; }
        .btn-success:hover { background: #40594b; }
        .btn-logout { background: #eef2f6; color: #a64d55; border: 1px solid #f3d3d6; }
        .btn-logout:hover { background: #fcf3f4; }
        .btn-ico { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border: none; border-radius: 5px; cursor: pointer; font-size: 11px; transition: all .12s; }
        .btn-ico.edit { background: #fdf3e3; color: #c58b1a; }
        .btn-ico.edit:hover { background: #f8e8c8; }
        .btn-ico.key  { background: #eaf3fb; color: #0f6cbd; }
        .btn-ico.key:hover { background: #d4e6f6; }
        .btn-ico.toggle { background: #eef2f6; color: #526b82; }
        .btn-ico.toggle:hover { background: #dfe5ea; }
        .btn-ico.del { background: #fcf3f4; color: #a64d55; }
        .btn-ico.del:hover { background: #f3d3d6; }

        .modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,.4); z-index: 9999; justify-content: center; align-items: center; padding: 20px; }
        .modal-bg.active { display: flex; }
        .modal-box { background: #fff; border-radius: 10px; max-width: 620px; width: 100%; max-height: 90vh; overflow-y: auto; }
        .modal-head { padding: 14px 20px; border-bottom: 1px solid #dfe5ea; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; }
        .modal-head h3 { font-size: 13px; font-weight: 700; color: #465d73; margin: 0; display: flex; align-items: center; gap: 6px; }
        .modal-head .close { background: none; border: none; font-size: 20px; color: #7b8895; cursor: pointer; padding: 0 6px; }
        .modal-head .close:hover { color: #a64d55; }
        .modal-body { padding: 20px; }
        .modal-foot { padding: 12px 20px; border-top: 1px solid #dfe5ea; display: flex; justify-content: flex-end; gap: 8px; background: #f8f9fa; }

        .field { margin-bottom: 12px; }
        .field label { display: block; font-size: 10px; font-weight: 700; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
        .field label .req { color: #a64d55; }
        .field input, .field select { width: 100%; padding: 8px 11px; border: 1px solid #dfe5ea; border-radius: 7px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11.5px; color: #405469; background: #fff; transition: .15s; }
        .field input:focus, .field select:focus { border-color: #526b82; outline: none; box-shadow: 0 0 0 3px rgba(82,107,130,.08); }
        .field .help { font-size: 9.5px; color: #94a0af; margin-top: 3px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .avatar-preview{width:42px;height:42px;border-radius:50%;background:#526b82;color:#fff;font-weight:700;font-size:14px;display:flex;align-items:center;justify-content:center;font-family:'Consolas',monospace;flex-shrink:0;border:2px solid #dfe5ea}
        .avatar-wrap{display:flex;align-items:center;gap:12px;margin-bottom:14px;padding:10px 14px;background:#f8f9fa;border-radius:8px;border:1px dashed #dfe5ea}

        .hint-auto { display: inline-flex; align-items: center; gap: 4px; font-size: 9px; color: #0369a1; background: #e0f2fe; padding: 2px 7px; border-radius: 10px; font-weight: 700; margin-left: 5px; }
        .hint-auto i { font-size: 8px; }

        .empty-mini { text-align: center; padding: 34px 16px; color: #94a0af; font-size: 11px; }
        .empty-mini i { font-size: 28px; color: #c8d1da; display: block; margin-bottom: 8px; }
        .page-footer { text-align: center; padding: 12px; font-size: 10px; color: #94a0af; }
        .page-footer strong { color: #526b82; }

        @media (max-width: 700px) {
            .rrhh-page-title { flex-wrap: wrap; }
            .rrhh-page-title .page-actions { width: 100%; margin-left: 0; margin-top: 8px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .field-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="has-cobrosec-sidebar">

    <?php require_once __DIR__ . '/sistema-sms/menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-users"></i></div>
            <div>
                <h1>Gestión de Usuarios</h1>
                <p>COBROSEC · Administración de cuentas de acceso</p>
            </div>
            <div class="page-actions">
                <button class="btn btn-primary" onclick="abrirModalCrear()">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </button>
                <div class="user-pill">
                    <span class="avatar"><?= strtoupper(substr($usuario_actual, 0, 2)) ?></span>
                    <?= htmlspecialchars($usuario_actual) ?>
                </div>
                <a href="logout_empleados.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </div>
        </div>

        <?php if ($msg_ok): ?>
            <div class="alert alert-ok"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg_ok) ?></div>
        <?php endif; ?>
        <?php if ($msg_err): ?>
            <div class="alert alert-err"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($msg_err) ?></div>
        <?php endif; ?>

        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-chart-simple"></i> Resumen</h3>
            </div>
            <div class="stats-grid">
                <div class="stat">
                    <div class="icon blue"><i class="fas fa-users"></i></div>
                    <div class="num"><?= $stats['total'] ?></div>
                    <div class="lbl">Total Usuarios</div>
                </div>
                <div class="stat success">
                    <div class="icon green"><i class="fas fa-user-check"></i></div>
                    <div class="num"><?= $stats['activos'] ?></div>
                    <div class="lbl">Activos</div>
                </div>
                <div class="stat warning">
                    <div class="icon orange"><i class="fas fa-user-slash"></i></div>
                    <div class="num"><?= $stats['inactivos'] ?></div>
                    <div class="lbl">Inactivos</div>
                </div>
                <div class="stat">
                    <div class="icon blue"><i class="fas fa-shield-halved"></i></div>
                    <div class="num"><?= count($stats['roles']) ?></div>
                    <div class="lbl">Roles</div>
                </div>
            </div>
        </div>

        <div class="toolbar">
            <div class="filtros-activos" id="filtrosActivos">
                <span class="filtros-vacio">Sin filtros aplicados</span>
            </div>
            <button class="btn-filtros" onclick="abrirPanelFiltro()">
                <i class="fas fa-filter"></i>
                <span>Filtros</span>
                <span class="filtro-badge hidden" id="filtroBadge">0</span>
            </button>
        </div>

        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-list"></i> Lista de Usuarios</h3>
                <span style="font-size:9.5px;color:#7b8895;font-weight:700"><?= count($usuarios) ?> registro<?= count($usuarios) !== 1 ? 's' : '' ?></span>
            </div>

            <?php if (empty($usuarios)): ?>
                <div class="empty-mini">
                    <i class="fas fa-users-slash"></i>
                    <p>No hay usuarios <?= $busqueda || $filtro_rol ? 'que coincidan' : 'registrados' ?></p>
                </div>
            <?php else: ?>
                <div style="overflow-x:auto">
                    <table class="sms-table">
                        <thead>
                            <tr>
                                <th>Cédula</th>
                                <th>Usuario</th>
                                <th>Apellidos y Nombres</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Último acceso</th>
                                <th style="width:120px">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u):
                                $rolKey = strtolower((string)($u['rol'] ?? 'ejecutivo'));
                                $rolClase = 'st-' . $rolKey;
                                $apellido = trim((string)($u['apellido'] ?? ''));
                                $nombre   = trim((string)($u['nombre'] ?? ''));
                            ?>
                            <tr>
                                <td style="font-family:'Consolas',monospace;font-size:10.5px;color:#465d73">
                                    <?= htmlspecialchars($u['cedula'] ?? '—') ?>
                                </td>
                                <td><strong style="color:#465d73"><?= htmlspecialchars($u['usuario']) ?></strong></td>
                                <td>
                                    <div class="user-nombre">
                                        <span class="ape"><?= htmlspecialchars($apellido ?: '—') ?></span>
                                        <span class="nom"><?= htmlspecialchars($nombre ?: '') ?></span>
                                    </div>
                                </td>
                                <td style="font-size:10.5px"><?= htmlspecialchars($u['correo'] ?? '—') ?></td>
                                <td><span class="st <?= $rolClase ?>"><?= htmlspecialchars(etiquetaRol((string)($u['rol'] ?? '—'))) ?></span></td>
                                <td>
                                    <?php if ($u['estado'] === 'activo'): ?>
                                        <span class="st st-ok"><i class="fas fa-check-circle"></i> Activo</span>
                                    <?php else: ?>
                                        <span class="st st-err"><i class="fas fa-times-circle"></i> Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:10px;color:#7b8895">
                                    <?= $u['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($u['ultimo_acceso'])) : '—' ?>
                                </td>
                                <td>
                                    <div style="display:flex;gap:3px;flex-wrap:wrap">
                                        <button class="btn-ico edit" title="Editar" onclick='abrirModalEditar(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-ico key" title="Cambiar contraseña" onclick="abrirModalPassword(<?= (int)$u['id_usuario'] ?>, '<?= htmlspecialchars($u['usuario'], ENT_QUOTES) ?>')">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="accion" value="toggle_estado">
                                            <input type="hidden" name="id" value="<?= $u['id_usuario'] ?>">
                                            <button type="submit" class="btn-ico toggle" title="<?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?>">
                                                <i class="fas fa-<?= $u['estado'] === 'activo' ? 'toggle-on' : 'toggle-off' ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar el usuario <?= htmlspecialchars($u['usuario'], ENT_QUOTES) ?>?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= $u['id_usuario'] ?>">
                                            <button type="submit" class="btn-ico del" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="ui-card">
            <div class="page-footer">
                <i class="fas fa-shield-alt"></i>
                &copy; <?= date('Y') ?> <strong>COBROSEC</strong> · Sistema de Gestión de Usuarios
            </div>
        </div>

    </div>

    <!-- ============ PANEL FLOTANTE DE FILTROS ============ -->
    <div class="overlay-filtro" id="overlayFiltro" onclick="cerrarPanelFiltro()"></div>

    <aside class="panel-filtro" id="panelFiltro" aria-hidden="true">
        <div class="panel-filtro-header">
            <h3><i class="fas fa-filter"></i> Filtros de búsqueda</h3>
            <button class="close-panel" onclick="cerrarPanelFiltro()" title="Cerrar (Esc)">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="panel-filtro-body">
            <div class="field-f">
                <label>Buscar</label>
                <input type="text" id="filtroBuscar" placeholder="Cédula, usuario, apellido, nombre, correo..."
                       oninput="aplicarFiltros()">
            </div>

            <div class="field-f">
                <label>Rol</label>
                <select id="filtroRol" onchange="aplicarFiltros()">
                    <option value="">Todos los roles</option>
                    <?php foreach ($stats['roles'] as $r): ?>
                        <option value="<?= htmlspecialchars($r) ?>"><?= htmlspecialchars(etiquetaRol((string)$r)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field-f">
                <label>Estado</label>
                <select id="filtroEstado" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>
        </div>

        <div class="panel-filtro-footer">
            <button class="btn btn-secondary" onclick="limpiarFiltros()">
                <i class="fas fa-times"></i> Limpiar
            </button>
            <button class="btn btn-primary" onclick="cerrarPanelFiltro()">
                <i class="fas fa-check"></i> Aplicar
            </button>
        </div>
    </aside>

    <!-- MODAL CREAR -->
    <div class="modal-bg" id="modalCrear">
        <div class="modal-box">
            <div class="modal-head">
                <h3><i class="fas fa-user-plus" style="color:#526b82"></i> Nuevo Usuario</h3>
                <button class="close" onclick="cerrarModal('modalCrear')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="crear">

                    <div class="avatar-wrap">
                        <div class="avatar-preview" id="previewAvatarNuevo">?</div>
                        <div style="flex:1">
                            <div style="font-size:10px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.04em">Vista previa</div>
                            <div style="font-size:12px;color:#465d73;font-weight:600" id="previewNombreNuevo">Apellido Nombre</div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Cédula</label>
                        <input type="text" name="cedula" maxlength="20" placeholder="Ej: 1712345678" pattern="[0-9]{6,20}" title="Solo números (6 a 20 dígitos)">
                        <div class="help">Opcional · Solo números</div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Apellido <span class="req">*</span></label>
                            <input type="text" name="apellido" id="nuevo_apellido" required maxlength="100" placeholder="CENTENO" style="text-transform:uppercase">
                        </div>
                        <div class="field">
                            <label>Nombre <span class="req">*</span></label>
                            <input type="text" name="nombre" id="nuevo_nombre" required maxlength="100" placeholder="ELVIS PAUL" style="text-transform:uppercase">
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>
                                Usuario <span class="req">*</span>
                                <span class="hint-auto" id="hintAutoUsuario" style="display:none"><i class="fas fa-wand-magic-sparkles"></i> auto</span>
                            </label>
                            <input type="text" name="usuario" id="nuevo_usuario" required maxlength="100" placeholder="epcenteno">
                            <div class="help">Iniciales del nombre + apellido · editable</div>
                        </div>
                        <div class="field">
                            <label>Correo <span class="req">*</span></label>
                            <input type="email" name="correo" required maxlength="255" placeholder="ejemplo@cobrosec.ec">
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Rol <span class="req">*</span></label>
                            <select name="rol" required>
                                <option value="ejecutivo" selected>Ejecutivo</option>
                                <option value="asistente_administrativo">Asistente Administrativo</option>
                                <option value="jefe_operaciones">Jefe de Operaciones</option>
                                <option value="jefatura_general">Jefatura General</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Estado <span class="req">*</span></label>
                            <select name="estado" required>
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Contraseña <span class="req">*</span></label>
                        <input type="password" name="password" required minlength="4" placeholder="Mínimo 4 caracteres">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalCrear')">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal-bg" id="modalEditar">
        <div class="modal-box">
            <div class="modal-head">
                <h3><i class="fas fa-user-edit" style="color:#c58b1a"></i> Editar Usuario</h3>
                <button class="close" onclick="cerrarModal('modalEditar')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" id="ed_id">

                    <div class="avatar-wrap">
                        <div class="avatar-preview" id="previewAvatarEditar">?</div>
                        <div style="flex:1">
                            <div style="font-size:10px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.04em">Vista previa</div>
                            <div style="font-size:12px;color:#465d73;font-weight:600" id="previewNombreEditar">Apellido Nombre</div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Cédula</label>
                        <input type="text" name="cedula" id="ed_cedula" maxlength="20" placeholder="Ej: 1712345678" pattern="[0-9]{6,20}" title="Solo números (6 a 20 dígitos)">
                        <div class="help">Opcional · Solo números</div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Apellido <span class="req">*</span></label>
                            <input type="text" name="apellido" id="ed_apellido" required maxlength="100" style="text-transform:uppercase">
                        </div>
                        <div class="field">
                            <label>Nombre <span class="req">*</span></label>
                            <input type="text" name="nombre" id="ed_nombre" required maxlength="100" style="text-transform:uppercase">
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Usuario <span class="req">*</span></label>
                            <input type="text" name="usuario" id="ed_usuario" required maxlength="100">
                        </div>
                        <div class="field">
                            <label>Correo <span class="req">*</span></label>
                            <input type="email" name="correo" id="ed_correo" required maxlength="255">
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Rol <span class="req">*</span></label>
                            <select name="rol" id="ed_rol" required>
                                <option value="ejecutivo">Ejecutivo</option>
                                <option value="asistente_administrativo">Asistente Administrativo</option>
                                <option value="jefe_operaciones">Jefe de Operaciones</option>
                                <option value="jefatura_general">Jefatura General</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Estado <span class="req">*</span></label>
                            <select name="estado" id="ed_estado" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Nueva contraseña</label>
                        <input type="password" name="password" minlength="4" placeholder="Vacío = no cambiar">
                        <div class="help">Solo se actualiza si escribes algo</div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalEditar')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PASSWORD -->
    <div class="modal-bg" id="modalPassword">
        <div class="modal-box" style="max-width:400px">
            <div class="modal-head">
                <h3><i class="fas fa-key" style="color:#0f6cbd"></i> Cambiar contraseña</h3>
                <button class="close" onclick="cerrarModal('modalPassword')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="reset_password">
                    <input type="hidden" name="id" id="pw_id">
                    <div class="field">
                        <label>Usuario</label>
                        <input type="text" id="pw_usuario" disabled style="background:#f8f9fa;color:#7b8895">
                    </div>
                    <div class="field">
                        <label>Nueva contraseña <span class="req">*</span></label>
                        <input type="password" name="nueva_password" required minlength="4" placeholder="Mínimo 4 caracteres">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal('modalPassword')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                </div>
            </form>
        </div>
    </div>

<script>
/* ═══════════════════════════════════════════════════════
   AUTO-GENERACIÓN DE USUARIO
   ═══════════════════════════════════════════════════════ */
let usuarioEditadoManualmente = false;

function normalizarTexto(s) {
    return (s || '')
        .toUpperCase()
        .replace(/[ÁÀÄÂÃ]/g, 'A')
        .replace(/[ÉÈËÊ]/g, 'E')
        .replace(/[ÍÌÏÎ]/g, 'I')
        .replace(/[ÓÒÖÔÕ]/g, 'O')
        .replace(/[ÚÙÜÛ]/g, 'U')
        .replace(/Ñ/g, 'N')
        .replace(/[^A-Z\s]/g, '')
        .trim();
}

function generarUsuarioDesdeNombreApellido(nombre, apellido) {
    const nom = normalizarTexto(nombre);
    const ape = normalizarTexto(apellido);
    if (!ape) return '';

    const iniciales = nom.split(/\s+/).filter(Boolean).map(w => w[0]).join('');
    const primerApellido = ape.split(/\s+/).filter(Boolean)[0] || '';

    return (iniciales + primerApellido).toLowerCase();
}

function autogenerarUsuario() {
    const inputNombre   = document.getElementById('nuevo_nombre');
    const inputApellido = document.getElementById('nuevo_apellido');
    const inputUsuario  = document.getElementById('nuevo_usuario');
    const hint          = document.getElementById('hintAutoUsuario');

    if (!inputNombre || !inputApellido || !inputUsuario) return;
    if (usuarioEditadoManualmente) return;

    const nombre   = inputNombre.value.trim();
    const apellido = inputApellido.value.trim();
    const generado = generarUsuarioDesdeNombreApellido(nombre, apellido);

    inputUsuario.value = generado;

    if (hint) {
        hint.style.display = generado ? 'inline-flex' : 'none';
    }
}

function marcarUsuarioEditado(input) {
    const hint = document.getElementById('hintAutoUsuario');
    const nombre   = document.getElementById('nuevo_nombre')?.value.trim() || '';
    const apellido = document.getElementById('nuevo_apellido')?.value.trim() || '';
    const generado = generarUsuarioDesdeNombreApellido(nombre, apellido);

    if (input.value.trim() === generado && generado !== '') {
        usuarioEditadoManualmente = false;
        if (hint) hint.style.display = 'inline-flex';
    } else {
        usuarioEditadoManualmente = true;
        if (hint) hint.style.display = 'none';
    }
}

/* ═══════════════════════════════════════════════════════
   FILTROS
   ═══════════════════════════════════════════════════════ */
function abrirPanelFiltro() {
    document.getElementById('panelFiltro').classList.add('active');
    document.getElementById('overlayFiltro').classList.add('active');
    document.getElementById('panelFiltro').setAttribute('aria-hidden', 'false');
    setTimeout(() => document.getElementById('filtroBuscar').focus(), 300);
}
function cerrarPanelFiltro() {
    document.getElementById('panelFiltro').classList.remove('active');
    document.getElementById('overlayFiltro').classList.remove('active');
    document.getElementById('panelFiltro').setAttribute('aria-hidden', 'true');
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        cerrarPanelFiltro();
        document.querySelectorAll('.modal-bg.active').forEach(m => m.classList.remove('active'));
        document.body.style.overflow = 'auto';
    }
});

function aplicarFiltros() {
    const q = document.getElementById('filtroBuscar').value.trim().toUpperCase();
    const rol = document.getElementById('filtroRol').value.toLowerCase();
    const estado = document.getElementById('filtroEstado').value.toLowerCase();

    const filas = document.querySelectorAll('.sms-table tbody tr');
    let visibles = 0;
    filas.forEach(fila => {
        const texto = fila.textContent.toUpperCase();
        const rolSpan = fila.querySelector('.st:not(.st-ok):not(.st-err)');
        const rolFila = (rolSpan?.className.match(/st-([a-z_]+)/i)?.[1] || '').toLowerCase();
        const estadoFila = (fila.querySelector('.st-ok, .st-err')?.textContent || '').trim().toLowerCase();

        const okQ = !q || texto.includes(q);
        const okRol = !rol || rolFila === rol;
        const okEstado = !estado || estadoFila.includes(estado);

        const visible = okQ && okRol && okEstado;
        fila.style.display = visible ? '' : 'none';
        if (visible) visibles++;
    });

    actualizarBadgeFiltros();
    actualizarChipsFiltros();
}

function limpiarFiltros() {
    document.getElementById('filtroBuscar').value = '';
    document.getElementById('filtroRol').value = '';
    document.getElementById('filtroEstado').value = '';
    aplicarFiltros();
}

function contarFiltros() {
    let n = 0;
    if (document.getElementById('filtroBuscar').value.trim()) n++;
    if (document.getElementById('filtroRol').value) n++;
    if (document.getElementById('filtroEstado').value) n++;
    return n;
}

function actualizarBadgeFiltros() {
    const b = document.getElementById('filtroBadge');
    const n = contarFiltros();
    if (n > 0) { b.textContent = n; b.classList.remove('hidden'); }
    else { b.classList.add('hidden'); }
}

function actualizarChipsFiltros() {
    const cont = document.getElementById('filtrosActivos');
    const chips = [];

    const q = document.getElementById('filtroBuscar').value.trim();
    const rolSel = document.getElementById('filtroRol');
    const rol = rolSel.value;
    const rolTxt = rolSel.options[rolSel.selectedIndex]?.textContent?.trim() || rol;
    const est = document.getElementById('filtroEstado').value;

    if (q) chips.push({ id: 'filtroBuscar', label: `🔍 ${q}` });
    if (rol) chips.push({ id: 'filtroRol', label: `🛡️ ${rolTxt}` });
    if (est) chips.push({ id: 'filtroEstado', label: `⚡ ${est === 'activo' ? 'Activos' : 'Inactivos'}` });

    if (chips.length === 0) {
        cont.innerHTML = '<span class="filtros-vacio">Sin filtros aplicados</span>';
        return;
    }

    cont.innerHTML = chips.map(c =>
        `<span class="filtro-chip">${c.label}<i class="fas fa-times" onclick="quitarFiltro('${c.id}')"></i></span>`
    ).join('');
}

function quitarFiltro(id) {
    const el = document.getElementById(id);
    if (el) el.value = '';
    aplicarFiltros();
}

function inicialesDe(apellido, nombre) {
    const a = (apellido || '').trim();
    const n = (nombre || '').trim();
    let ini = '';
    if (a) ini += a[0];
    if (n) ini += n[0];
    return ini.toUpperCase() || '?';
}

function actualizarPreview(tipo) {
    const form = tipo === 'nuevo'
        ? document.querySelector('#modalCrear form')
        : document.querySelector('#modalEditar form');
    if (!form) return;

    const apellido = form.querySelector('[name="apellido"]').value.trim();
    const nombre = form.querySelector('[name="nombre"]').value.trim();
    const display = `${apellido} ${nombre}`.trim();

    const avatarEl = document.getElementById(tipo === 'nuevo' ? 'previewAvatarNuevo' : 'previewAvatarEditar');
    const nombreEl = document.getElementById(tipo === 'nuevo' ? 'previewNombreNuevo' : 'previewNombreEditar');

    if (avatarEl) avatarEl.textContent = inicialesDe(apellido, nombre);
    if (nombreEl) nombreEl.textContent = display || 'Apellido Nombre';
}

function abrirModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
}
function cerrarModal(id) {
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = 'auto';
}

function abrirModalCrear() {
    var m = document.getElementById('modalCrear');
    m.querySelectorAll('input[type=text],input[type=email],input[type=password]').forEach(i => i.value = '');
    m.querySelector('select[name=rol]').value = 'ejecutivo';
    m.querySelector('select[name=estado]').value = 'activo';
    usuarioEditadoManualmente = false;
    const hint = document.getElementById('hintAutoUsuario');
    if (hint) hint.style.display = 'none';
    actualizarPreview('nuevo');
    abrirModal('modalCrear');
}

function abrirModalEditar(u) {
    document.getElementById('ed_id').value = u.id_usuario;
    document.getElementById('ed_cedula').value = u.cedula || '';
    document.getElementById('ed_apellido').value = u.apellido || '';
    document.getElementById('ed_nombre').value = u.nombre || '';
    document.getElementById('ed_usuario').value = u.usuario || '';
    document.getElementById('ed_correo').value = u.correo || '';
    document.getElementById('ed_rol').value = u.rol || 'ejecutivo';
    document.getElementById('ed_estado').value = u.estado || 'activo';
    document.querySelector('#modalEditar input[name=password]').value = '';
    actualizarPreview('editar');
    abrirModal('modalEditar');
}

function abrirModalPassword(id, usuario) {
    document.getElementById('pw_id').value = id;
    document.getElementById('pw_usuario').value = usuario;
    document.getElementById('modalPassword').querySelector('input[name=nueva_password]').value = '';
    abrirModal('modalPassword');
}

document.querySelectorAll('.modal-bg').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) { m.classList.remove('active'); document.body.style.overflow = 'auto'; } });
});

function inicializarEmpleados() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('q'))    document.getElementById('filtroBuscar').value = urlParams.get('q');
    if (urlParams.get('rol'))  document.getElementById('filtroRol').value = urlParams.get('rol');
    aplicarFiltros();

    const inputNombre   = document.getElementById('nuevo_nombre');
    const inputApellido = document.getElementById('nuevo_apellido');
    const inputUsuario  = document.getElementById('nuevo_usuario');

    if (inputNombre && inputApellido && inputUsuario) {
        if (inputNombre.dataset.bound === '1') return;
        inputNombre.dataset.bound = '1';
        inputApellido.dataset.bound = '1';
        inputUsuario.dataset.bound = '1';

        inputNombre.addEventListener('input', () => {
            autogenerarUsuario();
            actualizarPreview('nuevo');
        });
        inputApellido.addEventListener('input', () => {
            autogenerarUsuario();
            actualizarPreview('nuevo');
        });
        inputUsuario.addEventListener('input', () => {
            marcarUsuarioEditado(inputUsuario);
        });

        const edApellido = document.getElementById('ed_apellido');
        const edNombre   = document.getElementById('ed_nombre');
        if (edApellido && edNombre) {
            edApellido.addEventListener('input', () => actualizarPreview('editar'));
            edNombre.addEventListener('input', () => actualizarPreview('editar'));
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inicializarEmpleados);
} else {
    inicializarEmpleados();
}
</script>

</body>
</html>