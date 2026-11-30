import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Crear el endpoint para actualizar la tabla en tiempo real
api_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);

foreach ($campanas as $c) {
    $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
    $is_completada = ($porcentaje == 100 || $c['estado'] === 'finalizada');
    $bar_color = $is_completada ? 'bg-green' : 'bg-orange';
    
    $status_class = 'st-ejecutando'; $status_txt = 'En Proceso';
    if ($c['estado'] === 'pausada') { $status_class = 'st-pausada'; $status_txt = 'Pausada'; }
    elseif ($is_completada) { $status_class = 'st-finalizada'; $status_txt = 'Completada'; }
    ?>
    <tr>
        <td>
            <div style="font-weight: 700; color: #1e293b; font-size: 13px;"><?= htmlspecialchars($c['nombre']) ?></div>
            <div style="font-size: 11px; color: #64748b;"><i class="fas fa-file-audio"></i> <?= htmlspecialchars($c['plantilla_nombre']) ?></div>
        </td>
        <td><span class="badge-status <?= $status_class ?>"><?= $status_txt ?></span></td>
        <td>
            <div class="prog-top">
                <span><?= $porcentaje ?>%</span>
                <span><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
            </div>
            <div class="prog-bar-bg"><div class="prog-bar-fill <?= $bar_color ?>" style="width: <?= $porcentaje ?>%;"></div></div>
            <div class="prog-details">
                <span class="text-ok">ok <?= $c['ok'] ?></span> - <span class="text-err">err <?= $c['err'] ?></span> - <span class="text-pend">pend <?= $c['pendientes'] ?></span>
            </div>
        </td>
        <td style="font-size: 12px; color: #64748b;"><?= date('d/m/Y H:i', strtotime($c['fecha_inicio'].' '.$c['hora_inicio'])) ?></td>
        <td>
            <div class="action-buttons">
                <?php if ($c['estado'] === 'ejecutando'): ?>
                    <button class="btn-sm btn-pausar" data-id="<?= $c['id'] ?>" title="Pausar"><i class="fas fa-pause"></i> Pausar</button>
                <?php elseif ($c['estado'] === 'pausada'): ?>
                    <button class="btn-sm btn-reanudar" data-id="<?= $c['id'] ?>" title="Reanudar"><i class="fas fa-play"></i> Reanudar</button>
                <?php endif; ?>
                <button class="btn-sm btn-stop btn-eliminar" data-id="<?= $c['id'] ?>" title="Eliminar"><i class="fas fa-trash"></i></button>
            </div>
        </td>
    </tr>
    <?php
}
?>"""
with open(os.path.join(BASE_DIR, "ajax_tabla_campanas.php"), "w") as f:
    f.write(api_code)

# 2. Crear el Frontend Principal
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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { background-color: #f3f6f9; font-family: 'Inter', "Segoe UI", sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
    
    /* Header */
    .dash-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; }
    .dash-title h1 { font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0; letter-spacing: -0.5px;}
    .dash-title p { font-size: 14px; color: #64748b; margin: 0; }
    .btn-crear { background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(37,99,235,0.2);}
    .btn-crear:hover { background-color: #1d4ed8; transform: translateY(-1px);}

    /* Formulario Modal (Espacioso) */
    .modal-bg { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15,23,42,0.6); z-index: 1000; backdrop-filter: blur(2px); }
    .modal-content { background: white; margin: 3% auto; padding: 30px 40px; width: 90%; max-width: 850px; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); position: relative;}
    .modal-close { position: absolute; top: 20px; right: 25px; font-size: 24px; color: #94a3b8; cursor: pointer; border: none; background: none; transition: color 0.2s;}
    .modal-close:hover { color: #ef4444; }
    .modal-title { font-size: 20px; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 25px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; }
    
    .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { display: flex; flex-direction: column; }
    .form-label { font-weight: 600; font-size: 12px; color: #475569; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;}
    .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #1e293b; height: 42px; background: #f8fafc; transition: all 0.2s;}
    .form-control:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 3px rgba(37,99,235,0.1);}
    .codigo-box { background-color: #eff6ff; font-weight: 700; text-align: center; border: 1px dashed #bfdbfe; color: #1d4ed8; letter-spacing: 1px;}
    .form-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 20px; }

    /* Panel de Control */
    .control-panel { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 20px; border-radius: 12px 12px 0 0; border: 1px solid #e2e8f0; border-bottom: none;}
    .tabs { display: flex; gap: 15px; }
    .tab { font-size: 14px; font-weight: 600; color: #64748b; padding-bottom: 15px; margin-bottom: -16px; border-bottom: 2px solid transparent; cursor: pointer;}
    .tab.active { color: #2563eb; border-bottom-color: #2563eb;}
    .live-indicator { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: #059669; background: #ecfdf5; padding: 6px 12px; border-radius: 20px; border: 1px solid #a7f3d0;}
    .dot { width: 8px; height: 8px; background-color: #059669; border-radius: 50%; animation: pulse 1.5s infinite; }
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(5,150,105,0.4); } 70% { box-shadow: 0 0 0 6px rgba(5,150,105,0); } 100% { box-shadow: 0 0 0 0 rgba(5,150,105,0); } }

    /* Tabla */
    .table-container { background: white; border: 1px solid #e2e8f0; border-radius: 0 0 12px 12px; overflow-x: auto; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);}
    .dash-table { width: 100%; border-collapse: collapse; text-align: left; }
    .dash-table th { background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; letter-spacing: 0.5px;}
    .dash-table td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 13px; vertical-align: middle; }
    
    /* Componentes de la Tabla */
    .badge-status { font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 20px; display: inline-block;}
    .st-ejecutando { background: #eff6ff; color: #2563eb; }
    .st-pausada { background: #fffbeb; color: #d97706; }
    .st-finalizada { background: #ecfdf5; color: #059669; }
    
    .prog-top { display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
    .prog-bar-bg { background-color: #f1f5f9; border-radius: 10px; height: 6px; width: 100%; overflow: hidden; margin-bottom: 6px;}
    .prog-bar-fill { height: 100%; border-radius: 10px; transition: width 0.5s ease-out; }
    .bg-orange { background-color: #f59e0b; }
    .bg-green { background-color: #10b981; }
    .prog-details { font-size: 11px; color: #64748b; font-weight: 500;}
    .text-ok { color: #059669; } .text-err { color: #dc2626; } .text-pend { color: #d97706; }

    .action-buttons { display: flex; gap: 8px; }
    .btn-sm { background: white; border: 1px solid #e2e8f0; color: #475569; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px;}
    .btn-sm:hover { background: #f8fafc; border-color: #cbd5e1; color: #1e293b; }
    .btn-stop { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
    .btn-stop:hover { background: #fee2e2; color: #b91c1c; border-color: #fca5a5;}
</style>

<div class="dashboard-container">
    
    <div class="dash-header">
        <div class="dash-title">
            <h1>Campañas IVR Masivas</h1>
            <p>Monitoreo en tiempo real y control de llamadas.</p>
        </div>
        <button class="btn-crear" onclick="document.getElementById('modal-crear').style.display='block'">
            <i class="fas fa-plus"></i> Nueva Campaña
        </button>
    </div>

    <!-- Modal -->
    <div id="modal-crear" class="modal-bg">
        <div class="modal-content">
            <button class="modal-close" onclick="document.getElementById('modal-crear').style.display='none'">&times;</button>
            <h2 class="modal-title">Crear Nueva Campaña</h2>
            
            <form id="formCampana" enctype="multipart/form-data">
                <!-- Fila 1 -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Cedente</label>
                        <select name="cedente" id="cedente" class="form-control" required onchange="generarCodigo()">
                            <option value="">...</option><option value="MXE">MXE</option><option value="SLE">SLE</option><option value="SLC">SLC</option><option value="DNE">DNE</option><option value="DIN">DIN</option><option value="ETC">ETC</option><option value="ETA">ETA</option><option value="RMC">RMC</option><option value="RM">RM</option><option value="MXC">MXC</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tipo</label>
                        <input type="text" name="tipo" id="tipo" class="form-control" required placeholder="TI" oninput="generarCodigo()">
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
                </div>

                <!-- Fila 2 -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Inicio</label>
                        <input type="datetime-local" name="inicio" id="inicio" class="form-control" required onchange="generarCodigo()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fin</label>
                        <input type="datetime-local" name="fin" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Plantilla de Audio</label>
                        <select name="plantilla_id" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Fila 3 -->
                <div class="form-row">
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label">Prioridad</label>
                        <select name="prioridad" class="form-control" required>
                            <option value="1">1 - Alta</option><option value="2" selected>2 - Media</option><option value="3">3 - Baja</option>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label">Archivo CSV</label>
                        <input type="file" name="csv" class="form-control" accept=".csv" required style="padding: 9px 12px;">
                    </div>
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label">Código Autogenerado</label>
                        <input type="text" name="nombre_campana" id="nombre_campana" class="form-control codigo-box" readonly placeholder="Auto">
                    </div>
                </div>

                <div class="form-footer">
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155;">
                        <input type="checkbox" name="activar_ahora" id="activar_ahora" value="1" checked style="width: 16px; height: 16px; accent-color: #2563eb;">
                        <label for="activar_ahora" style="cursor: pointer; margin: 0;">Iniciar campaña inmediatamente</label>
                    </div>
                    <button type="submit" class="btn-crear" id="btnCrear" style="padding: 10px 30px;">Guardar Campaña</button>
                </div>
                <div id="msg" style="margin-top: 15px; text-align: center; font-size: 13px; font-weight: 600;"></div>
            </form>
        </div>
    </div>

    <!-- Panel de Control -->
    <div class="control-panel">
        <div class="tabs">
            <div class="tab active">Campañas en Sistema</div>
        </div>
        <div class="live-indicator">
            <div class="dot"></div> Actualizando en Tiempo Real
        </div>
    </div>

    <!-- Tabla -->
    <div class="table-container">
        <table class="dash-table">
            <thead>
                <tr>
                    <th style="width: 30%;">NOMBRE / PLANTILLA</th>
                    <th style="width: 15%;">ESTADO</th>
                    <th style="width: 30%;">PROGRESO</th>
                    <th style="width: 15%;">INICIO</th>
                    <th style="width: 10%;">ACCIONES</th>
                </tr>
            </thead>
            <tbody id="tabla-campanas-body">
                <!-- Aquí se inyectará el AJAX -->
                <tr><td colspan="5" style="text-align: center; padding: 30px; color: #64748b;"><i class="fas fa-spinner fa-spin"></i> Cargando campañas...</td></tr>
            </tbody>
        </table>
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

// Envío del formulario
document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); 
    const btn = document.getElementById('btnCrear'); 
    btn.disabled = true; 
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
    
    const formData = new FormData(ev.target); 
    const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); 
    
    if (data.ok) { 
        location.reload(); 
    } else { 
        document.getElementById('msg').innerHTML = '<span style="color:#dc2626;">'+data.error+'</span>'; 
        btn.disabled = false; 
        btn.textContent = 'Guardar Campaña'; 
    }
};

// ACCIONES DINÁMICAS (Delegación de eventos para que funcione con el AJAX)
document.getElementById('tabla-campanas-body').addEventListener('click', async (e) => {
    let target = e.target.closest('.btn-pausar, .btn-reanudar, .btn-eliminar');
    if (!target) return;
    
    let id = target.dataset.id;
    let accion = target.classList.contains('btn-pausar') ? 'pausar' : (target.classList.contains('btn-reanudar') ? 'reanudar' : 'eliminar');
    
    if (accion === 'eliminar' && !confirm('¿Estás seguro de detener y borrar esta campaña?')) return;
    
    // Cambiar UI temporalmente para mostrar que está cargando
    target.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    await fetch('api_campana_accion.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, accion: accion}) });
    actualizarTabla(); // Recargar inmediatamente tras la acción
});

// FUNCIÓN TIEMPO REAL (AJAX Polling)
function actualizarTabla() {
    fetch('ajax_tabla_campanas.php')
        .then(response => response.text())
        .then(html => {
            document.getElementById('tabla-campanas-body').innerHTML = html;
        })
        .catch(err => console.error("Error al actualizar la tabla", err));
}

// Ejecutar al cargar y luego cada 3 segundos
document.addEventListener('DOMContentLoaded', () => {
    actualizarTabla();
    setInterval(actualizarTabla, 3000); // 3000 ms = 3 segundos
});
</script>"""

with open(os.path.join(BASE_DIR, "marcacion_automatica.php"), "w") as f:
    f.write(frontend_code)
print("✅ ¡Interfaz en Tiempo Real aplicada con éxito!")
