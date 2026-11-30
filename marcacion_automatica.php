<?php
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
    /* ESTILOS COBROSEC (Idénticos a la Lista de Usuarios) */
    body { background-color: #f4f6f9; font-family: "Segoe UI", Arial, sans-serif; color: #4a5768; }
    .cobrosec-container { max-width: 1200px; margin: 0 auto; padding: 25px 20px; }
    
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .page-title h1 { font-size: 20px; font-weight: 700; color: #294c72; margin: 0 0 4px 0; }
    .page-title p { font-size: 12px; color: #94a0af; margin: 0; }
    .btn-primary { background-color: #294c72; color: white; border: none; padding: 9px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; }
    
    .card { background: white; border-radius: 8px; border: 1px solid #e8edf2; box-shadow: 0 1px 3px rgba(0,0,0,0.02); overflow: hidden; }
    .card-header { padding: 15px 20px; border-bottom: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; }
    .card-title { font-size: 14px; font-weight: 700; color: #294c72; margin: 0; display: flex; align-items: center; gap: 8px;}
    
    .table-responsive { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; text-align: left; }
    .table th { background: #f8fafc; color: #94a0af; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 12px 20px; border-bottom: 1px solid #e8edf2; letter-spacing: 0.5px;}
    .table td { padding: 12px 20px; border-bottom: 1px solid #e8edf2; vertical-align: middle; }
    .table tr:last-child td { border-bottom: none; }
    .table tr:hover { background-color: #f8fafc; }
    
    .td-bold { font-weight: 700; font-size: 13px; color: #294c72; }
    .td-sub { font-size: 11px; color: #64748b; margin-top: 2px; }

    .badge { padding: 4px 10px; border-radius: 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px;}
    .badge-primary { background: #eaf1f8; color: #294c72; }
    .badge-success { background: #e6f4ec; color: #50715e; }
    .badge-warning { background: #fdf3e3; color: #c58b1a; }
    
    .progress-info { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #294c72; margin-bottom: 4px; }
    .progress-bg { background: #e8edf2; height: 6px; border-radius: 4px; overflow: hidden; margin-bottom: 4px;}
    .progress-fill { height: 100%; border-radius: 4px; }
    .bg-warning { background: #f39c12; } .bg-success { background: #50715e; }
    .progress-details { font-size: 10px; }
    .text-success { color: #50715e; font-weight: 600; } .text-danger { color: #a64d55; font-weight: 600; } .text-warning { color: #c58b1a; font-weight: 600; }

    .action-btns { display: flex; gap: 6px; }
    .btn-icon { background: #f8fafc; border: 1px solid #e8edf2; color: #64748b; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 12px;}
    .btn-icon.btn-del:hover { background: #fcf3f4; color: #a64d55; border-color: #f3d3d6; }

    /* Modal y Editor de Variables */
    .modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,0.4); z-index: 1000; overflow-y: auto; padding: 20px 0; }
    .modal-content { background: white; margin: 0 auto; width: 90%; max-width: 850px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: relative; }
    .modal-header { padding: 15px 20px; border-bottom: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; }
    .modal-title { font-size: 15px; font-weight: 700; color: #294c72; margin: 0; }
    .modal-close { background: none; border: none; font-size: 20px; color: #94a0af; cursor: pointer; }
    .modal-body { padding: 20px; }
    .modal-footer { padding: 15px 20px; border-top: 1px solid #e8edf2; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border-radius: 0 0 8px 8px;}
    
    .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
    .form-group { flex: 1; display: flex; flex-direction: column; margin-bottom: 10px; }
    .form-label { font-size: 11px; font-weight: 700; color: #4a5768; margin-bottom: 6px; text-transform: uppercase; }
    .form-control { width: 100%; padding: 8px 12px; border: 1px solid #e8edf2; border-radius: 6px; font-size: 13px; color: #4a5768; box-sizing: border-box; height: 36px; }
    .codigo-box { background: #eaf1f8; color: #294c72; font-weight: 700; text-align: center; border: 1px dashed #cbd5e1; font-size: 14px; }
    
    .editor-box { margin-top: 15px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #f8fafc; }
    .editor-toolbar { display: flex; gap: 5px; margin-bottom: 10px; align-items: center; flex-wrap: wrap; }
    .btn-tool { background: white; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; font-weight: 700; cursor: pointer; font-size: 12px; color: #475569; }
    .variable-select { width: 200px; height: 30px; padding: 2px 8px; font-size: 12px; border-color: #cbd5e1; margin-left: 10px; }
    .editor-textarea { height: 90px; font-family: inherit; font-size: 14px; background: white; border-color: #cbd5e1; line-height: 1.5; resize: vertical; }
    .preview-box { margin-top: 10px; padding: 10px; background: white; border: 1px dashed #cbd5e1; border-radius: 6px; font-size: 13px; color: #334155; min-height: 40px; white-space: pre-wrap; }

    /* ESTILOS DASHBOARD V2 */
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(5,150,105,0.4); } 70% { box-shadow: 0 0 0 6px rgba(5,150,105,0); } 100% { box-shadow: 0 0 0 0 rgba(5,150,105,0); } }
    @keyframes progress-stripes { from { background-position: 1rem 0; } to { background-position: 0 0; } }
    @keyframes dots { 0%, 20% { color: rgba(0,0,0,0); text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0); } 40% { color: #2563eb; text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0); } 60% { text-shadow: .25em 0 0 #2563eb, .5em 0 0 rgba(0,0,0,0); } 80%, 100% { text-shadow: .25em 0 0 #2563eb, .5em 0 0 #2563eb; } }
    
    .progress-bar-animated {
        background-image: linear-gradient(45deg, rgba(255,255,255,0.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.15) 50%, rgba(255,255,255,0.15) 75%, transparent 75%, transparent);
        background-size: 1rem 1rem;
        animation: progress-stripes 1s linear infinite;
    }
    .badge-info { background: #eff6ff; color: #2563eb; }
    .spinner-dots::after { content: '...'; animation: dots 1.5s steps(5, end) infinite; }
    .progress-details i { font-size: 10px; }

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
                                <option value="">Seleccione...</option>
                                <option value="SLE">SLE - Solidario Edma</option>
                                <option value="SLC">SLC - Solidario Cobrosec</option>
                                <option value="DNE">DNE - Diners Edma</option>
                                <option value="MXE">MXE - Marcimex Edma</option>
                                <option value="MXC">MXC - Marcimex Cobrosec</option>
                                <option value="ETC">ETC - Etafashion</option>
                                <option value="RMC">RMC - RM</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tipo</label>
                            <input type="text" name="tipo" id="tipo" class="form-control" required placeholder="TI" oninput="generarCodigo()">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ejecutivo</label>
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
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Plantilla Base</label>
                            <select name="plantilla_id" id="plantilla_id" class="form-control" required onchange="cargarTextoPlantilla()">
                                <option value="">Seleccione...</option>
                                <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Archivo CSV</label>
                            <input type="file" name="csv" id="csv_input" class="form-control" accept=".csv" required>
                        </div>
                    </div>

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
                            <label class="form-label">Prioridad</label>
                            <select name="prioridad" class="form-control" required>
                                <option value="1">1 - Alta</option><option value="2" selected>2 - Media</option><option value="3">3 - Baja</option>
                            </select>
                        </div>
                    </div>

                                        <!-- NUEVOS CAMPOS: CONTROL DE TIEMPOS IVR -->
                    <div class="form-row" style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed #cbd5e1;">
                        <div class="form-group">
                            <label class="form-label">Dial (seg)</label>
                            <input type="number" name="dial_seg" class="form-control" value="5" min="0" required>
                            <small style="font-size: 10px; color: #94a3af; margin-top: 4px;">Retraso inicial antes de marcar.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Intervalo (seg)</label>
                            <input type="number" name="intervalo_seg" class="form-control" value="20" min="1" required>
                            <small style="font-size: 10px; color: #94a3af; margin-top: 4px;">Tiempo entre cada llamada.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Timeout (seg)</label>
                            <input type="number" name="timeout_timbrado" class="form-control" value="25" min="5" required>
                            <small style="font-size: 10px; color: #94a3af; margin-top: 4px;">Tiempo máximo de timbrado.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Concurrentes</label>
                            <input type="number" name="max_concurrentes" class="form-control" value="3" min="1" required>
                            <small style="font-size: 10px; color: #94a3af; margin-top: 4px;">Llamadas simultáneas (Máx. 3).</small>
                        </div>
                    </div>

                    <!-- Editor Visual de Variables -->
                    <div id="div_texto_custom" style="display: none;" class="editor-box">
                        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0 0 5px 0;">Plantillas seleccionadas - editar y agregar variables</h4>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 15px;">Edite cada plantilla y use el selector de variables para insertar datos del archivo en el texto.</p>

                        <div class="editor-toolbar">
                            <button type="button" class="btn-tool">B</button>
                            <button type="button" class="btn-tool" style="font-style: italic;">I</button>
                            <button type="button" class="btn-tool" style="text-decoration: line-through;">S</button>
                            <button type="button" class="btn-tool" style="font-family: monospace;">&lt;/&gt;</button>
                            
                            <span style="margin-left: 10px; font-size: 12px; color: #64748b; font-weight: 600;">| Insertar variable:</span>
                            <select id="variable_selector" class="form-control variable-select">
                                <option value="">-- Elegir columna --</option>
                            </select>
                        </div>

                        <textarea name="texto_custom" id="texto_custom" class="form-control editor-textarea"></textarea>

                        <div style="margin-top: 15px;">
                            <label class="form-label" style="font-size: 11px; color: #94a3b8;">Vista Previa del Mensaje</label>
                            <div id="preview_texto" class="preview-box">El mensaje aparecerá aquí...</div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <label style="font-size: 12px; font-weight: 600; color: #4a5768; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="activar_ahora" value="1" checked style="width: 14px; height: 14px;"> Iniciar inmediatamente
                    </label>
                    <button type="submit" class="btn-primary" id="btnCrear">Guardar Campaña</button>
                </div>
            </form>
        </div>
    </div>

    
<!-- Modal Editar Campaña -->

            <div class="modal-footer">
                <button type="submit" class="btn-primary" id="btnGuardarEdicion">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>


<script>
function abrirModalEditar(btn) {
    let id = btn.getAttribute('data-id');
    if(!id) {
        alert("Error: El botón no tiene el ID de la campaña.");
        return;
    }

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_fecha_fin').value = btn.getAttribute('data-fecha_fin') || '';
    document.getElementById('edit_hora_fin').value = btn.getAttribute('data-hora_fin') || '';
    document.getElementById('edit_intervalo').value = btn.getAttribute('data-intervalo') || '20';
    document.getElementById('edit_concurrentes').value = btn.getAttribute('data-concurrentes') || '3';
    document.getElementById('edit_timeout').value = btn.getAttribute('data-timeout') || '25';
    
    document.getElementById('modal-editar').style.display = 'block';
}
</script>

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
// GENERADOR DE CÓDIGO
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

// CARGAR TEXTO DE LA PLANTILLA
function cargarTextoPlantilla() {
    let id = document.getElementById('plantilla_id').value;
    let div = document.getElementById('div_texto_custom');
    let txt = document.getElementById('texto_custom');
    
    if (!id) { div.style.display = 'none'; txt.value = ''; return; }
    
    fetch('api_plantillas_ivr.php?accion=obtener&id=' + id)
        .then(res => res.json())
        .then(data => {
            if (data.ok) {
                div.style.display = 'block';
                txt.value = data.data.texto;
                actualizarPreview();
            }
        });
}

// LEER CSV Y LLENAR VARIABLES
document.getElementById('csv_input').addEventListener('change', function(e) {
    let file = e.target.files[0];
    if (!file) return;

    let reader = new FileReader();
    reader.onload = function(e) {
        let texto = e.target.result;
        let primeraLinea = texto.split('\n')[0];
        let separador = primeraLinea.includes(';') ? ';' : ',';
        let columnas = primeraLinea.split(separador);
        
        let selector = document.getElementById('variable_selector');
        selector.innerHTML = '<option value="">-- Elegir columna --</option>';
        
        columnas.forEach(col => {
            let colLimpia = col.trim().toLowerCase();
            if(colLimpia !== '') {
                let option = document.createElement('option');
                option.value = colLimpia;
                option.textContent = colLimpia.toUpperCase();
                selector.appendChild(option);
            }
        });
    };
    reader.readAsText(file);
});

// INSERTAR VARIABLE EN EL TEXTO
document.getElementById('variable_selector').addEventListener('change', function() {
    let variable = this.value;
    if (!variable) return;
    
    let txt = document.getElementById('texto_custom');
    let texto = '{' + variable + '}';
    let startPos = txt.selectionStart;
    let endPos = txt.selectionEnd;
    
    txt.value = txt.value.substring(0, startPos) + texto + txt.value.substring(endPos, txt.value.length);
    txt.focus();
    txt.selectionEnd = startPos + texto.length;
    
    this.value = '';
    actualizarPreview();
});

// ACTUALIZAR VISTA PREVIA
function actualizarPreview() {
    let txt = document.getElementById('texto_custom').value;
    let prev = document.getElementById('preview_texto');
    
    txt = txt.replace(/{nombre}/gi, 'Danilo Chiguano');
    txt = txt.replace(/{deuda}/gi, '500');
    txt = txt.replace(/{cedula}/gi, '1712345678');
    txt = txt.replace(/{[^}]+}/g, 'VALOR');
    
    prev.textContent = txt || 'El mensaje aparecerá aquí...';
}

document.getElementById('texto_custom').addEventListener('input', actualizarPreview);

// ENVÍO DEL FORMULARIO
document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); 
    const btn = document.getElementById('btnCrear'); 
    btn.disabled = true; 
    btn.innerHTML = 'Guardando...';
    
    const formData = new FormData(ev.target); 
    const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); 
    
    if (data.ok) { 
        location.reload(); 
    } else { 
        alert(data.error); 
        btn.disabled = false; 
        btn.innerHTML = 'Guardar Campaña'; 
    }
};

// TABLA EN TIEMPO REAL (AJAX)
document.getElementById('tabla-campanas-body').addEventListener('click', async (e) => {
    let target = e.target.closest('.btn-pausar, .btn-reanudar, .btn-eliminar');
    if (!target) return;
    let id = target.dataset.id;
    let accion = target.classList.contains('btn-pausar') ? 'pausar' : (target.classList.contains('btn-reanudar') ? 'reanudar' : 'eliminar');
    if (accion === 'eliminar' && !confirm('¿Estás seguro de detener y borrar esta campaña?')) return;
    target.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    await fetch('api_campana_accion.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, accion: accion}) });
    actualizarTabla();
});

function actualizarTabla() {
    fetch('ajax_tabla_campanas.php')
        .then(response => response.text())
        .then(html => {
            document.getElementById('tabla-campanas-body').innerHTML = html;
            let filas = document.getElementById('tabla-campanas-body').getElementsByTagName('tr').length;
            document.getElementById('total-registros').innerText = filas + ' registros';
        });
}

document.addEventListener('DOMContentLoaded', () => {
    actualizarTabla();
    setInterval(actualizarTabla, 3000);
});
</script>

<!-- DISEÑO TARJETAS + ANILLO (DONUT) -->
<style>
    /* --- ESTILOS DE TARJETAS --- */
    table thead { display: none !important; }
    .table-responsive { overflow-x: visible !important; border: none !important; }
    table.table { display: block !important; border: none !important; background: transparent !important; }
    
    table.table tbody { 
        display: grid !important; 
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)) !important; 
        gap: 20px !important; 
        border: none !important;
    }
    
    table.table tbody tr { 
        display: flex !important; 
        flex-direction: column !important; 
        background: #ffffff !important; 
        border-radius: 16px !important; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important; 
        padding: 20px !important; 
        border: 1px solid #e8edf2 !important;
        transition: transform 0.2s;
    }
    table.table tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important; }
    
    table.table tbody td { 
        display: block !important; 
        border: none !important; 
        padding: 4px 0 !important; 
        width: 100% !important;
    }
    
    table.table tbody td:last-child { 
        display: flex !important; 
        gap: 10px !important; 
        margin-top: 15px !important; 
    }

    /* --- Ocultar la barra de progreso tradicional --- */
    .progress { display: none !important; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function dibujarAnillos() {
        // Buscar todas las celdas (td) dentro de las filas de la tabla
        var celdas = document.querySelectorAll('table.table tbody td');
        
        celdas.forEach(function(td) {
            // Si ya procesamos esta celda, ignorar
            if (td.querySelector('.custom-donut')) return;

            var texto = td.innerText;
            
            // Si la celda contiene un '%' asumimos que es la columna de progreso
            if (texto.includes('%')) {
                var matchPct = texto.match(/(\d+)%/);
                var matchLlamadas = texto.match(/(\d+\s*\/\s*\d+)/);
                
                if (matchPct) {
                    var pct = parseInt(matchPct[1]);
                    var llamadas = matchLlamadas ? matchLlamadas[1] : '0/0';
                    
                    // Color dinámico
                    var color = '#10b981'; // Verde
                    if (pct === 0) color = '#ef4444'; // Rojo
                    else if (pct < 100) color = '#f59e0b'; // Amarillo

                    // Reemplazar el contenido de la celda con el Anillo
                    td.innerHTML = `
                        <div class="custom-donut" style="display:flex; align-items:center; gap:15px; margin-top:10px;">
                            <div style="width:55px; height:55px; border-radius:50%; background: conic-gradient(${color} ${pct}%, #e2e8f0 0); display:flex; justify-content:center; align-items:center; flex-shrink:0;">
                                <div style="width:41px; height:41px; background:white; border-radius:50%; display:flex; justify-content:center; align-items:center; font-weight:800; font-size:14px; color:#0f172a; box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);">
                                    ${pct}%
                                </div>
                            </div>
                            <div style="font-size:15px; font-weight:800; color:#334155; line-height:1.2;">
                                ${llamadas} 
                                <span style="font-size:10px; color:#64748b; font-weight:600; text-transform:uppercase; display:block; letter-spacing:0.5px;">Llamadas</span>
                            </div>
                        </div>
                    `;
                }
            }
        });
    }

    // Ejecutar con un retraso para esperar al AJAX
    setTimeout(dibujarAnillos, 300);

    // Vigilante para cuando la tabla se recargue en tiempo real
    var tbody = document.querySelector('table.table tbody');
    if (tbody) {
        new MutationObserver(dibujarAnillos).observe(tbody, { childList: true, subtree: true });
    }
});
</script>
<!-- MODAL EDITAR PERFECTO -->
<div id="modal-editar" class="modal-bg" style="display:none;">
    <div class="modal-content" style="max-width: 600px; margin-top: 50px; padding: 0;">
        <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e8edf2; display:flex; justify-content:space-between;">
            <h2 class="modal-title" style="font-size:18px; margin:0;">Editar Campaña</h2>
            <button class="modal-close" onclick="document.getElementById('modal-editar').style.display='none'" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        <form id="formEditar" style="padding: 20px;">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-row" style="display:flex; gap:15px; margin-bottom:15px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label" style="font-size:11px; font-weight:bold; color:#64748b;">Fecha Fin</label>
                    <input type="date" name="fecha_fin" id="edit_fecha_fin" class="form-control" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label" style="font-size:11px; font-weight:bold; color:#64748b;">Hora Fin</label>
                    <input type="time" name="hora_fin" id="edit_hora_fin" class="form-control" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>
            </div>
            <div class="form-row" style="display:flex; gap:15px; margin-bottom:25px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label" style="font-size:11px; font-weight:bold; color:#64748b;">Intervalo (seg)</label>
                    <input type="number" name="intervalo_seg" id="edit_intervalo" class="form-control" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label" style="font-size:11px; font-weight:bold; color:#64748b;">Concurrentes</label>
                    <input type="number" name="max_concurrentes" id="edit_concurrentes" class="form-control" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label" style="font-size:11px; font-weight:bold; color:#64748b;">Timeout (seg)</label>
                    <input type="number" name="timeout_timbrado" id="edit_timeout" class="form-control" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                </div>
            </div>
            <div style="text-align:right;">
                <button type="submit" class="btn-primary" id="btnGuardarEdicion" style="background:#294c72; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var formEditar = document.getElementById('formEditar');
    if(formEditar) {
        formEditar.onsubmit = async function(ev) {
            ev.preventDefault();
            var btn = document.getElementById('btnGuardarEdicion');
            btn.disabled = true;
            btn.innerHTML = 'Guardando...';
            
            var formData = new FormData(this);
            var res = await fetch('editar_campana_ivr.php', { method: 'POST', body: formData });
            var data = await res.json();
            
            if (data.ok) {
                document.getElementById('modal-editar').style.display = 'none';
                btn.disabled = false;
                btn.innerHTML = 'Guardar Cambios';
                alert('Campaña actualizada correctamente.');
                // Recargar la tabla para ver los cambios
                if(typeof actualizarTabla === 'function') { actualizarTabla(); } else { location.reload(); }
            } else {
                alert('Error: ' + data.error);
                btn.disabled = false;
                btn.innerHTML = 'Guardar Cambios';
            }
        };
    }
});
</script>
