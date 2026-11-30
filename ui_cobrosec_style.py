import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Actualizar el AJAX para que use las clases de COBROSEC
api_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);

foreach ($campanas as $c) {
    $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
    $bar_color = 'bg-warning'; // Naranja/Amarillo para en proceso
    
    $badge_class = 'badge-primary'; // Azul
    $status_txt = 'EN PROCESO';
    
    if ($c['estado'] === 'pausada') { 
        $badge_class = 'badge-warning'; 
        $status_txt = 'PAUSADA'; 
        $bar_color = 'bg-warning';
    } elseif ($c['estado'] === 'finalizada') { 
        $badge_class = 'badge-success'; 
        $status_txt = 'COMPLETADA'; 
        $bar_color = 'bg-success';
    } elseif ($c['estado'] === 'ejecutando' && $c['pendientes'] == 0 && $c['total'] > 0) {
        $badge_class = 'badge-info'; 
        $status_txt = 'MARCANDO...'; 
        $bar_color = 'bg-success';
    }
    
    ?>
    <tr>
        <td>
            <div class="td-bold"><?= htmlspecialchars($c['nombre']) ?></div>
            <div class="td-sub"><i class="fas fa-file-audio"></i> <?= htmlspecialchars($c['plantilla_nombre']) ?></div>
        </td>
        <td>
            <span class="badge <?= $badge_class ?>"><?= $status_txt ?></span>
        </td>
        <td style="width: 25%;">
            <div class="progress-info">
                <span><?= $porcentaje ?>%</span>
                <span class="text-muted"><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill <?= $bar_color ?>" style="width: <?= $porcentaje ?>%;"></div>
            </div>
            <div class="progress-details">
                <span class="text-success">ok <?= $c['ok'] ?></span> - 
                <span class="text-danger">err <?= $c['err'] ?></span> - 
                <span class="text-warning">pend <?= $c['pendientes'] ?></span>
            </div>
        </td>
        <td>
            <div class="td-sub"><?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?></div>
            <div class="td-bold" style="font-size: 11px;"><?= date('H:i', strtotime($c['hora_inicio'])) ?></div>
        </td>
        <td>
            <div class="action-btns">
                <?php if ($c['estado'] === 'ejecutando' && $c['pendientes'] > 0): ?>
                    <button class="btn-icon btn-pausar" data-id="<?= $c['id'] ?>" title="Pausar"><i class="fas fa-pause"></i></button>
                <?php elseif ($c['estado'] === 'pausada'): ?>
                    <button class="btn-icon btn-reanudar" data-id="<?= $c['id'] ?>" title="Reanudar"><i class="fas fa-play"></i></button>
                <?php endif; ?>
                <button class="btn-icon btn-del btn-eliminar" data-id="<?= $c['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
            </div>
        </td>
    </tr>
    <?php
}
?>"""
with open(os.path.join(BASE_DIR, "ajax_tabla_campanas.php"), "w") as f:
    f.write(api_code)

# 2. Actualizar Frontend (Estilos COBROSEC)
frontend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();
$rutas_menu = [__DIR__ . '/../../menu.php', __DIR__ . '/../../sistema-sms/menu.php'];
$menu_path = '';
foreach ($rutas_menu as $ruta) { if (file_exists($ruta)) { $menu_path = $ruta; break; } }
$plantillas = $pdo->query("SELECT id, nombre FROM ivr_plantillas WHERE estado = 'activo'")->fetchAll(PDO::FETCH_ASSOC);

$ejecutivos = [];
try {
    $stmt_ejec = $pdo->query("SELECT nombre FROM nomina_trabajadores WHERE activo = 1 ORDER BY nombre ASC");
    $ejecutivos = $stmt_ejec->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { }
?>
<?php if ($menu_path) include $menu_path; ?>

<style>
    /* ESTILOS COBROSEC */
    body { background-color: #f4f6f9; font-family: "Segoe UI", Arial, sans-serif; color: #4a5768; }
    .cobrosec-container { max-width: 1200px; margin: 0 auto; padding: 25px 20px; }
    
    /* Header */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .page-title h1 { font-size: 20px; font-weight: 700; color: #294c72; margin: 0 0 4px 0; }
    .page-title p { font-size: 12px; color: #94a0af; margin: 0; }
    .btn-primary { background-color: #294c72; color: white; border: none; padding: 9px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: 0.2s;}
    .btn-primary:hover { background-color: #1e3a5a; }

    /* Card y Tabla */
    .card { background: white; border-radius: 8px; border: 1px solid #e8edf2; box-shadow: 0 1px 3px rgba(0,0,0,0.02); overflow: hidden; }
    .card-header { padding: 15px 20px; border-bottom: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; }
    .card-title { font-size: 14px; font-weight: 700; color: #294c72; margin: 0; display: flex; align-items: center; gap: 8px;}
    .card-subtitle { font-size: 11px; color: #94a0af; }
    
    .table-responsive { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; text-align: left; }
    .table th { background: #f8fafc; color: #94a0af; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 12px 20px; border-bottom: 1px solid #e8edf2; letter-spacing: 0.5px;}
    .table td { padding: 12px 20px; border-bottom: 1px solid #e8edf2; vertical-align: middle; }
    .table tr:last-child td { border-bottom: none; }
    .table tr:hover { background-color: #f8fafc; }
    
    .td-bold { font-weight: 700; font-size: 13px; color: #294c72; }
    .td-sub { font-size: 11px; color: #64748b; margin-top: 2px; }

    /* Badges */
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px;}
    .badge-primary { background: #eaf1f8; color: #294c72; }
    .badge-success { background: #e6f4ec; color: #50715e; }
    .badge-warning { background: #fdf3e3; color: #c58b1a; }
    .badge-info { background: #e0f2fe; color: #0284c7; }
    
    /* Progreso */
    .progress-info { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #294c72; margin-bottom: 4px; }
    .text-muted { color: #94a0af; font-weight: 400; }
    .progress-bg { background: #e8edf2; height: 6px; border-radius: 4px; overflow: hidden; margin-bottom: 4px;}
    .progress-fill { height: 100%; border-radius: 4px; transition: width 0.3s; }
    .bg-warning { background: #f39c12; }
    .bg-success { background: #50715e; }
    
    .progress-details { font-size: 10px; }
    .text-success { color: #50715e; font-weight: 600; }
    .text-danger { color: #a64d55; font-weight: 600; }
    .text-warning { color: #c58b1a; font-weight: 600; }

    /* Botones de Acción */
    .action-btns { display: flex; gap: 6px; }
    .btn-icon { background: #f8fafc; border: 1px solid #e8edf2; color: #64748b; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; font-size: 12px;}
    .btn-icon:hover { background: #eaf1f8; color: #294c72; border-color: #cbd5e1; }
    .btn-icon.btn-del:hover { background: #fcf3f4; color: #a64d55; border-color: #f3d3d6; }

    /* Modal Estilo Cobrosec */
    .modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,0.4); z-index: 1000; }
    .modal-content { background: white; margin: 5% auto; width: 90%; max-width: 600px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .modal-header { padding: 15px 20px; border-bottom: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; }
    .modal-title { font-size: 15px; font-weight: 700; color: #294c72; margin: 0; }
    .modal-close { background: none; border: none; font-size: 20px; color: #94a0af; cursor: pointer; }
    .modal-body { padding: 20px; }
    .modal-footer { padding: 15px 20px; border-top: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border-radius: 0 0 8px 8px;}
    
    .form-group { margin-bottom: 12px; display: flex; flex-direction: column; }
    .form-row { display: flex; gap: 12px; margin-bottom: 12px; }
    .form-row .form-group { flex: 1; margin-bottom: 0; }
    .form-label { font-size: 11px; font-weight: 700; color: #4a5768; margin-bottom: 6px; text-transform: uppercase; }
    .form-control { width: 100%; padding: 8px 12px; border: 1px solid #e8edf2; border-radius: 6px; font-size: 13px; color: #4a5768; box-sizing: border-box; height: 36px; }
    .form-control:focus { outline: none; border-color: #294c72; }
    .codigo-box { background: #eaf1f8; color: #294c72; font-weight: 700; text-align: center; border: 1px dashed #cbd5e1; font-size: 14px; }
    
    .chk-label { font-size: 12px; font-weight: 600; color: #4a5768; display: flex; align-items: center; gap: 6px; cursor: pointer;}
</style>

<div class="cobrosec-container">
    
    <div class="page-header">
        <div class="page-title">
            <h1>Campañas IVR</h1>
            <p>Gestión y monitoreo de llamadas automáticas</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('modal-crear').style.display='block'">
            <i class="fas fa-plus"></i> Nueva Campaña
        </button>
    </div>

    <!-- Modal -->
    <div id="modal-crear" class="modal-bg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Crear Campaña</h2>
                <button class="modal-close" onclick="document.getElementById('modal-crear').style.display='none'">&times;</button>
            </div>
            <form id="formCampana" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Código Autogenerado</label>
                        <input type="text" name="nombre_campana" id="nombre_campana" class="form-control codigo-box" readonly placeholder="Auto">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Cedente</label>
                            <select name="cedente" id="cedente" class="form-control" required onchange="generarCodigo()">
                                <option value="">Seleccione...</option><option value="MXE">MXE</option><option value="SLE">SLE</option><option value="SLC">SLC</option><option value="DNE">DNE</option><option value="DIN">DIN</option><option value="ETC">ETC</option><option value="ETA">ETA</option><option value="RMC">RMC</option><option value="RM">RM</option><option value="MXC">MXC</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tipo</label>
                            <input type="text" name="tipo" id="tipo" class="form-control" required placeholder="TI" oninput="generarCodigo()">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ejecutivo</label>
                        <?php if (count($ejecutivos) > 0): ?>
                            <select name="ejecutivo" id="ejecutivo" class="form-control" required onchange="generarCodigo()">
                                <option value="">Seleccione...</option>
                                <?php foreach ($ejecutivos as $ej): 
                                    $nombre_completo = trim($ej['nombre']);
                                    $iniciales = ''; foreach (preg_split('/\s+/', $nombre_completo) as $p) { if (trim($p) !== '') { $iniciales .= substr(trim($p), 0, 1); } }
                                    $codigo_ejecutivo = strtoupper(substr($iniciales, 0, 4));
                                ?>
                                    <option value="<?= $codigo_ejecutivo ?>">[<?= $codigo_ejecutivo ?>] <?= htmlspecialchars($nombre_completo) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="ejecutivo" id="ejecutivo" class="form-control" required placeholder="JCPG" oninput="generarCodigo()">
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Plantilla de Audio</label>
                        <select name="plantilla_id" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">H. Inicio</label>
                            <input type="datetime-local" name="inicio" id="inicio" class="form-control" required onchange="generarCodigo()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">H. Fin</label>
                            <input type="datetime-local" name="fin" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Prioridad</label>
                            <select name="prioridad" class="form-control" required>
                                <option value="1">1 - Alta</option><option value="2" selected>2 - Media</option><option value="3">3 - Baja</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Archivo CSV</label>
                            <input type="file" name="csv" class="form-control" accept=".csv" required style="padding: 6px 12px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <label class="chk-label">
                        <input type="checkbox" name="activar_ahora" value="1" checked style="width: 14px; height: 14px;"> Iniciar inmediatamente
                    </label>
                    <button type="submit" class="btn-primary" id="btnCrear">Guardar Campaña</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-list"></i> Lista de Campañas</h2>
            <span class="card-subtitle" id="total-registros">Cargando...</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>NOMBRE / PLANTILLA</th>
                        <th>ESTADO</th>
                        <th>PROGRESO</th>
                        <th>FECHA INICIO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tabla-campanas-body">
                    <tr><td colspan="5" style="text-align: center; padding: 20px; color: #94a0af;">Cargando datos...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function generarCodigo() {
    let fecha = document.getElementById('inicio').value;
    let cedente = document.getElementById('cedente').value;
    let tipo = document.getElementById('tipo').value.toUpperCase();
    let ejecutivoElement = document.getElementById('ejecutivo');
    let ejecutivo = (ejecutivoElement.tagName === 'SELECT') ? ejecutivoElement.value : ejecutivoElement.value.toUpperCase();
    let inputCodigo = document.getElementById('nombre_campana');

    if (fecha && cedente && tipo && ejecutivo) {
        let d = new Date(fecha);
        let dia = String(d.getDate()).padStart(2, '0');
        let mes = String(d.getMonth() + 1).padStart(2, '0');
        let anio = d.getFullYear();
        inputCodigo.value = dia + mes + anio + ' ' + cedente + ' ' + tipo + ' ' + ejecutivo;
    } else {
        inputCodigo.value = '';
    }
}

document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); 
    const btn = document.getElementById('btnCrear'); 
    btn.disabled = true; 
    btn.innerHTML = 'Guardando...';
    
    const formData = new FormData(ev.target); 
    const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); 
    
    if (data.ok) { location.reload(); } 
    else { alert(data.error); btn.disabled = false; btn.innerHTML = 'Guardar Campaña'; }
};

document.getElementById('tabla-campanas-body').addEventListener('click', async (e) => {
    let target = e.target.closest('.btn-pausar, .btn-reanudar, .btn-eliminar');
    if (!target) return;
    let id = target.dataset.id;
    let accion = target.classList.contains('btn-pausar') ? 'pausar' : (target.classList.contains('btn-reanudar') ? 'reanudar' : 'eliminar');
    if (accion === 'eliminar' && !confirm('¿Eliminar esta campaña?')) return;
    
    target.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    await fetch('api_campana_accion.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, accion: accion}) });
    actualizarTabla(); 
});

function actualizarTabla() {
    fetch('ajax_tabla_campanas.php')
        .then(response => response.text())
        .then(html => {
            document.getElementById('tabla-campanas-body').innerHTML = html;
            // Contar filas para el contador
            let filas = document.getElementById('tabla-campanas-body').getElementsByTagName('tr').length;
            document.getElementById('total-registros').innerText = filas + ' registros';
        });
}

document.addEventListener('DOMContentLoaded', () => {
    actualizarTabla();
    setInterval(actualizarTabla, 3000);
});
</script>"""

with open(os.path.join(BASE_DIR, "marcacion_automatica.php"), "w") as f:
    f.write(frontend_code)
print("✅ ¡Estilo COBROSEC aplicado con éxito!")
