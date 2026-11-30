<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Enrolamiento Facial
 * Ubicación: /rem_system/modules/RRHH1/enrolamiento_facial.php
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

rrhh_exigir('rrhh.enrolar_rostros');

$accion = trim((string)($_GET['accion'] ?? ''));

// ─── ¿Es un usuario con rol ejecutivo? → ocultar tabla "Personas enroladas" ───
$esEjecutivo = (strtolower(trim(rrhh_usuario_rol())) === 'ejecutivo');

/* ═══════════════════════════════════════════════════════
   ENDPOINTS AJAX
   ═══════════════════════════════════════════════════════ */

if (($_GET['ajax'] ?? '') === '1' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input') ?: '{}';
    $in  = json_decode($raw, true);
    if (!is_array($in)) $in = [];

    // ─── Buscar usuario por cédula ───
    if ($accion === 'buscar_usuario') {
        $ced = trim((string)($in['cedula'] ?? ''));
        if ($ced === '') rrhh_json(['ok' => false, 'mensaje' => 'Ingrese la cédula.'], 422);

        $st = rrhh_db()->prepare("
            SELECT id_usuario, cedula, nombre, apellido, estado
            FROM usuarios_sistema WHERE TRIM(cedula) = TRIM(?) LIMIT 1
        ");
        $st->execute([$ced]);
        $u = $st->fetch();
        if (!$u) rrhh_json(['ok' => false, 'mensaje' => 'No existe un usuario con esa cédula.'], 404);

        // ¿Ya tiene rostro enrolado?
        $st = rrhh_db()->prepare("SELECT id FROM rrhh_rostros WHERE usuario_id = ? AND activo = 1 LIMIT 1");
        $st->execute([(int)$u['id_usuario']]);
        $yaEnrolado = $st->fetchColumn();

        rrhh_json([
            'ok' => true,
            'usuario' => [
                'id'           => (int)$u['id_usuario'],
                'cedula'       => (string)$u['cedula'],
                'nombre'       => trim(($u['nombre'] ?? '') . ' ' . ($u['apellido'] ?? '')),
                'activo'       => strtolower((string)$u['estado']) === 'activo',
                'ya_enrolado'  => (bool)$yaEnrolado,
                'rostro_id'    => $yaEnrolado ? (int)$yaEnrolado : null,
            ],
        ]);
    }

    // ─── Guardar rostro ───
    if ($accion === 'guardar') {
        $usuarioId    = (int)($in['usuario_id'] ?? 0);
        $descriptores = $in['descriptores'] ?? [];

        if ($usuarioId <= 0) rrhh_json(['ok' => false, 'mensaje' => 'Usuario inválido.'], 422);
        if (!is_array($descriptores) || count($descriptores) !== 3) {
            rrhh_json(['ok' => false, 'mensaje' => 'Se requieren 3 capturas.'], 422);
        }
        foreach ($descriptores as $d) {
            if (!is_array($d) || count($d) !== 128) {
                rrhh_json(['ok' => false, 'mensaje' => 'Una captura no es válida.'], 422);
            }
        }

        $json = json_encode($descriptores, JSON_UNESCAPED_SLASHES);
        $pdo  = rrhh_db();

        $st = $pdo->prepare("SELECT id FROM rrhh_rostros WHERE usuario_id = ? AND activo = 1 LIMIT 1");
        $st->execute([$usuarioId]);
        $existente = $st->fetchColumn();

        if ($existente) {
            $pdo->prepare("UPDATE rrhh_rostros SET descriptor_json = ?, capturas = 3, fecha_actualizacion = NOW() WHERE id = ?")
                ->execute([$json, (int)$existente]);
            $id  = (int)$existente;
            $msg = 'Rostro actualizado.';
        } else {
            $pdo->prepare("INSERT INTO rrhh_rostros (usuario_id, descriptor_json, capturas, activo) VALUES (?, ?, 3, 1)")
                ->execute([$usuarioId, $json]);
            $id  = (int)$pdo->lastInsertId();
            $msg = 'Rostro enrolado.';
        }

        rrhh_json(['ok' => true, 'id' => $id, 'mensaje' => $msg]);
    }

    // ─── Desactivar (solo roles NO ejecutivos) ───
    if ($accion === 'desactivar') {
        if ($esEjecutivo) {
            rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso.'], 403);
        }
        $id = (int)($in['id'] ?? 0);
        if ($id <= 0) rrhh_json(['ok' => false, 'mensaje' => 'ID inválido.'], 422);
        rrhh_db()->prepare("UPDATE rrhh_rostros SET activo = 0, fecha_actualizacion = NOW() WHERE id = ?")
            ->execute([$id]);
        rrhh_json(['ok' => true, 'mensaje' => 'Enrolamiento desactivado.']);
    }

    rrhh_json(['ok' => false, 'mensaje' => 'Acción no válida.'], 404);
}

/* ═══════════════════════════════════════════════════════
   DATOS PARA LA VISTA
   ═══════════════════════════════════════════════════════ */

$enrolados = [];
if (!$esEjecutivo) {
    try {
        $st = rrhh_db()->query("
            SELECT r.id, r.usuario_id, r.capturas, r.fecha_enrolamiento,
                   u.cedula, u.nombre, u.apellido
            FROM rrhh_rostros r
            INNER JOIN usuarios_sistema u ON u.id_usuario = r.usuario_id
            WHERE r.activo = 1
            ORDER BY r.fecha_enrolamiento DESC
        ");
        $enrolados = $st->fetchAll();
    } catch (Throwable $e) { $enrolados = []; }
}

rrhh_header('Enrolamiento Facial', 'Registre el rostro del usuario para identificación en asistencia.', 'fa-user-check');
?>

<style>
.ef-layout { display: grid; grid-template-columns: 1.05fr .95fr; gap: 18px; }
@media (max-width: 900px) { .ef-layout { grid-template-columns: 1fr; } }
.ef-step { padding: 9px 10px; margin: 7px 0; background: #f4f7fa; border-radius: 7px;
           border: 1px solid transparent; font-size: 11px; color: #465d73; }
.ef-step.active { border-color: #a9cce9; background: #f8fbfe; }
.ef-step.ok     { background: #edf7f0; border-color: #c8e0d2; }
.ef-status { font-size: 11px; color: #6c7c8d; margin-top: 6px; text-align: center; }
.ef-person { padding: 10px 12px; border: 1px solid #dfe5ea; border-radius: 7px;
             background: #fbfcfd; margin-top: 10px; }
.ef-person strong { display: block; color: #465d73; font-size: 12.5px; }
.ef-person span   { display: block; color: #7b8895; font-size: 11px; margin-top: 2px; }
.ef-person.error  { background: #fff1f0; border-color: #efcbc7; color: #a64d55; }
.ef-person.ok     { background: #edf7f0; border-color: #c8e0d2; }
</style>

<div class="ef-layout">
    <div class="ui-card">
        <div class="rrhh-camera-box">
            <video id="video" autoplay muted playsinline></video>
            <div class="rrhh-overlay">
                <svg viewBox="0 0 400 300" preserveAspectRatio="none">
                    <ellipse class="rrhh-face-guide" cx="200" cy="148" rx="92" ry="118"></ellipse>
                    <ellipse class="rrhh-eye-guide" cx="165" cy="125" rx="18" ry="7"></ellipse>
                    <ellipse class="rrhh-eye-guide" cx="235" cy="125" rx="18" ry="7"></ellipse>
                    <circle class="rrhh-ring-bg" cx="200" cy="150" r="132"></circle>
                    <circle id="ring" class="rrhh-ring" cx="200" cy="150" r="132"
                            stroke-dasharray="829" stroke-dashoffset="829"></circle>
                </svg>
                <div id="pct" class="rrhh-face-pct">0%</div>
                <div id="chip" class="rrhh-face-chip">Inicializando...</div>
            </div>
        </div>
        <div id="status" class="ef-status">Preparando reconocimiento facial...</div>
    </div>

    <div class="ui-card">
        <label style="display:block;font-size:11px;color:#7b8895;margin-bottom:4px">Cédula</label>
        <div style="display:flex;gap:6px">
            <input id="cedula" class="ui-input" type="text" inputmode="numeric" autocomplete="off"
                   placeholder="Ingrese la cédula" style="flex:1">
            <button id="btnValidar" type="button" class="ui-btn secondary">
                <i class="fas fa-magnifying-glass"></i> Validar
            </button>
        </div>
        <input id="usuarioId" type="hidden" value="">
        <div id="usuarioBox" class="ef-person">Ingrese la cédula y presione Validar.</div>

        <p style="font-size:11px;color:#7b8895;margin:14px 0 4px">
            Cada posición se captura por separado. Complete el círculo antes de continuar.
        </p>
        <div id="s1" class="ef-step active"><b>1. Frente</b> — mire directamente a la cámara.</div>
        <div id="s2" class="ef-step"><b>2. Su izquierda</b> — gire apenas hacia su izquierda.</div>
        <div id="s3" class="ef-step"><b>3. Su derecha</b> — gire apenas hacia su derecha.</div>

        <div style="display:flex;gap:6px;margin-top:12px;flex-wrap:wrap">
            <button id="btnAccion" class="ui-btn primary" disabled>
                <i class="fas fa-play"></i> Iniciar · Frente
            </button>
            <button id="btnGuardar" class="ui-btn primary" disabled>
                <i class="fas fa-save"></i> Guardar rostro
            </button>
            <button id="btnReiniciar" class="ui-btn secondary">
                <i class="fas fa-rotate-left"></i> Reiniciar
            </button>
        </div>
        <div id="msg" class="rrhh-msg">Inicializando reconocimiento facial...</div>
    </div>
</div>

<?php if ($enrolados): ?>
<div class="ui-card" style="margin-top:16px">
    <h2 style="margin:0 0 10px;font-size:14px;color:#294c72">Personas enroladas</h2>
    <div style="overflow-x:auto">
        <table class="ui-table">
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th style="text-align:center">Capturas</th>
                    <th>Fecha</th>
                    <th style="text-align:center"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enrolados as $r): ?>
                    <tr>
                        <td><?= h($r['cedula']) ?></td>
                        <td><?= h(trim($r['nombre'] . ' ' . $r['apellido'])) ?></td>
                        <td style="text-align:center"><?= (int)$r['capturas'] ?></td>
                        <td><?= h($r['fecha_enrolamiento']) ?></td>
                        <td style="text-align:center">
                            <button type="button" class="ui-btn icon danger btnDesactivar"
                                    data-id="<?= (int)$r['id'] ?>"
                                    data-nombre="<?= h(trim($r['nombre'] . ' ' . $r['apellido'])) ?>"
                                    title="Desactivar enrolamiento">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
const SELF = window.location.pathname;
const FACEAPI_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.13/dist/face-api.js';
const MODEL_URL   = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.13/model';
const $ = id => document.getElementById(id);
const CIRC = 829;

let listo = false, escaneando = false, etapa = 0, progreso = 0, descriptores = [];
let loopId = 0, ultimoFrame = 0;

function info(t){ $('msg').classList.remove('error'); $('msg').textContent = t; }
function error(t){ $('msg').classList.add('error'); $('msg').textContent = t; }

async function jsonSeguro(r){
    const t = await r.text();
    if (!t.trim()) throw new Error('Respuesta vacía.');
    let j;
    try { j = JSON.parse(t); }
    catch (e) { throw new Error('Respuesta no JSON: ' + t.slice(0, 180)); }
    if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error del servidor.');
    return j;
}

function resetUsuario(){
    $('usuarioId').value = '';
    const b = $('usuarioBox');
    b.className = 'ef-person';
    b.textContent = 'Ingrese la cédula y presione Validar.';
    if (listo) $('btnAccion').disabled = true;
}

async function validarUsuario(){
    const ced = $('cedula').value.trim();
    $('usuarioId').value = '';

    if (!ced) {
        const b = $('usuarioBox');
        b.className = 'ef-person error';
        b.textContent = 'Ingrese la cédula.';
        $('btnAccion').disabled = true;
        return;
    }

    const btn = $('btnValidar');
    btn.disabled = true;
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    try {
        const j = await jsonSeguro(await fetch(SELF + '?ajax=1&accion=buscar_usuario', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ cedula: ced })
        }));

        const u = j.usuario || {};
        $('usuarioId').value = String(u.id || '');

        const b = $('usuarioBox');
        b.className = 'ef-person ' + (u.activo ? 'ok' : 'error');
        b.innerHTML = '<strong>' + (u.nombre || 'Usuario') + '</strong>'
                    + '<span>' + (u.cedula || '') + ' · ' + (u.activo ? 'activo' : 'inactivo')
                    + (u.ya_enrolado ? ' · ya tiene rostro enrolado' : '')
                    + '</span>';

        $('btnAccion').disabled = !listo;
        info(u.ya_enrolado
            ? 'Usuario validado. Ya tenía rostro — se sobrescribirá.'
            : 'Usuario validado. Puede enrolar el rostro.');
    } catch (e) {
        const b = $('usuarioBox');
        b.className = 'ef-person error';
        b.textContent = e.message;
        $('btnAccion').disabled = true;
    } finally {
        btn.disabled = false;
        btn.innerHTML = orig;
    }
}

$('btnValidar').addEventListener('click', validarUsuario);
$('cedula').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); validarUsuario(); }
});
$('cedula').addEventListener('input', resetUsuario);

function setProgress(v){
    progreso = Math.max(0, Math.min(100, v));
    $('ring').style.strokeDashoffset = CIRC - (CIRC * progreso / 100);
    $('pct').textContent = progreso >= 100 ? '✓' : Math.round(progreso) + '%';
}

function cargarScript(url){
    return new Promise((ok, no) => {
        const s = document.createElement('script');
        s.src = url;
        s.onload = ok;
        s.onerror = () => no(new Error('No se pudo cargar la librería facial.'));
        document.head.appendChild(s);
    });
}

async function abrirCamara(){
    const s = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: {ideal: 960}, height: {ideal: 720} },
        audio: false
    });
    $('video').srcObject = s;
    await $('video').play();
}

