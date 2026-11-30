<?php
// ═══════════════════════════════════════════════════════════════
// PRIMERO: PROCESAR POST/GET ANTES DE CUALQUIER OUTPUT
// ═══════════════════════════════════════════════════════════════
require_once 'config.php';
session_start();

$pdo = getDB();

// Crear tabla si no existe
$pdo->exec("CREATE TABLE IF NOT EXISTS plantillas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    contenido TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ACCIÓN: CREAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    
    if (!empty($nombre) && !empty($contenido)) {
        $stmt = $pdo->prepare("INSERT INTO plantillas (nombre, contenido) VALUES (?, ?)");
        $stmt->execute([$nombre, $contenido]);
        $_SESSION['mensaje'] = 'Plantilla creada correctamente';
        $_SESSION['tipo_mensaje'] = 'exito';
    } else {
        $_SESSION['mensaje'] = 'Nombre y contenido son obligatorios';
        $_SESSION['tipo_mensaje'] = 'error';
    }
    header('Location: plantillas.php');
    exit;
}

// ACCIÓN: EDITAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    
    if ($id > 0 && !empty($nombre) && !empty($contenido)) {
        $stmt = $pdo->prepare("UPDATE plantillas SET nombre = ?, contenido = ? WHERE id = ?");
        $stmt->execute([$nombre, $contenido, $id]);
        $_SESSION['mensaje'] = 'Plantilla actualizada correctamente';
        $_SESSION['tipo_mensaje'] = 'exito';
    } else {
        $_SESSION['mensaje'] = 'Datos incompletos';
        $_SESSION['tipo_mensaje'] = 'error';
    }
    header('Location: plantillas.php');
    exit;
}

// ACCIÓN: ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $pdo->prepare("DELETE FROM plantillas WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['mensaje'] = 'Plantilla eliminada';
    $_SESSION['tipo_mensaje'] = 'exito';
    header('Location: plantillas.php');
    exit;
}

// Obtener plantillas
$stmt = $pdo->query("SELECT * FROM plantillas ORDER BY id DESC");
$plantillas = $stmt->fetchAll();

// Plantilla a editar
$editando = null;
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $stmt = $pdo->prepare("SELECT * FROM plantillas WHERE id = ?");
    $stmt->execute([$id]);
    $editando = $stmt->fetch();
}

$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? 'info';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

