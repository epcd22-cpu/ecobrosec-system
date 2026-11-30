import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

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

$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if ($menu_path) include $menu_path; ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    /* DISEÑO PREMIUM CON TARJETAS */
    body { background-color: #f3f6f9; font-family: 'Inter', "Segoe UI", sans-serif; }
    .dashboard-container { max-width: 1250px; margin: 0 auto; padding: 30px 20px; }
    
    /* Header */
    .dash-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    .dash-title h1 { font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0; letter-spacing: -0.5px;}
    .dash-title p { font-size: 14px; color: #64748b; margin: 0; }
    .btn-crear { background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(37,99,235,0.2); display: flex; align-items: center; gap: 8px;}
    .btn-crear:hover { background-color: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 8px -1px rgba(37,99,235,0.3); }

    /* Formulario Modal (Oculto por defecto) */
    .modal-bg { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15,23,42,0.5); z-index: 1000; backdrop-filter: blur(2px); }
    .modal-content { background: white; margin: 5% auto; padding: 30px; width: 90%; max-width: 900px; border-radius: 12px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); position: relative;}
    .modal-close { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #94a3b8; cursor: pointer; border: none; background: none; }
    .modal-close:hover { color: #ef4444; }
    
    .form-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 15px; margin-bottom: 15px; }
    .form-group { display: flex; flex-direction: column; }
    .form-label { font-weight: 600; font-size: 12px; color: #475569; margin-bottom: 6px; }
    .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #1e293b; height: 40px; background: #f8fafc; transition: border 0.2s;}
    .form-control:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 3px rgba(37,99,235,0.1);}
    .codigo-box { background-color: #eff6ff; font-weight: 700; text-align: center; border: 1px solid #bfdbfe; color: #1d4ed8; letter-spacing: 1px;}

    /* Grid de Tarjetas */
    .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 20px; }
    
    /* Tarjeta Individual */
    .campaign-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column;}
    .campaign-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
    
    /* Header de la Tarjeta */
    .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
    .card-title { font-weight: 700; font-size: 14px; color: #1e293b; margin: 0; line-height: 1.4; }
    .badge-p { font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 6px; }
    .p1 { background: #fee2e2; color: #b91c1c; } .p2 { background: #fef3c7; color: #92400e; } .p3 { background: #f1f5f9; color: #475569; }
    
    /* Progreso */
    .prog-top { display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
    .prog-bar-bg { background-color: #f1f5f9; border-radius: 10px; height: 8px; width: 100%; overflow: hidden; margin-bottom: 10px; }
    .prog-bar-fill { height: 100%; border-radius: 10px; transition: width 0.5s ease-out; }
    .bg-orange { background-color: #f59e0b; }
    .bg-green { background-color: #10b981; }
    
    /* Estadísticas */
    .stats-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 20px; }
    .stat-box { background: #f8fafc; border-radius: 6px; padding: 8px; text-align: center; border: 1px solid #f1f5f9;}
    .stat-label { font-size: 10px; color: #64748b; font-weight: 600; text-transform: uppercase;}
    .stat-value { font-size: 14px; font-weight: 700; color: #1e293b; }
    .text-ok { color: #059669; } .text-err { color: #dc2626; } .text-pend { color: #d97706; }

    /* Footer de la Tarjeta (Acciones) */
    .card-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; }
    .badge-status { font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 20px; }
    .st-ejecutando { background: #eff6ff; color: #2563eb; }
    .st-pausada { background: #fffbeb; color: #d97706; }
    .st-finalizada { background: #ecfdf5; color: #059669; }
    
    /* Botones */
    .btn-group { display: flex; gap: 6px; }
    .btn-sm { background: white; border: 1px solid #e2e8f0; color: #475569; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center;}
    .btn-sm:hover { background: #f8fafc; border-color: #cbd5e1; color: #1e293b; }
    .btn-icon { padding: 6px; width: 30px; height: 30px; }
    .btn-stop { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
    .btn-stop:hover { background: #fee2e2; color: #b91c1c; border-color: #fca5a5;}
    
    .empty-state { text-align: center; padding: 50px; background: white; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b; grid-column: 1 / -1;}
</style>

<div class="dashboard-container">
    
    <!-- Header -->
    <div class="dash-header">
        <div class="dash-title">
            <h1>Campañas IVR</h1>
            <p>Monitoreo en tiempo real de sus llamadas automatizadas.</p>
        </div>
        <button class="btn-crear" onclick="document.getElementById('modal-crear').style.display='block'">
            <i class="fas fa-plus"></i> Nueva Campaña
        </button>
    </div>

    <!-- Modal de Creación -->
    <div id="modal-crear" class="modal-bg">
        <div class="modal-content">
            <button class="modal-close" onclick="document.getElementById('modal-crear').style.display='none'">&times;</button>
            <h2 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-top: 0; margin-bottom: 25px;">Crear Nueva Campaña</h2>
            
            <form id="formCampana" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Cedente</label>
                        <select name="cedente" id="cedente" class="form-control" required onchange="generarCodigo()">
                            <option value="">...</option><option value="MXE">MXE</option><option value="SLE">SLE</option><option value="SLC">SLC</option><option value="DNE">DNE</option><option value="DIN">DIN</option><option value="ETC">ETC</option><option value="ETA">ETA</option><option value="RMC">RMC</option><option value="RM">RM</option><option value="MXC">MXC</option>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Tipo</label>
                        <input type="text" name="tipo" id="tipo" class="form-control" required placeholder="TI" oninput="generarCodigo()">
                    </div>
                    <div class="form-group" style="grid-column: span 4;">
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
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Inicio</label>
                        <input type="datetime-local" name="inicio" id="inicio" class="form-control" required onchange="generarCodigo()">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Fin</label>
                        <input type="datetime-local" name="fin" class="form-control" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 4;">
                        <label class="form-label">Código Autogenerado</label>
                        <input type="text" name="nombre_campana" id="nombre_campana" class="form-control codigo-box" readonly placeholder="Auto">
                    </div>
                    <div class="form-group" style="grid-column: span 4;">
                        <label class="form-label">Plantilla de Audio</label>
                        <select name="plantilla_id" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Prioridad</label>
                        <select name="prioridad" class="form-control" required>
                            <option value="1">1 - Alta</option><option value="2" selected>2 - Media</option><option value="3">3 - Baja</option>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">CSV</label>
                        <input type="file" name="csv" class="form-control" accept=".csv" required style="padding: 8px 12px;">
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155;">
                        <input type="checkbox" name="activar_ahora" id="activar_ahora" value="1" checked style="width: 16px; height: 16px; accent-color: #2563eb;">
                        <label for="activar_ahora" style="cursor: pointer; margin: 0;">Iniciar inmediatamente</label>
                    </div>
                    <button type="submit" class="btn-crear" id="btnCrear" style="padding: 10px 30px;">Guardar Campaña</button>
                </div>
                <div id="msg" style="margin-top: 15px; text-align: center; font-size: 13px; font-weight: 600;"></div>
            </form>
        </div>
    </div>

    <!-- Lista de Tarjetas -->
    <div class="cards-grid">
        <?php foreach ($campanas as $c): 
            $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
            $is_completada = ($porcentaje == 100 || $c['estado'] === 'finalizada');
            $bar_color = $is_completada ? 'bg-green' : 'bg-orange';
            
            $status_class = 'st-ejecutando'; $status_txt = 'En Proceso';
            if ($c['estado'] === 'pausada') { $status_class = 'st-pausada'; $status_txt = 'Pausada'; }
            elseif ($is_completada) { $status_class = 'st-finalizada'; $status_txt = 'Completada'; }
        ?>
        <div class="campaign-card">
            <div class="card-header">
                <h3 class="card-title"><?= htmlspecialchars($c['nombre']) ?></h3>
                <span class="badge-p p<?= $c['prioridad'] ?>">P<?= $c['prioridad'] ?></span>
            </div>
            
            <div class="prog-top">
                <span>Progreso</span>
                <span><?= $porcentaje ?>% (<?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?>)</span>
            </div>
            <div class="prog-bar-bg"><div class="prog-bar-fill <?= $bar_color ?>" style="width: <?= $porcentaje ?>%;"></div></div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">OK</div>
                    <div class="stat-value text-ok"><?= $c['ok'] ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">ERR</div>
                    <div class="stat-value text-err"><?= $c['err'] ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">PEND</div>
                    <div class="stat-value text-pend"><?= $c['pendientes'] ?></div>
                </div>
            </div>

            <div class="card-footer">
                <span class="badge-status <?= $status_class ?>"><?= $status_txt ?></span>
                
                <div class="btn-group">
                    <?php if ($c['estado'] === 'ejecutando'): ?>
                        <button class="btn-sm btn-icon btn-pausar" data-id="<?= $c['id'] ?>" title="Pausar"><i class="fas fa-pause"></i></button>
                    <?php elseif ($c['estado'] === 'pausada'): ?>
                        <button class="btn-sm btn-icon btn-reanudar" data-id="<?= $c['id'] ?>" title="Reanudar"><i class="fas fa-play"></i></button>
                    <?php endif; ?>
                    
                    <button class="btn-sm btn-icon btn-eliminar btn-stop" data-id="<?= $c['id'] ?>" title="Detener y Eliminar"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($campanas) == 0): ?>
            <div class="empty-state">
                <i class="fas fa-inbox" style="font-size: 40px; color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
                <h3>No hay campañas registradas</h3>
                <p style="font-size: 13px;">Haz clic en "Nueva Campaña" para comenzar.</p>
            </div>
        <?php endif; ?>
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
    ev.preventDefault(); const btn = document.getElementById('btnCrear'); btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
    const formData = new FormData(ev.target); const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); if (data.ok) { location.reload(); } else { document.getElementById('msg').innerHTML = '<span style="color:#dc2626;">'+data.error+'</span>'; btn.disabled = false; btn.textContent = 'Guardar Campaña'; }
};
async function cambiarEstado(id, accion) {
    if (accion === 'eliminar' && !confirm('¿Estás seguro de detener y borrar esta campaña?')) return;
    await fetch('api_campana_accion.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, accion: accion}) }); location.reload();
}
document.querySelectorAll('.btn-pausar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'pausar'));
document.querySelectorAll('.btn-reanudar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'reanudar'));
document.querySelectorAll('.btn-eliminar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'eliminar'));
</script>"""

with open(os.path.join(BASE_DIR, "marcacion_automatica.php"), "w") as f:
    f.write(frontend_code)
print("✅ ¡Diseño Premium de Tarjetas aplicado con éxito!")
