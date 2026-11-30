<?php
require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

// Validar sesión
$uid = rrhh_usuario_id();
if ($uid <= 0) {
    header('Location: ../../login_empleados.php');
    exit;
}

$pdo = rrhh_db();
$rol = rrhh_usuario_rol();
$esJefatura = in_array($rol, ['administrador', 'jefe_operaciones', 'jefatura_general']);

// Mostrar errores para evitar pantallas en blanco
error_reporting(E_ALL);
ini_set('display_errors', '1');

$mensaje = '';
$err = false;
$justificaciones = [];

try {
    // --- PROCESAR SUBIDA DE ARCHIVO (POST) ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['documento'])) {
        $fecha = $_POST['fecha'] ?? '';
        $tipo = $_POST['tipo'] ?? '';
        $obs = $_POST['observacion'] ?? '';
        
        if ($fecha && $tipo && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));
            $permitidos = ['pdf', 'jpg', 'jpeg', 'png'];
            
            if (in_array($ext, $permitidos) && $_FILES['documento']['size'] <= 5242880) { 
                
                // 1. Obtener los datos del usuario (Nombre y Apellido)
                $stUser = $pdo->prepare("SELECT nombre, apellido FROM usuarios_sistema WHERE id_usuario = ?");
                $stUser->execute([$uid]);
                $user = $stUser->fetch();
                
                // 2. Generar siglas del ejecutivo (Primera letra de cada palabra)
                // Ejemplo: Elvis Paul Centeno Defas -> EPCD
                $nombreCompleto = trim($user['nombre'] . ' ' . $user['apellido']);
                $palabras = explode(' ', $nombreCompleto);
                $siglasEjecutivo = '';
                
                foreach ($palabras as $palabra) {
                    if (trim($palabra) !== '') {
                        $siglasEjecutivo .= strtoupper(substr(trim($palabra), 0, 1));
                    }
                }
                // Por si acaso hay más de 4 nombres, limitamos a 4 letras
                $siglasEjecutivo = substr($siglasEjecutivo, 0, 4);

                // 3. Generar siglas del documento según el motivo
                $siglasDoc = 'DOC';
                if ($tipo === 'Certificado Médico') $siglasDoc = 'CM';
                elseif ($tipo === 'Calamidad Doméstica') $siglasDoc = 'CD';
                elseif ($tipo === 'Citación Judicial') $siglasDoc = 'CJ';
                elseif ($tipo === 'Permiso Especial') $siglasDoc = 'PE';

                // 4. Formatear fecha a DDMMYYYY
                $fechaFormateada = date('dmY', strtotime($fecha));

                // 5. Armar el nombre final: 27102026-CM-EPCD.pdf
                $nombreArchivo = "{$fechaFormateada}-{$siglasDoc}-{$siglasEjecutivo}.{$ext}";

                // Evitar que se sobreescriba si suben dos veces el mismo día con el mismo tipo
                $contador = 1;
                while (file_exists(__DIR__ . '/uploads/justificaciones/' . $nombreArchivo)) {
                    $nombreArchivo = "{$fechaFormateada}-{$siglasDoc}-{$siglasEjecutivo}-v{$contador}.{$ext}";
                    $contador++;
                }
                
                $carpetaDestino = __DIR__ . '/uploads/justificaciones/';
                if (!file_exists($carpetaDestino)) {
                    mkdir($carpetaDestino, 0777, true);
                }
                
                $rutaDestino = $carpetaDestino . $nombreArchivo;
                
                if (move_uploaded_file($_FILES['documento']['tmp_name'], $rutaDestino)) {
                    $stmt = $pdo->prepare("INSERT INTO rrhh_justificaciones (usuario_id, fecha_justificada, tipo_justificacion, archivo_ruta, observacion_ejecutivo, estado) VALUES (?, ?, ?, ?, ?, 'PENDIENTE')");
                    $stmt->execute([$uid, $fecha, $tipo, $nombreArchivo, $obs]);
                    
                    $_SESSION['flash_just'] = ['tipo' => 'exito', 'msg' => 'Documento subido correctamente como: ' . $nombreArchivo];
                    header('Location: justificaciones.php');
                    exit;
                } else {
                    $mensaje = "Error al guardar el archivo en el servidor. Verifica los permisos de la carpeta uploads/justificaciones.";
                    $err = true;
                }
            } else {
                $mensaje = "Formato no válido o archivo supera los 5MB (Solo PDF/JPG).";
                $err = true;
            }
        } else {
            $mensaje = "Todos los campos son obligatorios o hubo un error en la subida.";
            $err = true;
        }
    }

    // --- PROCESAR APROBACIÓN/RECHAZO (POST) ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $esJefatura && isset($_POST['accion_jefe'])) {
        $idJust = (int)$_POST['id_justificacion'];
        $accion = $_POST['accion_jefe'];
        $obsJefe = $_POST['observacion_jefe'] ?? '';
        
        if (in_array($accion, ['APROBADO', 'RECHAZADO'])) {
            $stmt = $pdo->prepare("UPDATE rrhh_justificaciones SET estado = ?, aprobado_por = ?, observacion_jefatura = ? WHERE id = ?");
            $stmt->execute([$accion, $uid, $obsJefe, $idJust]);
            $_SESSION['flash_just'] = ['tipo' => 'exito', 'msg' => 'Estado actualizado correctamente.'];
        }
        header('Location: justificaciones.php');
        exit;
    }

    // --- RECUPERAR MENSAJES FLASH ---
    if (!empty($_SESSION['flash_just'])) {
        $mensaje = $_SESSION['flash_just']['msg'];
        $err = $_SESSION['flash_just']['tipo'] === 'error';
        unset($_SESSION['flash_just']);
    }

    // Obtener historial (Usando LEFT JOIN por seguridad)
    if ($esJefatura) {
        $stmt = $pdo->query("
            SELECT j.*, u.nombre, u.apellido, u.cedula 
            FROM rrhh_justificaciones j 
            LEFT JOIN usuarios_sistema u ON j.usuario_id = u.id_usuario 
            ORDER BY j.estado ASC, j.creado_en DESC
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT j.*, u.nombre, u.apellido 
            FROM rrhh_justificaciones j 
            LEFT JOIN usuarios_sistema u ON j.usuario_id = u.id_usuario 
            WHERE j.usuario_id = ? 
            ORDER BY j.creado_en DESC
        ");
        $stmt->execute([$uid]);
    }
    $justificaciones = $stmt->fetchAll();

} catch (Throwable $e) {
    $mensaje = "Error de Base de Datos: " . $e->getMessage();
    $err = true;
}

