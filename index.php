<?php
require_once 'config.php';
session_start();

$pdo = getDB();

// Crear tabla plantillas si no existe
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS plantillas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        contenido TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Exception $e) {}

// Obtener plantillas
$stmt = $pdo->query("SELECT * FROM plantillas ORDER BY id DESC");
$plantillas = $stmt->fetchAll();

// Stats del día
try {
    $stmt = $pdo->query("SELECT 
        COUNT(*) as total_hoy,
        COALESCE(SUM(exitosos), 0) as exitosos_hoy
        FROM campanas 
        WHERE DATE(fecha_creacion) = CURDATE()");
    $stats_hoy = $stmt->fetch();
} catch (Exception $e) {
    $stats_hoy = ['total_hoy' => 0, 'exitosos_hoy' => 0];
}

// Colas pendientes
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM campanas WHERE estado IN ('en_cola', 'ejecutando')");
    $colas_pendientes = (int)$stmt->fetchColumn();
} catch (Exception $e) {
    $colas_pendientes = 0;
}

$puertos_activos = getPuertosActivos();

// ═══════════════════════════════════════════════════════════
// CARGAR GATEWAYS ACTIVOS
// ═══════════════════════════════════════════════════════════
$gateways_activos = [];
try {
    $pdo_gw = getDB();
    $stmt_gw = $pdo_gw->query("SELECT id, nombre, ip, tunel_port FROM gateways WHERE activo = 1 ORDER BY prioridad ASC, id ASC");
    $gateways_activos = $stmt_gw->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $gateways_activos = [];
}