// ═══════════════════════════════════════════════════════════════
// AHORA SÍ: CARGAR MENÚ E IMPRIMIR HTML
// ═══════════════════════════════════════════════════════════════
require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantillas - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        /* ====== Ajustes específicos de la pantalla ====== */
        .alert{display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;font-size:11.5px;font-weight:600;border-left:3px solid;margin-bottom:11px}
        .alert-error{background:#fcf3f4;color:#a64d55;border-left-color:#a64d55}
        .alert-exito{background:#f2f9f4;color:#50715e;border-left-color:#50715e}
        .alert-info{background:#eaf3fb;color:#1d5079;border-left-color:#0f6cbd}
        .alert i{font-size:13px}

        /* Stats bar */
        .stats-bar{display:grid;grid-template-columns:repeat(3,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:700px){.stats-bar{grid-template-columns:1fr}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
        .stat-icon.blue{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.gold{background:#fdf3e3;color:#c58b1a}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-info .v{font-size:17px;font-weight:700;line-height:1;color:#173a5e;font-family:'Consolas',monospace}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-top:3px}

        /* Grid principal */
        .main-grid{display:grid;grid-template-columns:1fr 1.3fr;gap:11px}
        @media (max-width:1100px){.main-grid{grid-template-columns:1fr}}

        /* Card head */
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea;gap:10px;flex-wrap:wrap}
        .card-head h3{margin:0;color:#465d73;font-size:13px;font-weight:650;display:flex;align-items:center;gap:6px}
        .card-head h3 i{color:#526b82;font-size:12px}
        .card-head .count-badge{background:#526b82;color:#fff;padding:1px 7px;border-radius:4px;font-size:9.5px;font-family:'Consolas',monospace;font-weight:700;margin-left:3px}

        /* Variables row */
        .variables-row{display:flex;align-items:center;gap:5px;flex-wrap:wrap;padding:8px 10px;background:#f8f9fa;border-radius:7px;border:1px dashed #dfe5ea;margin-bottom:11px}
        .variables-row .lbl{font-size:9px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-right:3px}
        .var-pill{display:inline-flex;align-items:center;gap:4px;padding:4px 9px;background:#fff;border:1px solid #d4dde5;border-radius:5px;font-size:10px;font-weight:700;color:#465d73;cursor:pointer;transition:all .12s;font-family:'Consolas',monospace;user-select:none}
        .var-pill:hover{background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
        .var-pill i{font-size:9px}

        /* Textarea */
        .field-textarea{width:100%;min-height:150px;padding:8px 10px;border:1px solid #d4dde5;border-radius:7px;font-family:'Consolas',monospace;font-size:11px;line-height:1.5;color:#405469;background:#fff;outline:none;transition:all .15s;resize:vertical}
        .field-textarea:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}

        /* Preview */
        .preview-box{background:#f8f9fa;border-radius:7px;padding:11px;margin-top:11px;border:1px solid #dfe5ea}
        .preview-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
        .preview-label{font-size:9px;color:#7b8895;font-weight:700;text-transform:uppercase;letter-spacing:.05em;display:flex;align-items:center;gap:4px}
        .char-counter{font-size:9.5px;font-family:'Consolas',monospace;font-weight:700;padding:2px 7px;border-radius:4px;background:#e6f4ec;color:#50715e}
        .char-counter.warn{background:#fdf3e3;color:#c58b1a}
        .char-counter.danger{background:#fcf3f4;color:#a64d55}
        .preview-msg{font-size:11px;color:#405469;line-height:1.5;word-break:break-word;min-height:26px;font-family:'Consolas',monospace}
        .preview-msg.empty{color:#94a0af;font-style:italic;font-family:"Segoe UI",Arial,sans-serif}

        /* Botones */
        .btn-row{display:flex;gap:6px;flex-wrap:wrap;margin-top:4px}
        .btn-sm{padding:5px 10px;font-size:10.5px;min-height:auto;height:auto;border-radius:6px}

        /* Lista de plantillas */
        .plantillas-list{display:flex;flex-direction:column;gap:8px;max-height:700px;overflow-y:auto;padding-right:4px}
        .plantillas-list::-webkit-scrollbar{width:6px}
        .plantillas-list::-webkit-scrollbar-track{background:#f8f9fa;border-radius:10px}
        .plantillas-list::-webkit-scrollbar-thumb{background:#d1d5db;border-radius:10px}

        .plantilla-item{background:#fff;border:1px solid #dfe5ea;border-radius:8px;padding:11px;transition:all .15s;position:relative}
        .plantilla-item:hover{border-color:#a8c2d6;box-shadow:0 2px 8px rgba(48,65,82,.05)}
        .plantilla-item.editing{border-color:#526b82;background:#f6f8fa;box-shadow:0 0 0 2px rgba(82,107,130,.15)}

        .plantilla-item-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:7px}
        .plantilla-item-name{display:flex;align-items:center;gap:6px;font-size:11.5px;font-weight:700;color:#465d73;flex:1;min-width:0}
        .plantilla-item-name i{color:#c58b1a;font-size:11px;flex-shrink:0}
        .plantilla-item-name span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .plantilla-item-actions{display:flex;gap:4px;flex-shrink:0}

        .plantilla-item-content{font-size:10.5px;color:#405469;line-height:1.5;white-space:pre-wrap;word-break:break-word;padding:7px 9px;background:#f8f9fa;border-radius:5px;border-left:3px solid rgba(82,107,130,.3);margin-bottom:7px;max-height:90px;overflow:hidden;font-family:'Consolas',monospace}

        .plantilla-item-meta{display:flex;align-items:center;gap:9px;font-size:9.5px;color:#94a0af;font-family:'Consolas',monospace;flex-wrap:wrap}
        .plantilla-item-meta span{display:inline-flex;align-items:center;gap:3px}
        .char-badge{padding:1px 6px;border-radius:4px;background:#e6f4ec;color:#50715e;font-weight:700}
        .char-badge.warn{background:#fdf3e3;color:#c58b1a}
        .char-badge.danger{background:#fcf3f4;color:#a64d55}

        /* Empty */
        .empty{text-align:center;padding:40px 20px;border:1.5px dashed #dfe5ea;border-radius:8px;background:#fafbfc}
        .empty-icon{width:48px;height:48px;margin:0 auto 11px;border-radius:10px;background:#f6f8fa;display:flex;align-items:center;justify-content:center;color:#526b82;font-size:20px}
        .empty h3{font-size:12.5px;color:#465d73;margin-bottom:5px;font-weight:700}
        .empty p{font-size:10.5px;color:#7b8895;max-width:340px;margin:0 auto;line-height:1.5}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <!-- PAGE TITLE -->
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-file-alt"></i></div>
            <div>
                <h1>Plantillas de Mensajes</h1>
                <p>Crea y gestiona plantillas reutilizables</p>
            </div>
        </div>

        <!-- STATS BAR -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
                <div class="stat-info">
                    <div class="v"><?= count($plantillas) ?></div>
                    <div class="l">Total plantillas</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon gold"><i class="fas fa-magic"></i></div>
                <div class="stat-info">
                    <div class="v"><?= count(array_filter($plantillas, fn($p) => strpos($p['contenido'], '{') !== false)) ?></div>
                    <div class="l">Con variables</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-text-width"></i></div>
                <div class="stat-info">
                    <div class="v">
                        <?php 
                        $promedio = !empty($plantillas) 
                            ? round(array_sum(array_map(fn($p) => mb_strlen($p['contenido']), $plantillas)) / count($plantillas)) 
                            : 0;
                        echo $promedio;
                        ?>
                    </div>
                    <div class="l">Chars promedio</div>
                </div>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipo_mensaje === 'error' ? 'error' : ($tipo_mensaje === 'exito' ? 'exito' : 'info') ?>">
                <i class="fas fa-<?= $tipo_mensaje === 'error' ? 'exclamation-circle' : 'check-circle' ?>"></i>
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="main-grid">
            <!-- FORMULARIO CREAR/EDITAR -->
            <div class="ui-card">
                <div class="card-head">
                    <h3>
                        <i class="fas fa-<?= $editando ? 'edit' : 'plus-circle' ?>"></i>
                        <?= $editando ? 'Editar Plantilla' : 'Nueva Plantilla' ?>
                    </h3>
                    <?php if ($editando): ?>
                        <a href="plantillas.php" class="ui-btn btn-sm">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>

                <form method="POST" id="formPlantilla">
                    <input type="hidden" name="accion" value="<?= $editando ? 'editar' : 'crear' ?>">
                    <?php if ($editando): ?>
                        <input type="hidden" name="id" value="<?= $editando['id'] ?>">
                    <?php endif; ?>

                    <div class="rrui-field" style="margin-bottom:11px">
                        <label>Nombre de la plantilla <span style="color:#a64d55">*</span></label>
                        <input type="text" name="nombre" class="rrui-input" required
                               placeholder="Ej: Recordatorio de pago"
                               value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>">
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
                        <label>Contenido del mensaje <span style="color:#a64d55">*</span></label>
                        <textarea name="contenido" id="contenido" class="field-textarea" required
                                  placeholder="Hola {nombre}, COBROSEC le informa..."
                                  oninput="actualizarPreview()"
                                  onkeyup="guardarCursor(this)"
                                  onclick="guardarCursor(this)"><?= htmlspecialchars($editando['contenido'] ?? '') ?></textarea>
                    </div>

                    <div class="preview-box">
                        <div class="preview-header">
                            <div class="preview-label">
                                <i class="fas fa-eye"></i> Vista previa
                            </div>
                            <div class="char-counter" id="contador">0</div>
                        </div>
                        <div class="preview-msg empty" id="preview">
                            Escribe el mensaje para ver la vista previa...
                        </div>
                    </div>

                    <div class="btn-row">
                        <button type="submit" class="ui-btn primary">
                            <i class="fas fa-save"></i>
                            <?= $editando ? 'Guardar cambios' : 'Crear plantilla' ?>
                        </button>
                        <?php if ($editando): ?>
                            <a href="plantillas.php" class="ui-btn">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- LISTA DE PLANTILLAS -->
            <div class="ui-card">
                <div class="card-head">
                    <h3>
                        <i class="fas fa-list"></i>
                        Plantillas guardadas
                        <span class="count-badge"><?= count($plantillas) ?></span>
                    </h3>
                </div>

                <?php if (empty($plantillas)): ?>
                    <div class="empty">
                        <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                        <h3>Sin plantillas</h3>
                        <p>Crea tu primera plantilla usando el formulario de la izquierda.</p>
                    </div>
                <?php else: ?>
                    <div class="plantillas-list">
                        <?php foreach ($plantillas as $p): 
                            $chars = mb_strlen($p['contenido']);
                            $char_class = $chars > 160 ? 'danger' : ($chars > 140 ? 'warn' : '');
                            $is_editing = $editando && $editando['id'] == $p['id'];
                        ?>
                            <div class="plantilla-item <?= $is_editing ? 'editing' : '' ?>">
                                <div class="plantilla-item-top">
                                    <div class="plantilla-item-name">
                                        <i class="fas fa-file-lines"></i>
                                        <span><?= htmlspecialchars($p['nombre']) ?></span>
                                    </div>
                                    <div class="plantilla-item-actions">
                                        <a href="?editar=<?= $p['id'] ?>" class="ui-btn btn-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?eliminar=<?= $p['id'] ?>" class="ui-btn btn-sm" 
                                           style="border-color:#f3d3d6;color:#a64d55"
                                           onclick="return confirm('¿Eliminar la plantilla &quot;<?= htmlspecialchars($p['nombre']) ?>&quot;?')" 
                                           title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="plantilla-item-content"><?= htmlspecialchars($p['contenido']) ?></div>
                                <div class="plantilla-item-meta">
                                    <span><i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></span>
                                    <span class="char-badge <?= $char_class ?>"><?= $chars ?> chars</span>
                                    <?php if (strpos($p['contenido'], '{') !== false): ?>
                                        <span><i class="fas fa-magic"></i> Variables</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        let cursorPos = 0;

        function guardarCursor(el) {
            cursorPos = el.selectionStart;
        }

        function insertarVar(variable) {
            const ta = document.getElementById('contenido');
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

        function actualizarPreview() {
            const texto = document.getElementById('contenido').value;
            const preview = document.getElementById('preview');
            const contador = document.getElementById('contador');
            
            const demo = texto
                .replace(/{nombre}/g, 'Carlos Perez')
                .replace(/{telefono}/g, '0979358368')
                .replace(/{tel_eje}/g, '0987654321');
            
            if (demo.trim()) {
                preview.textContent = demo;
                preview.classList.remove('empty');
            } else {
                preview.textContent = 'Escribe el mensaje para ver la vista previa...';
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

        document.getElementById('formPlantilla').addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
            }
        });

        actualizarPreview();
    </script>
</body>
</html>