async function detectar(){
    return faceapi.detectSingleFace($('video'),
        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: .30 }))
        .withFaceLandmarks().withFaceDescriptor();
}

function evaluar(r){
    if (!r) return { ok: false, msg: 'Coloque su rostro en el óvalo.' };
    const b = r.detection.box;
    const vw = $('video').videoWidth || 640, vh = $('video').videoHeight || 480;
    const cx = (b.x + b.width/2) / vw;
    const cy = (b.y + b.height/2) / vh;
    const size = b.height / vh;

    if (size < .27) return { ok: false, msg: 'Acérquese un poco.' };
    if (size > .84) return { ok: false, msg: 'Aléjese un poco.' };
    if (Math.abs(cx - .5) > .20) return { ok: false, msg: 'Centre su rostro.' };
    if (Math.abs(cy - .49) > .23) return { ok: false, msg: 'Alinee los ojos.' };
    return { ok: true, msg: 'Perfecto. Mantenga la posición.' };
}

function pasos(){
    for (let i = 0; i < 3; i++){
        const e = $('s' + (i + 1));
        e.classList.toggle('active', i === etapa && etapa < 3);
        e.classList.toggle('ok', i < descriptores.length);
    }
}

function textoBoton(){
    $('btnAccion').innerHTML = etapa === 0
        ? '<i class="fas fa-play"></i> Iniciar · Frente'
        : etapa === 1
            ? '<i class="fas fa-play"></i> Continuar · Su izquierda'
            : etapa === 2
                ? '<i class="fas fa-play"></i> Continuar · Su derecha'
                : '<i class="fas fa-check"></i> Lecturas completas';
}

