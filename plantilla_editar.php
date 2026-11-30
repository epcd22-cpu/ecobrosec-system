<?php
// /rem_system/modules/ivr/plantilla_editar.php

require_once __DIR__ . '/../../sistema-sms/config.php';

$rutas_permisos = [
    __DIR__ . '/../../sistema-sms/permisos.php',
    __DIR__ . '/../../permisos.php',
    __DIR__ . '/../../../permisos.php'
];
foreach ($rutas_permisos as $ruta) {
    if (file_exists($ruta)) {
        require_once $ruta;
        break;
    }
}

if (function_exists('tiene_permiso') && !tiene_permiso('ivr.config')) { 
    header('Location: ../../login_empleados.php'); 
    exit; 
}

$rutas_menu = [
    __DIR__ . '/../../menu.php',
    __DIR__ . '/../../sistema-sms/menu.php'
];
$menu_path = '';
foreach ($rutas_menu as $ruta) {
    if (file_exists($ruta)) {
        $menu_path = $ruta;
        break;
    }
}

$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);
$row = ['id' => 0, 'nombre' => '', 'texto' => '', 'voz' => 'es-MX-DaliaNeural', 'estado' => 'activo'];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM ivr_plantillas WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: $row;
}

$voces = [
    'es-PE-AlexNeural'    => 'Español Perú — Alex (Masculina)',
    'es-PE-CamilaNeural'  => 'Español Perú — Camila (Femenina)',
    'es-CO-GonzaloNeural' => 'Español Colombia — Gonzalo (Masculina)',
    'es-MX-DaliaNeural'   => 'Español México — Dalia (Femenina, neutra)',
    'es-MX-JorgeNeural'   => 'Español México — Jorge (Masculina)',
];
?>
<?php if ($menu_path) include $menu_path; ?>

<style>
    .ivr-container { max-width: 850px; margin: 0 auto; padding: 30px 20px; font-family: "Segoe UI", Arial, sans-serif; }
    .ivr-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e8edf2; }
    .ivr-title { font-size: 22px; font-weight: 700; color: #294c72; margin: 0; }
    .ivr-subtitle { font-size: 13px; color: #94a0af; margin: 5px 0 0 0; }
    
    .btn-volver { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s; }
    .btn-volver:hover { background: #f4f8fc; color: #294c72; }

    .ivr-card { background: white; border-radius: 12px; border: 1px solid #e8edf2; box-shadow: 0 4px 12px rgba(15,30,50,.03); padding: 30px; }
    
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-weight: 600; font-size: 13px; color: #4a5768; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 10px 15px; border: 1px solid #e8edf2; border-radius: 8px; font-size: 14px; color: #4a5768; font-family: inherit; box-sizing: border-box; transition: border-color 0.2s; }
    .form-control:focus { outline: none; border-color: #294c72; box-shadow: 0 0 0 3px rgba(41,76,114,0.1); }
    textarea.form-control { resize: vertical; min-height: 120px; }
    
    .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
    .form-col { flex: 1; }
    
    .form-text { font-size: 12px; color: #94a0af; margin-top: 5px; display: flex; justify-content: space-between; }
    .duracion { color: #294c72; font-weight: 700; }
    
    .alert-info-custom { background-color: #eaf1f8; border: 1px solid #d0e1f0; color: #294c72; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 15px; font-size: 13px; }
    
    .form-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e8edf2; }
    .btn-guardar { background-color: #294c72; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background 0.2s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-guardar:hover { background-color: #1e3a5a; }
    .btn-guardar:disabled { background-color: #94a0af; cursor: not-allowed; }
    
    .status-msg { font-size: 13px; font-weight: 600; }
    .text-success { color: #50715e; }
    .text-warning { color: #c58b1a; }
    .text-error { color: #a64d55; }
</style>

<div class="ivr-container">
    
    <div class="ivr-header">
        <div>
            <h2 class="ivr-title"><i class="fas fa-microphone-alt" style="margin-right: 10px;"></i> <?= $id ? 'Editar' : 'Crear' ?> Plantilla de Audio</h2>
            <p class="ivr-subtitle">Configure el mensaje que se sintetizará con inteligencia artificial.</p>
        </div>
        <a href="plantillas.php" class="btn-volver">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="ivr-card">
        <form id="form">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

            <div class="form-group">
                <label class="form-label">Nombre interno de la plantilla <span style="color:#a64d55">*</span></label>
                <input class="form-control" name="nombre" maxlength="120" required
                       value="<?= htmlspecialchars($row['nombre']) ?>"
                       placeholder="Ej: Cobranza suave Octubre">
                <div class="form-text">Este nombre es solo para uso administrativo, el cliente no lo escuchará.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Mensaje a sintetizar (Texto) <span style="color:#a64d55">*</span></label>
                <textarea class="form-control" name="texto" required
                          placeholder="Hola, le habla COBROSEC. Le recordamos que tiene una obligación pendiente..."><?= htmlspecialchars($row['texto']) ?></textarea>
                <div class="form-text">
                    <span>Evite usar siglas o símbolos extraños para mejor pronunciación.</span>
                    <span class="duracion"><i class="fas fa-clock"></i> Duración aprox: <span id="dur">0.0</span> seg</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label class="form-label">Voz de Inteligencia Artificial <span style="color:#a64d55">*</span></label>
                    <select class="form-control" name="voz">
                        <?php foreach ($voces as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $row['voz'] === $val ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lbl) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-col">
                    <label class="form-label">Estado en el sistema</label>
                    <select class="form-control" name="estado">
                        <option value="activo"   <?= $row['estado'] === 'activo'   ? 'selected' : '' ?>>Activo (Disponible)</option>
                        <option value="inactivo" <?= $row['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo (Oculto)</option>
                    </select>
                </div>
            </div>

            <?php if (!empty($row['archivo_wav'])): ?>
                <div class="alert-info-custom">
                    <i class="fas fa-file-audio" style="font-size: 24px;"></i>
                    <div>
                        <strong>Audio actual generado</strong><br>
                        <span style="font-family: monospace;"><?= htmlspecialchars($row['archivo_wav']) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-footer">
                <div id="status" class="status-msg"></div>
                <button class="btn-guardar" type="submit" id="btnGuardar">
                    <i class="fas fa-save"></i> Guardar y Generar Audio
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const txt = document.querySelector('[name=texto]');
const dur = document.getElementById('dur');
function updateDur() {
  dur.textContent = (txt.value.length / 14).toFixed(1);
}
txt.addEventListener('input', updateDur); 
updateDur();

document.getElementById('form').onsubmit = async (ev) => {
  ev.preventDefault();
  const f = new FormData(ev.target);
  const body = Object.fromEntries(f.entries());
  const accion = body.id && body.id !== '0' ? 'actualizar' : 'crear';

  const btn = document.getElementById('btnGuardar');
  const st = document.getElementById('status');
  const btnOriginal = btn.innerHTML;

  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
  st.innerHTML = '<span style="color: #94a0af;">Guardando...</span>';

  const r = await fetch('api_plantillas_ivr.php?accion=' + accion, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(body)
  });
  const res = await r.json();

  if (res.ok) {
    st.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Guardado. El audio se generará en 1 minuto.</span>';
    setTimeout(() => location.href = 'plantillas.php', 2000);
  } else {
    st.innerHTML = '<span class="text-error"><i class="fas fa-times-circle"></i> Error: ' + (res.error || 'Desconocido') + '</span>';
    btn.disabled = false;
    btn.innerHTML = btnOriginal;
  }
};
</script>