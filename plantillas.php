<?php
// /rem_system/modules/ivr/plantillas.php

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
$plantillas = $pdo->query("SELECT * FROM ivr_plantillas ORDER BY estado DESC, nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if ($menu_path) include $menu_path; ?>

<style>
    .ivr-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; font-family: "Segoe UI", Arial, sans-serif; }
    .ivr-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e8edf2; }
    .ivr-title { font-size: 22px; font-weight: 700; color: #294c72; margin: 0; }
    .ivr-subtitle { font-size: 13px; color: #94a0af; margin: 5px 0 0 0; }
    
    .btn-nuevo { background-color: #294c72; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: background 0.2s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-nuevo:hover { background-color: #1e3a5a; color: white; }
    
    .ivr-card { background: white; border-radius: 12px; border: 1px solid #e8edf2; box-shadow: 0 4px 12px rgba(15,30,50,.03); overflow: hidden; }
    
    .ivr-table { width: 100%; border-collapse: collapse; text-align: left; }
    .ivr-table th { background-color: #f1f5f9; color: #94a0af; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; padding: 15px; border-bottom: 1px solid #e8edf2; font-weight: 700; }
    .ivr-table td { padding: 15px; border-bottom: 1px solid #e8edf2; color: #4a5768; font-size: 13px; vertical-align: middle; }
    .ivr-table tr:hover td { background-color: #f4f8fc; }
    
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
    .badge-activo { background-color: #e6f4ec; color: #50715e; }
    .badge-inactivo { background-color: #f1f5f9; color: #94a0af; }
    .badge-wav { background-color: #eaf1f8; color: #294c72; border: 1px solid #d0e1f0; }
    .badge-pendiente { background-color: #fdf3e3; color: #c58b1a; border: 1px solid #fde8c4; }
    
    .btn-accion { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 6px 10px; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; margin-left: 5px; }
    .btn-accion:hover { background: #f4f8fc; color: #294c72; border-color: #294c72; }
    .text-danger { color: #a64d55 !important; }
    .text-danger:hover { background: #fcf3f4; border-color: #a64d55; }
</style>

<div class="ivr-container">
    
    <div class="ivr-header">
        <div>
            <h2 class="ivr-title"><i class="fas fa-file-audio" style="margin-right: 10px;"></i> Plantillas de Audio IVR</h2>
            <p class="ivr-subtitle">Gestione los mensajes pregrabados para las llamadas automáticas.</p>
        </div>
        <a href="plantilla_editar.php" class="btn-nuevo">
            <i class="fas fa-plus"></i> Nueva Plantilla
        </a>
    </div>

    <div class="ivr-card">
        <table class="ivr-table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="25%">Nombre interno</th>
                    <th width="35%">Mensaje (Texto)</th>
                    <th width="10%">Estado</th>
                    <th width="15%">Audio</th>
                    <th width="10%" style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($plantillas as $p): ?>
                <tr>
                    <td style="color: #94a0af;">#<?= str_pad($p['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                    <td>
                        <div style="max-width: 350px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($p['texto']) ?>">
                            <?= htmlspecialchars($p['texto']) ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge <?= $p['estado'] === 'activo' ? 'badge-activo' : 'badge-inactivo' ?>">
                            <?= ucfirst($p['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($p['archivo_wav']): ?>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <span class="badge badge-wav"><i class="fas fa-check-circle"></i> Generado</span>
                                <button onclick="playAudio('<?= basename($p['archivo_wav']) ?>')" class="btn-accion" style="color: #294c72; border-color: #294c72; padding: 4px 8px;" title="Escuchar Audio">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <span class="badge badge-pendiente"><i class="fas fa-hourglass-half"></i> Pendiente</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;">
                        <a href="plantilla_editar.php?id=<?= (int)$p['id'] ?>" class="btn-accion" title="Editar">
                            <i class="fas fa-pen"></i>
                        </a>
                        <button class="btn-accion btn-regen" data-id="<?= (int)$p['id'] ?>" title="Solicitar generación de audio">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <?php if ($p['estado'] === 'activo'): ?>
                            <button class="btn-accion text-danger btn-del" data-id="<?= (int)$p['id'] ?>" title="Desactivar">
                                <i class="fas fa-ban"></i>
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$plantillas): ?>
                <tr><td colspan="6" style="text-align: center; padding: 40px; color: #94a0af;">
                    <i class="fas fa-folder-open" style="font-size: 40px; color: #e8edf2; margin-bottom: 10px; display: block;"></i>
                    No hay plantillas creadas aún.
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
async function api(action, body) {
  const r = await fetch('api_plantillas_ivr.php?accion=' + action, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(body || {})
  });
  return r.json();
}

document.querySelectorAll('.btn-regen').forEach(b => b.onclick = async () => {
  const icon = b.innerHTML;
  b.disabled = true;
  b.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
  
  const res = await api('regenerar', {id: b.dataset.id});
  
  if(res.ok) {
      alert('Solicitud enviada. El audio se generará en Issabel en menos de 1 minuto. Recarga la página para ver el resultado.');
  } else {
      alert('Error al enviar la solicitud: ' + (res.error || 'Intenta de nuevo'));
  }
  b.disabled = false;
  b.innerHTML = icon;
});

document.querySelectorAll('.btn-del').forEach(b => b.onclick = async () => {
  if (!confirm('¿Estás seguro de desactivar esta plantilla?\nYa no aparecerá disponible para nuevas campañas.')) return;
  const res = await api('eliminar', {id: b.dataset.id});
  if (res.ok) location.reload(); else alert('Error al desactivar');
});

// Reproductor de Audio
function playAudio(file) {
    // file viene como "cobrosec/tpl_10.ulaw"
    let match = file.match(/tpl_(\d+)/);
    if (!match) return alert('Audio no válido');
    
    let id = match[1];
    let url = '../../audios/tpl_' + id + '.mp3?v=' + new Date().getTime(); 
    
    let audio = new Audio(url);
    audio.play().catch(e => {
        alert('El audio aún no se ha subido a cPanel o no existe. Por favor, regenera la plantilla.');
    });
}
</script>
