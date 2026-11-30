<?php
date_default_timezone_set('America/Guayaquil');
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

$totales = ['ok' => 0, 'err' => 0, 'activas' => 0];

foreach ($campanas as $c) {
    $totales['ok'] += $c['ok'];
    $totales['err'] += $c['err'];
    
    $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
    $bar_color = ($porcentaje == 100 || $c['estado'] === 'finalizada') ? 'bg-success' : 'bg-warning';
    
    $badge_class = 'badge-primary'; 
    $status_txt = 'EN PROCESO';
    
    if ($c['estado'] === 'pausada') { 
        $badge_class = 'badge-warning'; 
        $status_txt = 'PAUSADA'; 
    } elseif ($c['estado'] === 'finalizada') { 
        $badge_class = 'badge-success'; 
        $status_txt = 'COMPLETADA'; 
    } elseif ($c['estado'] === 'ejecutando' && $c['pendientes'] == 0 && $c['total'] > 0) {
        $badge_class = 'badge-info'; 
        $status_txt = '<span class="spinner-dots">MARCANDO</span>'; 
    } else {
        $totales['activas']++;
    }
    
    ?>
    <tr>
        <td>
            <div class="td-bold"><?= htmlspecialchars($c['nombre']) ?></div>
            <div class="td-sub"><i class="fas fa-file-audio"></i> <?= htmlspecialchars($c['plantilla_nombre']) ?></div>
        </td>
        <td><span class="badge <?= $badge_class ?>"><?= $status_txt ?></span></td>
        <td style="width: 25%;">
            <div class="progress-info">
                <span><?= $porcentaje ?>%</span>
                <span class="text-muted"><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill <?= $bar_color ?> <?= ($c['estado'] === 'ejecutando') ? 'progress-bar-animated' : '' ?>" style="width: <?= $porcentaje ?>%;"></div>
            </div>
            <div class="progress-details">
                <span class="text-success"><i class="fas fa-check-circle"></i> <?= $c['ok'] ?></span> 
                <span class="text-danger"><i class="fas fa-times-circle"></i> <?= $c['err'] ?></span> 
                <span class="text-warning"><i class="fas fa-clock"></i> <?= $c['pendientes'] ?></span>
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
                <button class="btn-icon btn-editar" onclick="abrirModalEditar(this)" data-id="<?= $c['id'] ?>" data-fecha_fin="<?= $c['fecha_fin'] ?>" data-hora_fin="<?= $c['hora_fin'] ?>" data-intervalo="<?= $c['intervalo_seg'] ?>" data-concurrentes="<?= $c['max_concurrentes'] ?>" data-timeout="<?= $c['timeout_timbrado'] ?>" title="Editar Campaña"><i class="fas fa-edit"></i></button>
                <button class="btn-icon btn-del btn-eliminar" data-id="<?= $c['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
            </div>
        </td>
    </tr>
    <?php
date_default_timezone_set('America/Guayaquil');
}
// Enviar totales al frontend mediante un data attribute oculto
echo "<script>document.getElementById('total-ok').innerText = '{$totales['ok']}'; document.getElementById('total-err').innerText = '{$totales['err']}'; document.getElementById('total-activas').innerText = '{$totales['activas']}';</script>";
?>