async function loop(ts){
    if (!escaneando) return;
    if (ts - ultimoFrame < 150) { loopId = requestAnimationFrame(loop); return; }
    ultimoFrame = ts;

    try {
        const r = await detectar();
        const v = evaluar(r);
        $('chip').textContent = v.msg;

        if (v.ok) {
            setProgress(progreso + 12);
            if (progreso >= 100) {
                escaneando = false;
                descriptores[etapa] = Array.from(r.descriptor);
                etapa++;
                setProgress(100);
                pasos();
                textoBoton();

                if (etapa >= 3) {
                    $('btnAccion').disabled = true;
                    $('btnGuardar').disabled = false;
                    info('Tres capturas listas. Guarde el rostro.');
                } else {
                    $('btnAccion').disabled = false;
                    info(etapa === 1
                        ? 'Frente listo. Gire a su izquierda.'
                        : 'Izquierda lista. Gire a su derecha.');
                }
                return;
            }
        } else {
            setProgress(Math.max(0, progreso - 12));
        }
    } catch (e) {
        setProgress(Math.max(0, progreso - 12));
        $('chip').textContent = 'Buscando rostro...';
    }
    loopId = requestAnimationFrame(loop);
}

$('btnAccion').onclick = () => {
    if (!$('usuarioId').value) { error('Valide la cédula primero.'); return; }

    setProgress(0);
    $('btnAccion').disabled = true;
    $('chip').textContent = etapa === 0 ? 'Mire de frente'
                          : etapa === 1 ? 'Gire hacia SU izquierda'
                          : 'Gire hacia SU derecha';
    escaneando = true;
    loopId = requestAnimationFrame(loop);
};