rrhh_header('Mis Documentos', 'Sube y revisa certificados de justificación', 'fa-file-medical');
?>

<style>
.modal-doc { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.6); backdrop-filter: blur(3px); align-items: center; justify-content: center; padding: 20px; }
.modal-doc.visible { display: flex; }
.modal-doc-content { background: #fff; width: 100%; max-width: 800px; height: 85vh; border-radius: 8px; display: flex; flex-direction: column; box-shadow: 0 10px 25px rgba(0,0,0,0.2); overflow: hidden; }
.modal-doc-header { background: #f8fafc; padding: 12px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.modal-doc-header h3 { margin: 0; font-size: 14px; color: #1e293b; font-weight: 700; }
.btn-close-doc { background: transparent; border: none; font-size: 20px; color: #64748b; cursor: pointer; transition: color 0.2s; }
.btn-close-doc:hover { color: #dc2626; }
.modal-doc-body { flex: 1; background: #525659; display: flex; justify-content: center; align-items: center; }
.modal-doc-body iframe, .modal-doc-body img { width: 100%; height: 100%; border: none; display: block; object-fit: contain; }
</style>

<div class="container-fluid">
    <?php if ($mensaje !== ''): ?>
        <div class="alert" style="padding:15px; margin-bottom:20px; border-radius:6px; background:<?= $err ? '#fee2e2' : '#dcfce7' ?>; color:<?= $err ? '#991b1b' : '#166534' ?>; border:1px solid <?= $err ? '#fecaca' : '#bbf7d0' ?>;">
            <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
            <?= h($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if (!$esJefatura): ?>
    <!-- Formulario para Ejecutivos -->
    <div class="ui-card mb-4" style="margin-bottom:20px; background:#fff; border-radius:8px; border:1px solid #e2e8f0;">
        <div style="background:#eaf3fb; color:#0f6cbd; padding:12px; font-weight:bold; border-bottom:1px solid #dbe4ee; border-radius:8px 8px 0 0;">
            <i class="fas fa-upload"></i> Subir Nuevo Certificado
        </div>
        <div style="padding: 20px;">
            <form method="POST" enctype="multipart/form-data">
                <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px; margin-bottom:15px;">
                    <div>
                        <label style="font-size:11px; font-weight:bold; color:#465d73; display:block; margin-bottom:5px;">Fecha a Justificar</label>
                        <input type="date" name="fecha" required max="<?= date('Y-m-d') ?>" style="width:100%; padding:8px; border:1px solid #d7dfe6; border-radius:6px;">
                    </div>
                    <div>
                        <label style="font-size:11px; font-weight:bold; color:#465d73; display:block; margin-bottom:5px;">Motivo</label>
                        <select name="tipo" required style="width:100%; padding:8px; border:1px solid #d7dfe6; border-radius:6px;">
                            <option value="">Seleccione...</option>
                            <option value="Certificado Médico">Certificado Médico</option>
                            <option value="Calamidad Doméstica">Calamidad Doméstica</option>
                            <option value="Citación Judicial">Citación Judicial</option>
                            <option value="Permiso Especial">Permiso Especial</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:11px; font-weight:bold; color:#465d73; display:block; margin-bottom:5px;">Documento (PDF/JPG)</label>
                        <input type="file" name="documento" accept=".pdf,.jpg,.jpeg,.png" required style="width:100%; padding:6px; border:1px solid #d7dfe6; border-radius:6px;">
                    </div>
                </div>
                <div style="margin-bottom:15px;">
                    <label style="font-size:11px; font-weight:bold; color:#465d73; display:block; margin-bottom:5px;">Observación (Opcional)</label>
                    <textarea name="observacion" rows="2" placeholder="Ej: Reposo por 48 horas..." style="width:100%; padding:8px; border:1px solid #d7dfe6; border-radius:6px;"></textarea>
                </div>
                <button type="submit" style="background:#526b82; color:#fff; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; font-weight:bold;"><i class="fas fa-upload"></i> Subir Documento</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabla de Historial -->
    <div class="ui-card" style="background:#fff; border-radius:8px; border:1px solid #e2e8f0; overflow:hidden;">
        <div style="background:#f8fafc; padding:12px; font-weight:bold; border-bottom:1px solid #dbe4ee; color:#465d73;">
            <?= $esJefatura ? 'Revisión de Justificaciones Pendientes' : 'Mis Documentos Subidos' ?>
        </div>
        <table style="width:100%; border-collapse:collapse; font-size:12px;">
            <thead>
                <tr style="background:#f1f5f9; text-align:left; color:#475569;">
                    <th style="padding:10px; border-bottom:1px solid #e2e8f0;">Fecha</th>
                    <?php if ($esJefatura): ?><th style="padding:10px; border-bottom:1px solid #e2e8f0;">Ejecutivo</th><?php endif; ?>
                    <th style="padding:10px; border-bottom:1px solid #e2e8f0;">Motivo</th>
                    <th style="padding:10px; border-bottom:1px solid #e2e8f0;">Documento</th>
                    <th style="padding:10px; border-bottom:1px solid #e2e8f0;">Estado</th>
                    <th style="padding:10px; border-bottom:1px solid #e2e8f0;">Observación</th>
                    <?php if ($esJefatura): ?><th style="padding:10px; border-bottom:1px solid #e2e8f0;">Acción</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($justificaciones)): ?>
                    <tr><td colspan="<?= $esJefatura ? '7' : '5' ?>" style="text-align:center; padding:30px; color:#7b8895;">No hay documentos registrados o hubo un problema al cargarlos.</td></tr>
                <?php endif; ?>
                
                <?php foreach ($justificaciones as $j): 
                    $ext = strtolower(pathinfo($j['archivo_ruta'] ?? '', PATHINFO_EXTENSION));
                    $rutaDoc = "uploads/justificaciones/" . h($j['archivo_ruta'] ?? '');
                ?>
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:10px;"><?= date('d/m/Y', strtotime($j['fecha_justificada'])) ?></td>
                    <?php if ($esJefatura): ?>
                    <td style="padding:10px;"><?= h(($j['nombre'] ?? '') . ' ' . ($j['apellido'] ?? '')) ?><br><small style="color:#64748b;"><?= h($j['cedula'] ?? '') ?></small></td>
                    <?php endif; ?>
                    <td style="padding:10px;"><?= h($j['tipo_justificacion']) ?></td>
                    <td style="padding:10px;">
                        <button type="button" onclick="abrirModalDocumento('<?= $rutaDoc ?>', '<?= $ext ?>')" style="background:#f8fafc; border:1px solid #d7dfe6; padding: 4px 8px; border-radius:4px; font-size: 11px; cursor:pointer; color:#0f6cbd;">
                            <i class="fas fa-eye"></i> Ver
                        </button>
                    </td>
                    <td style="padding:10px;">
                        <?php if ($j['estado'] === 'PENDIENTE'): ?>
                            <span style="background:#fff4e3; color:#a57d1a; padding:4px 8px; border-radius:4px; font-size:10px; font-weight:bold;"><i class="fas fa-clock"></i> Pendiente</span>
                        <?php elseif ($j['estado'] === 'APROBADO'): ?>
                            <span style="background:#dcfce7; color:#166534; padding:4px 8px; border-radius:4px; font-size:10px; font-weight:bold;"><i class="fas fa-check"></i> Aprobado</span>
                        <?php else: ?>
                            <span style="background:#fee2e2; color:#991b1b; padding:4px 8px; border-radius:4px; font-size:10px; font-weight:bold;"><i class="fas fa-times"></i> Rechazado</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:10px;">
                        <?= h($j['observacion_ejecutivo'] ?? '') ?>
                        <?php if ($esJefatura && !empty($j['observacion_jefatura'])): ?>
                            <br><small style="color:#64748b;"><b>Jefe:</b> <?= h($j['observacion_jefatura']) ?></small>
                        <?php endif; ?>
                    </td>
                    <?php if ($esJefatura && $j['estado'] === 'PENDIENTE'): ?>
                    <td style="padding:10px;">
                        <form method="POST" style="display:flex; gap:5px; justify-content:center; margin:0;">
                            <input type="hidden" name="id_justificacion" value="<?= $j['id'] ?>">
                            <input type="text" name="observacion_jefe" placeholder="Motivo..." style="width:80px; padding: 4px; font-size:11px; border:1px solid #d7dfe6; border-radius:4px;">
                            <button type="submit" name="accion_jefe" value="APROBADO" style="background:#dcfce7; color:#166534; border:1px solid #bbf7d0; padding: 4px 8px; border-radius:4px; cursor:pointer;" title="Aprobar"><i class="fas fa-check"></i></button>
                            <button type="submit" name="accion_jefe" value="RECHAZADO" style="background:#fee2e2; color:#991b1b; border:1px solid #fecaca; padding: 4px 8px; border-radius:4px; cursor:pointer;" title="Rechazar"><i class="fas fa-times"></i></button>
                        </form>
                    </td>
                    <?php elseif ($esJefatura): ?>
                    <td style="padding:10px;"></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL PARA VER EL DOCUMENTO -->
<div id="modalVerDocumento" class="modal-doc">
    <div class="modal-doc-content">
        <div class="modal-doc-header">
            <h3><i class="fas fa-file-alt"></i> Visualización de Documento</h3>
            <button type="button" class="btn-close-doc" onclick="cerrarModalDocumento()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-doc-body" id="modalDocBody">
            <!-- Aquí se inyecta el iframe o la imagen -->
        </div>
    </div>
</div>

<script>
function abrirModalDocumento(ruta, extension) {
    const body = document.getElementById('modalDocBody');
    body.innerHTML = '';
    
    if (extension === 'pdf') {
        body.innerHTML = `<iframe src="${ruta}" title="Documento PDF"></iframe>`;
    } else {
        body.innerHTML = `<img src="${ruta}" alt="Documento Imagen">`;
    }
    
    document.getElementById('modalVerDocumento').classList.add('visible');
}

function cerrarModalDocumento() {
    const modal = document.getElementById('modalVerDocumento');
    modal.classList.remove('visible');
    setTimeout(() => {
        document.getElementById('modalDocBody').innerHTML = '';
    }, 300);
}

document.getElementById('modalVerDocumento').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModalDocumento();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModalDocumento();
    }
});
</script>

<?php rrhh_footer(); ?>