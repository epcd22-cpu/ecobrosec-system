<?php
// ═══════════════════════════════════════════════════════════
// CONFIGURACIÓN DE SESIÓN (8 horas)
// ═══════════════════════════════════════════════════════════
ini_set('session.gc_maxlifetime', 28800);
ini_set('session.cookie_lifetime', 28800);
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);

session_set_cookie_params([
    'lifetime' => 28800,
    'path'     => '/',
    'domain'   => '',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

// ═══════════════════════════════════════════════════════════
// FUNCIÓN: redirigir según rol
// ═══════════════════════════════════════════════════════════
if (!function_exists('login_redirect_por_rol')) {
    function login_redirect_por_rol(?string $rol = null): void {
        if ($rol === null) {
            $rol = $_SESSION['empleado_rol'] ?? 'ejecutivo';
        }
        $rol = strtolower(trim((string)$rol));
        // Normaliza espacios a guión bajo (por si el rol viene como "Jefatura General")
        $rol = str_replace(' ', '_', $rol);

        // ▼▼▼ LANDING POR ROL ▼▼▼
        $landings = [
            'administrador'            => '/rem_system/sistema-sms/index.php',
            'supervisor'               => '/rem_system/modules/RRHH1/enrolamiento_facial.php',
            'jefe_operaciones'         => '/rem_system/sistema-sms/index.php',
            'jefatura_general'         => '/rem_system/modules/RRHH1/marcaciones.php',  // ← CAMBIO
            'asistente_administrativo' => '/rem_system/modules/RRHH1/asistencia.php',
            'ejecutivo'                => '/rem_system/modules/RRHH1/asistencia.php',
        ];
        // ▲▲▲ FIN LANDING POR ROL ▲▲▲

        $destino = $landings[$rol] ?? '/rem_system/modules/RRHH1/asistencia.php';

        header('Location: ' . $destino);
        exit;
    }
}

// Si ya está logueado → redirigir según su rol
if (isset($_SESSION['empleado_logueado']) && $_SESSION['empleado_logueado'] === true) {
    login_redirect_por_rol();
}

$error = '';
$aviso_sesion = isset($_GET['err']) && $_GET['err'] === 'sesion_expirada';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula   = trim($_POST['cedula'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($cedula === '' || $password === '') {
        $error = 'Ingresa cédula y contraseña.';
    } elseif (!preg_match('/^[0-9]{6,20}$/', $cedula)) {
        $error = 'La cédula debe contener solo números (6 a 20 dígitos).';
    } else {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
                "cobrosec_admin",
                "Cobros*001",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            $st = $pdo->prepare("
                SELECT id_usuario, cedula, usuario, nombre, apellido, correo, password_hash, rol, estado
                FROM usuarios_sistema
                WHERE cedula = ?
                LIMIT 1
            ");
            $st->execute([$cedula]);
            $u = $st->fetch();

            if (!$u) {
                $error = 'Cédula o contraseña incorrectos.';
            } elseif ($u['estado'] !== 'activo') {
                $error = 'Tu cuenta está desactivada. Contacta al administrador.';
            } elseif (!password_verify($password, $u['password_hash'])) {
                $error = 'Cédula o contraseña incorrectos.';
            } else {
                // ✅ LOGIN EXITOSO
                session_regenerate_id(true);

                $_SESSION['empleado_logueado'] = true;
                $_SESSION['empleado_id']       = $u['id_usuario'];
                $_SESSION['empleado_usuario']  = $u['usuario'];
                $_SESSION['empleado_cedula']   = $u['cedula'];
                $_SESSION['empleado_nombre']   = trim($u['nombre'] . ' ' . $u['apellido']);
                $_SESSION['empleado_correo']   = $u['correo'];
                $_SESSION['empleado_rol']      = $u['rol'];

                try {
                    $pdo->prepare("UPDATE usuarios_sistema SET ultimo_acceso = NOW() WHERE id_usuario = ?")
                        ->execute([$u['id_usuario']]);
                } catch (Throwable $e) {}

                // Redirigir según rol
                login_redirect_por_rol($u['rol']);
            }
        } catch (Throwable $e) {
            $error = 'Error de conexión. Intenta de nuevo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC | Acceso seguro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --cobrosec-blue: #0D2F61;
            --cobrosec-gold: #BD8823;
            --cobrosec-sky: #EDF2F8;
            --cobrosec-slate: #637083;
            --cobrosec-ink: #17243A;
            --white: #FFFFFF;
            --line: #D9E3F0;
            --danger: #9F3E4A;
            --danger-bg: #FFF3F4;
        }
        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            margin: 0; min-height: 100vh;
            color: var(--cobrosec-ink);
            background: var(--cobrosec-sky);
            font-family: "Segoe UI", Inter, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        button, input { font: inherit; }
        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) clamp(350px, 29vw, 410px);
        }
        .brand-stage {
            position: relative; min-width: 0; min-height: 100vh;
            overflow: hidden; isolation: isolate;
            background:
                radial-gradient(circle at 66% 42%, rgba(55, 101, 157, .5), transparent 31%),
                radial-gradient(circle at 18% 86%, rgba(189, 136, 35, .13), transparent 25%),
                linear-gradient(132deg, #081F43 0%, var(--cobrosec-blue) 50%, #123B70 100%);
        }
        .brand-stage::before {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background-image:
                linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(135deg, rgba(0, 0, 0, .8), transparent 72%);
        }
        .brand-stage::after {
            content: ""; position: absolute; inset: 0; z-index: 2;
            pointer-events: none;
            background: linear-gradient(90deg, rgba(5, 24, 54, .42), transparent 35%, transparent 82%, rgba(4, 22, 47, .2));
        }
        .visual-copy {
            position: relative; z-index: 3;
            display: flex; flex-direction: column; justify-content: center;
            height: 100%;
            padding: 0 clamp(40px, 6vw, 96px);
            pointer-events: none;
        }
        .visual-copy .kicker {
            margin: 0 0 16px;
            color: rgba(237, 242, 248, .6);
            font-size: 11px; font-weight: 600;
            letter-spacing: .22em; text-transform: uppercase;
        }
        .visual-copy h1 {
            margin: 0; color: #fff;
            font-size: clamp(29px, 2.75vw, 43px);
            font-weight: 600; line-height: 1.08;
            letter-spacing: -.035em; white-space: nowrap;
        }
        .visual-copy h1 .middle-dot {
            display: inline-block; margin: 0 .16em;
            color: var(--cobrosec-gold); font-weight: 700;
            transform: translateY(-.03em);
        }
        .visual-copy p:last-child {
            margin: 17px 0 0; color: #FFFFFF;
            font-size: 13px; line-height: 1.65;
            letter-spacing: .01em; max-width: 520px;
        }
        .auth-panel {
            position: relative; z-index: 6;
            min-height: 100vh;
            display: grid; place-items: center;
            padding: 34px 35px;
            background: #fff;
            border-left: 1px solid rgba(13, 47, 97, .08);
            box-shadow: -24px 0 60px rgba(2, 20, 45, .12);
        }
        .auth-wrap { width: min(100%, 318px); }
        .login-logo { display: flex; justify-content: center; margin: 0 auto 34px; }
        .login-logo .logo-text {
            color: var(--cobrosec-blue);
            font-size: 28px; font-weight: 800;
            letter-spacing: -0.5px;
        }
        .auth-heading .system-name {
            margin: 0 0 13px; color: var(--cobrosec-gold);
            font-size: 10px; font-weight: 700;
            letter-spacing: .2em; text-transform: uppercase;
        }
        .auth-heading h2 {
            margin: 0; color: var(--cobrosec-blue);
            font-size: 27px; font-weight: 600;
            line-height: 1.15; letter-spacing: -.035em;
        }
        .auth-heading > p:last-child {
            margin: 9px 0 28px;
            color: var(--cobrosec-slate);
            font-size: 12.5px; line-height: 1.55;
        }
        .notice {
            display: flex; gap: 9px; align-items: flex-start;
            margin-bottom: 17px; padding: 10px 11px;
            color: var(--danger); background: var(--danger-bg);
            border: 1px solid #F1D7DA; border-radius: 6px;
            font-size: 11px; line-height: 1.45;
        }
        .notice i { flex: 0 0 auto; margin-top: 1px; }
        .field { margin-bottom: 16px; }
        .field label {
            display: block; margin-bottom: 7px;
            color: #30435B; font-size: 11.5px; font-weight: 600;
        }
        .control { position: relative; }
        .control > i {
            position: absolute; z-index: 1;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #7A8797; pointer-events: none;
            font-size: 14px;
        }
        .control input {
            width: 100%; height: 44px;
            padding: 0 42px 0 40px;
            color: var(--cobrosec-ink);
            background: #fff;
            border: 1px solid #C8D3E0;
            border-radius: 6px;
            outline: none; font-size: 12.5px;
            transition: border-color .16s ease, box-shadow .16s ease, background .16s ease;
        }
        .control input::placeholder { color: #929EAC; }
        .control input:hover { border-color: #9FAFBE; }
        .control input:focus {
            border-color: var(--cobrosec-blue);
            box-shadow: 0 0 0 3px rgba(13, 47, 97, .1);
            background: #fff;
        }
        .toggle-password {
            position: absolute; right: 5px; top: 50%;
            width: 34px; height: 34px;
            display: grid; place-items: center;
            transform: translateY(-50%);
            color: #748293;
            background: transparent; border: 0;
            border-radius: 5px; cursor: pointer;
        }
        .toggle-password:hover,
        .toggle-password:focus-visible {
            color: var(--cobrosec-blue);
            background: var(--cobrosec-sky);
            outline: none;
        }
        .submit {
            width: 100%; height: 45px; margin-top: 3px;
            display: flex; align-items: center; justify-content: center;
            gap: 9px; color: #fff;
            background: var(--cobrosec-blue);
            border: 1px solid var(--cobrosec-blue);
            border-radius: 6px;
            box-shadow: 0 7px 18px rgba(13, 47, 97, .16);
            cursor: pointer; font-size: 12.5px; font-weight: 650;
            transition: background .16s ease, transform .16s ease, box-shadow .16s ease;
        }
        .submit:hover {
            background: #123D75;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(13, 47, 97, .2);
        }
        .submit:active { transform: translateY(0); }
        .submit:disabled { cursor: wait; opacity: .78; transform: none; }
        .submit:focus-visible {
            outline: 3px solid rgba(189, 136, 35, .3);
            outline-offset: 3px;
        }
        .security-note {
            display: flex; align-items: center; justify-content: center;
            gap: 6px; margin: 18px 0 0;
            color: #7C8897; font-size: 9.5px;
        }
        .legal {
            position: absolute; left: 28px; right: 28px; bottom: 20px;
            margin: 0; color: #9AA4B0;
            font-size: 9px; text-align: center;
        }
        @media (max-width: 900px) {
            .login-shell { grid-template-columns: 1fr; }
            .brand-stage { display: none; }
            .auth-panel {
                padding: 30px 24px;
                background: linear-gradient(145deg, #fff, var(--cobrosec-sky));
            }
            .auth-wrap { width: min(100%, 340px); }
            .login-logo { margin-bottom: 32px; }
            .legal { position: static; margin-top: 42px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="brand-stage" aria-label="Identidad COBROSEC">
            <div class="visual-copy">
                <p class="kicker">Gestión inteligente de cartera</p>
                <h1>Escuchar<span class="middle-dot">·</span>Conectar<span class="middle-dot">·</span>Avanzar</h1>
                <p style="margin-top: 24px; font-size: 15px; letter-spacing: .02em; color: #FFFFFF;">Gestionamos más que resultados, generamos cambios.</p>
                <p style="margin-top: 24px; font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: rgba(237,242,248,.4);">COBROSEC Collector System</p>
            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-wrap">
                <div class="login-logo">
                    <div class="logo-text">COBROSEC</div>
                </div>

                <div class="auth-heading">
                    <p class="system-name">Sistema Interno</p>
                    <h2>Iniciar sesión</h2>
                    <p>Accede con tu número de cédula.</p>
                </div>

                <?php if ($aviso_sesion && !$error): ?>
                    <div class="notice" style="color:#0f6cbd;background:#eaf3fb;border-color:#c8dcef">
                        <i class="fas fa-clock"></i>
                        <span>Tu sesión expiró por inactividad. Volvé a iniciar sesión.</span>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="notice">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" id="loginForm" autocomplete="on">
                    <div class="field">
                        <label for="cedula">Cédula</label>
                        <div class="control">
                            <i class="fas fa-id-card"></i>
                            <input type="text"
                                   id="cedula"
                                   name="cedula"
                                   placeholder="Ingresa tu número de cédula"
                                   inputmode="numeric"
                                   pattern="[0-9]{6,20}"
                                   maxlength="20"
                                   autocomplete="username"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                   required autofocus>
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Contraseña</label>
                        <div class="control">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="toggle-password" aria-label="Mostrar contraseña" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="submit" id="submitButton">
                        <i class="fas fa-sign-in-alt"></i>
                        Acceder
                    </button>
                </form>

                <p class="security-note">
                    <i class="fas fa-shield-alt"></i>
                    Conexión segura · Acceso exclusivo para personal autorizado
                </p>

                <p class="legal">
                    &copy; <?= date('Y') ?> COBROSEC · Sistema Interno
                </p>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitButton');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verificando...';
        });
    </script>
</body>
</html>