$('btnReiniciar').onclick = () => {
    escaneando = false;
    etapa = 0;
    descriptores = [];
    setProgress(0);
    pasos();
    textoBoton();
    $('btnGuardar').disabled = true;
    $('btnAccion').disabled = !listo || !$('usuarioId').value;
    $('chip').textContent = listo ? 'Listo para iniciar' : 'Inicializando...';
};

$('btnGuardar').onclick = async () => {
    try {
        const j = await jsonSeguro(await fetch(SELF + '?ajax=1&accion=guardar', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                usuario_id: Number($('usuarioId').value),
                descriptores
            })
        }));
        info(j.mensaje);
        setTimeout(() => location.reload(), 900);
    } catch (e) { error(e.message); }
};

document.querySelectorAll('.btnDesactivar').forEach(b => b.onclick = async () => {
    const nombre = b.dataset.nombre || 'esta persona';
    if (!confirm('¿Desactivar el enrolamiento de ' + nombre + '?')) return;
    try {
        await jsonSeguro(await fetch(SELF + '?ajax=1&accion=desactivar', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ id: Number(b.dataset.id) })
        }));
        location.reload();
    } catch (e) { error(e.message); }
});

(async () => {
    try {
        $('status').textContent = '1/3 · Librería facial...';
        await cargarScript(FACEAPI_URL);

        $('status').textContent = '2/3 · Modelos...';
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
            faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
            faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
        ]);

        $('status').textContent = '3/3 · Cámara...';
        await abrirCamara();

        listo = true;
        $('status').textContent = 'Reconocimiento facial listo.';
        $('chip').textContent = 'Listo para iniciar';
        $('btnAccion').disabled = !$('usuarioId').value;
        textoBoton();
        info('Ingrese la cédula, valide el usuario y comience.');
    } catch (e) {
        $('status').textContent = 'Reconocimiento no disponible.';
        error(e.message);
    }
})();
</script>

<?php rrhh_footer(); ?>