$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? 'info';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel SMS - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        /* Ajustes específicos de esta pantalla */
        .main-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:11px;margin-bottom:11px}
        @media (max-width:1100px){.main-grid{grid-template-columns:1fr}}

        .alert{display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;font-size:11.5px;font-weight:600;border-left:3px solid;margin-bottom:11px}
        .alert-error{background:#fcf3f4;color:#a64d55;border-left-color:#a64d55}
        .alert-exito{background:#f2f9f4;color:#50715e;border-left-color:#50715e}
        .alert-info{background:#eaf3fb;color:#1d5079;border-left-color:#0f6cbd}

        /* Stats */
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:900px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;left:0;top:0;bottom:0;width:3px;background:#526b82}
        .stat-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
        .stat-icon.indigo{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.gold{background:#fdf3e3;color:#c58b1a}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-info .v{font-size:17px;font-weight:700;line-height:1;color:#173a5e;font-family:'Consolas',monospace}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-top:3px}

        /* Sección header dentro de card */
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea}
        .card-head h3{margin:0;color:#465d73;font-size:13px;font-weight:650;display:flex;align-items:center;gap:6px}
        .card-head h3 i{color:#526b82;font-size:12px}

        /* Variables row */
        .variables-row{display:flex;align-items:center;gap:5px;flex-wrap:wrap;padding:8px 10px;background:#f8f9fa;border-radius:7px;border:1px dashed #dfe5ea;margin-bottom:11px}
        .variables-row .lbl{font-size:9px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-right:3px}
        .var-pill{display:inline-flex;align-items:center;gap:4px;padding:4px 9px;background:#fff;border:1px solid #d4dde5;border-radius:5px;font-size:10px;font-weight:700;color:#465d73;cursor:pointer;transition:all .12s;font-family:'Consolas',monospace;user-select:none}
        .var-pill:hover{background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
        .var-pill i{font-size:9px}

        /* Preview */
        .preview-box{background:#f8f9fa;border-radius:7px;padding:11px;margin-top:11px;border:1px solid #dfe5ea}
        .preview-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
        .preview-label{font-size:9px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.05em;display:flex;align-items:center;gap:4px}
        .char-counter{font-size:9.5px;font-family:'Consolas',monospace;font-weight:700;padding:2px 7px;border-radius:4px;background:#e6f4ec;color:#50715e}
        .char-counter.warn{background:#fdf3e3;color:#c58b1a}
        .char-counter.danger{background:#fcf3f4;color:#a64d55}
        .preview-msg{font-size:11.5px;color:#405469;line-height:1.5;word-break:break-word;min-height:36px}
        .preview-msg.empty{color:#94a0af;font-style:italic}

        /* File drop */
        .file-drop{border:2px dashed #d4dde5;border-radius:8px;padding:22px 16px;text-align:center;cursor:pointer;transition:all .15s;background:#fafbfc;position:relative}
        .file-drop:hover{border-color:#526b82;background:#f6f8fa}
        .file-drop.has-file{border-color:#50715e;background:#f2f9f4;border-style:solid}
        .file-drop input{display:none}
        .file-drop-icon{width:44px;height:44px;margin:0 auto 9px;border-radius:9px;background:#fff;border:1px solid #dfe5ea;display:flex;align-items:center;justify-content:center;font-size:17px;color:#526b82;transition:all .15s}
        .file-drop:hover .file-drop-icon{background:#526b82;color:#fff;border-color:#526b82}
        .file-drop.has-file .file-drop-icon{background:#50715e;color:#fff;border-color:#50715e}
        .file-drop .main-text{font-size:11.5px;font-weight:700;color:#465d73;margin-bottom:3px}
        .file-drop .sub-text{font-size:10px;color:#7b8895}
        .file-name{margin-top:9px;padding:5px 11px;background:#fff;border-radius:5px;font-size:10.5px;font-weight:700;color:#50715e;display:none;align-items:center;gap:6px;justify-content:center;border:1px solid #c8e0d2;font-family:'Consolas',monospace;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .file-drop.has-file .file-name{display:inline-flex}

        /* CSV info */
        .csv-info{background:#fdf3e3;border-left:3px solid #c58b1a;border-radius:7px;padding:10px 12px;font-size:10.5px;line-height:1.7;color:#5B3D08;margin-top:11px}
        .csv-info strong{color:#8c6515;display:block;margin-bottom:5px;font-size:9.5px;text-transform:uppercase;letter-spacing:.04em;font-weight:700}
        .csv-info code{background:#fff;padding:1px 6px;border-radius:3px;color:#8c6515;font-size:10.5px;font-family:'Consolas',monospace;font-weight:600}
        .csv-info .fields-line{margin-top:7px;padding-top:7px;border-top:1px solid rgba(197,139,26,.25)}
        .csv-info .fields-line strong{display:inline}

        /* Botón submit */
        .btn-submit{width:100%;padding:11px 18px;background:#526b82;color:#fff;border:none;border-radius:8px;font-family:"Segoe UI",Arial,sans-serif;font-size:12px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;margin-top:14px;transition:all .15s;letter-spacing:.02em}
        .btn-submit:hover:not(:disabled){background:#435a70}
        .btn-submit:disabled{opacity:.65;cursor:not-allowed}

        /* Botón volver */
        .btn-back{display:inline-flex;align-items:center;gap:6px;padding:0 12px;min-height:34px;height:34px;background:#fff;border:1px solid #d7dfe6;border-radius:8px;color:#526b82;font:600 11px "Segoe UI",Arial,sans-serif;text-decoration:none;cursor:pointer;white-space:nowrap;transition:all .12s}
        .btn-back:hover{background:#f4f7f9}

        /* ═══════════════════════════════════════════════════
           SELECTOR DE GATEWAY
           ═══════════════════════════════════════════════════ */
        .gateway-selector{
            background:#fff;
            border-radius:8px;
            border:1px solid #dfe5ea;
            padding:12px 14px;
            margin-bottom:11px;
            box-shadow:0 1px 4px rgba(48,65,82,.03);
        }
        .gateway-selector .gs-head{
            display:flex;align-items:center;gap:7px;
            font-size:11.5px;font-weight:700;color:#465d73;
            text-transform:uppercase;letter-spacing:.04em;
            margin-bottom:10px;padding-bottom:8px;
            border-bottom:1px solid #dfe5ea;
        }
        .gateway-selector .gs-head i{color:#0f6cbd;font-size:12px}
        .gateway-selector .gs-head .gs-info{
            margin-left:auto;font-size:9.5px;font-weight:600;
            color:#7b8895;text-transform:none;letter-spacing:0;
        }
        .gateway-options{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:9px;
        }
        .gw-option{
            position:relative;cursor:pointer;
            padding:11px 13px;
            border:2px solid #dfe5ea;
            border-radius:8px;
            background:#fafbfc;
            transition:all .15s;
            user-select:none;
        }
        .gw-option:hover{border-color:#0f6cbd;background:#f6f9fc}
        .gw-option.selected{
            border-color:#0f6cbd;background:#eaf3fb;
            box-shadow:0 0 0 3px rgba(15,108,189,.12);
        }
        .gw-option input[type="radio"]{
            position:absolute;opacity:0;pointer-events:none;
        }
        .gw-option .gw-name{
            display:flex;align-items:center;gap:6px;
            font-size:12px;font-weight:700;color:#173a5e;
            margin-bottom:5px;
        }
        .gw-option .gw-name i{color:#0f6cbd;font-size:11px}
        .gw-option.selected .gw-name i{color:#0f6cbd}
        .gw-option .gw-detail{
            display:flex;gap:10px;flex-wrap:wrap;
            font-size:9.5px;color:#7b8895;
            font-family:'Consolas',monospace;
        }
        .gw-option .gw-detail code{
            background:rgba(255,255,255,.7);
            padding:1px 5px;border-radius:3px;
            color:#465d73;font-weight:700;
        }
        .gw-option .gw-check{
            position:absolute;top:9px;right:9px;
            width:18px;height:18px;border-radius:50%;
            border:1.5px solid #cbd5e1;background:#fff;
            display:flex;align-items:center;justify-content:center;
            font-size:9px;color:transparent;
            transition:all .12s;
        }
        .gw-option.selected .gw-check{
            background:#0f6cbd;border-color:#0f6cbd;color:#fff;
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <!-- PAGE TITLE -->
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-paper-plane"></i></div>
            <div>
                <h1>Envío Masivo de SMS</h1>
                <p>Sube un CSV y envía tu campaña</p>
            </div>
            <a href="https://cobrosec.ec/rem_system/empleados.php" class="btn-back" style="margin-left:auto">
                <i class="fas fa-arrow-left"></i> Volver a Empleados
            </a>
        </div>

        <!-- STATS -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-bullhorn"></i></div>
                <div class="stat-info">
                    <div class="v"><?= number_format($stats_hoy['total_hoy'] ?? 0) ?></div>
                    <div class="l">Campañas hoy</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info">
                    <div class="v"><?= number_format($stats_hoy['exitosos_hoy'] ?? 0) ?></div>
                    <div class="l">SMS hoy</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon gold"><i class="fas fa-file-alt"></i></div>
                <div class="stat-info">
                    <div class="v"><?= count($plantillas) ?></div>
                    <div class="l">Plantillas</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-bolt"></i></div>
                <div class="stat-info">
                    <div class="v"><?= count($puertos_activos) ?></div>
                    <div class="l">Chips activos</div>
                </div>
            </div>
        </div>

        <!-- ALERT -->
        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipo_mensaje === 'error' ? 'error' : ($tipo_mensaje === 'exito' ? 'exito' : 'info') ?>">
                <i class="fas fa-<?= $tipo_mensaje === 'error' ? 'exclamation-circle' : 'check-circle' ?>"></i>
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO -->
        <form method="POST" action="enviar.php" enctype="multipart/form-data" id="formEnvio">

            <!-- ═══════════════════════════════════════════════════
                 SELECTOR DE GATEWAY
                 ═══════════════════════════════════════════════════ -->
            <?php if (count($gateways_activos) > 1): ?>
            <div class="gateway-selector">
                <div class="gs-head">
                    <i class="fas fa-server"></i>
                    Gateway de envío
                    <span class="gs-info">
                        <i class="fas fa-info-circle"></i>
                        Selecciona por qué gateway enviar la campaña
                    </span>
                </div>
                <div class="gateway-options">
                    <?php foreach ($gateways_activos as $idx => $gw): ?>
                    <label class="gw-option <?= $idx === 0 ? 'selected' : '' ?>"
                           data-gateway-id="<?= (int)$gw['id'] ?>">
                        <input type="radio" name="gateway_id" value="<?= (int)$gw['id'] ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                        <div class="gw-check"><i class="fas fa-check"></i></div>
                        <div class="gw-name">
                            <i class="fas fa-broadcast-tower"></i>
                            <?= htmlspecialchars($gw['nombre']) ?>
                        </div>
                        <div class="gw-detail">
                            <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($gw['ip']) ?></span>
                            <span>túnel <code><?= (int)$gw['tunel_port'] ?></code></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
                <!-- Solo 1 gateway activo: input oculto -->
                <input type="hidden" name="gateway_id" value="<?= (int)($gateways_activos[0]['id'] ?? 1) ?>">
            <?php endif; ?>

            <div class="main-grid">

                <!-- COLUMNA IZQUIERDA: MENSAJE -->
                <div class="ui-card">
                    <div class="card-head">
                        <h3><i class="fas fa-edit"></i> Mensaje / Plantilla</h3>
                    </div>

                    <?php if (!empty($plantillas)): ?>
                        <div class="rrui-field" style="background:#f6f8fa;border:1px solid #dfe5ea;border-radius:7px;padding:10px;margin-bottom:11px">
                            <label><i class="fas fa-bookmark"></i> Cargar plantilla guardada</label>
                            <select id="selectorPlantilla" class="rrui-select" style="font-weight:600" onchange="cargarPlantilla(this)">
                                <option value="">— Selecciona una plantilla —</option>
                                <?php foreach ($plantillas as $p): ?>
                                    <option value="<?= htmlspecialchars($p['id']) ?>" 
                                            data-contenido="<?= htmlspecialchars($p['contenido']) ?>">
                                        <?= htmlspecialchars($p['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <div style="background:#fdf3e3;border:1px solid rgba(197,139,26,.3);border-radius:7px;padding:10px;margin-bottom:11px">
                            <label style="color:#8c6515;display:block;font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px">
                                <i class="fas fa-info-circle"></i> Sin plantillas guardadas
                            </label>
                            <p style="font-size:10.5px;color:#5B3D08;margin:0">
                                Puedes crear plantillas en <a href="plantillas.php" style="color:#8c6515;font-weight:700">plantillas.php</a>
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="rrui-field" style="margin-bottom:11px">
                        <label>Nombre de la campaña (opcional)</label>
                        <input type="text" name="nombre_campana" class="rrui-input" 
                               placeholder="Ej: Cobranza Septiembre 2026">
                    </div>

                    <div class="variables-row">
                        <span class="lbl">Insertar:</span>
                        <span class="var-pill" onclick="insertarVar('{nombre}')">
                            <i class="fas fa-user"></i> nombre
                        </span>
                        <span class="var-pill" onclick="insertarVar('{telefono}')">
                            <i class="fas fa-phone"></i> telefono
                        </span>
                        <span class="var-pill" onclick="insertarVar('{tel_eje}')">
                            <i class="fas fa-user-tie"></i> tel_eje
                        </span>
                    </div>

                    <div class="rrui-field" style="margin-bottom:11px">
                        <label>Mensaje a enviar <span style="color:#a64d55">*</span></label>
                        <textarea name="plantilla" id="plantilla" class="rrui-input" required
                                  style="min-height:120px;line-height:1.5;font-family:Consolas,monospace;font-size:11.5px"
                                  placeholder="Hola {nombre}, COBROSEC le informa..."
                                  oninput="actualizarPreview()"
                                  onkeyup="guardarCursor(this)"
                                  onclick="guardarCursor(this)"></textarea>
                    </div>

                    <div class="preview-box">
                        <div class="preview-header">
                            <div class="preview-label">
                                <i class="fas fa-eye"></i> Vista previa
                            </div>
                            <div class="char-counter" id="contador">0</div>
                        </div>
                        <div class="preview-msg empty" id="preview">
                            Aquí verás tu mensaje personalizado con datos de ejemplo...
                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA: CSV -->
                <div class="ui-card">
                    <div class="card-head">
                        <h3><i class="fas fa-file-csv"></i> Archivo CSV</h3>
                    </div>

                    <div class="file-drop" id="fileDrop" onclick="document.getElementById('archivo').click()">
                        <input type="file" name="archivo_csv" id="archivo" accept=".csv" required onchange="mostrarArchivo(this)">
                        <div class="file-drop-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="main-text">Haz click o arrastra el CSV aquí</div>
                        <div class="sub-text">Formato: .csv (máx 10 MB)</div>
                        <div class="file-name" id="fileName">
                            <i class="fas fa-check-circle"></i>
                            <span id="fileNameText"></span>
                        </div>
                    </div>

                    <div class="csv-info">
                        <strong>Formato esperado</strong>
                        <code>telefono,nombre,tel_eje</code><br>
                        <div class="fields-line">
                            <strong>Campos:</strong>
                            <span style="font-size:10.5px">
                                <code>telefono</code> obligatorio · 
                                <code>nombre</code> opcional · 
                                <code>tel_eje</code> opcional
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="btnEnviar">
                        <i class="fas fa-paper-plane"></i> Enviar Campaña
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let cursorPos = 0;

        function guardarCursor(el) {
            cursorPos = el.selectionStart;
        }

        function insertarVar(variable) {
            const ta = document.getElementById('plantilla');
            const inicio = ta.selectionStart || cursorPos;
            const fin = ta.selectionEnd || cursorPos;
            const texto = ta.value;
            ta.value = texto.substring(0, inicio) + variable + texto.substring(fin);
            const nuevaPos = inicio + variable.length;
            ta.setSelectionRange(nuevaPos, nuevaPos);
            ta.focus();
            cursorPos = nuevaPos;
            actualizarPreview();
        }

        function cargarPlantilla(select) {
            const opt = select.options[select.selectedIndex];
            const contenido = opt.getAttribute('data-contenido');
            if (contenido) {
                document.getElementById('plantilla').value = contenido;
                actualizarPreview();
                document.getElementById('plantilla').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function mostrarArchivo(input) {
            const drop = document.getElementById('fileDrop');
            const text = document.getElementById('fileNameText');
            if (input.files.length > 0) {
                drop.classList.add('has-file');
                text.textContent = input.files[0].name;
            } else {
                drop.classList.remove('has-file');
            }
        }

        function actualizarPreview() {
            const plantilla = document.getElementById('plantilla').value;
            const preview = document.getElementById('preview');
            const contador = document.getElementById('contador');
            const demo = plantilla
                .replace(/{nombre}/g, 'Carlos Perez')
                .replace(/{telefono}/g, '0979358368')
                .replace(/{tel_eje}/g, '0987654321');
            if (demo.trim()) {
                preview.textContent = demo;
                preview.classList.remove('empty');
            } else {
                preview.textContent = 'Aquí verás tu mensaje personalizado con datos de ejemplo...';
                preview.classList.add('empty');
            }
            const chars = demo.length;
            contador.textContent = chars;
            contador.className = 'char-counter';
            if (chars > 160) {
                contador.classList.add('danger');
                contador.textContent = `${chars} · ${Math.ceil(chars / 160)} SMS`;
            } else if (chars > 140) {
                contador.classList.add('warn');
            }
        }

        // ═══════════════════════════════════════════════════
        // SELECTOR DE GATEWAY
        // ═══════════════════════════════════════════════════
        document.querySelectorAll('.gw-option').forEach(function(opt){
            opt.addEventListener('click', function(){
                document.querySelectorAll('.gw-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Drag & Drop
        const drop = document.getElementById('fileDrop');
        ['dragenter', 'dragover'].forEach(ev => {
            drop.addEventListener(ev, e => {
                e.preventDefault();
                drop.style.borderColor = '#526b82';
                drop.style.background = '#f6f8fa';
            });
        });
        ['dragleave', 'drop'].forEach(ev => {
            drop.addEventListener(ev, e => {
                e.preventDefault();
                drop.style.borderColor = '';
                drop.style.background = '';
            });
        });
        drop.addEventListener('drop', e => {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('archivo').files = files;
                mostrarArchivo(document.getElementById('archivo'));
            }
        });

        document.getElementById('formEnvio').addEventListener('submit', function() {
            const btn = document.getElementById('btnEnviar');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        });

        actualizarPreview();
    </script>
</body>
</html>