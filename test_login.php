<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Test de Login</h2>";

// ═══════════════════════════════════════════════════════
// 1. CONEXIÓN
// ═══════════════════════════════════════════════════════
echo "<b>Paso 1:</b> Conectando a la BD...<br>";
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
        "cobrosec_admin",
        "Cobros*001",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "&nbsp;&nbsp;✅ Conexión OK<br><br>";
} catch (Throwable $e) {
    echo "&nbsp;&nbsp;❌ Error: " . $e->getMessage() . "<br>";
    exit;
}

// ═══════════════════════════════════════════════════════
// 2. LEER USUARIO
// ═══════════════════════════════════════════════════════
$test_user = 'mgomez';
echo "<b>Paso 2:</b> Buscando usuario <code>" . $test_user . "</code>...<br>";

$st = $pdo->prepare("SELECT * FROM usuarios_sistema WHERE usuario = ? LIMIT 1");
$st->execute([$test_user]);
$u = $st->fetch(PDO::FETCH_ASSOC);

if (!$u) {
    echo "&nbsp;&nbsp;❌ NO se encontró el usuario<br>";
    exit;
}

echo "&nbsp;&nbsp;✅ Usuario encontrado:<br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;id_usuario: " . $u['id_usuario'] . "<br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;usuario: " . htmlspecialchars($u['usuario']) . "<br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;estado: " . $u['estado'] . "<br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;hash: " . substr($u['password_hash'], 0, 30) . "...<br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;largo hash: " . strlen($u['password_hash']) . "<br><br>";

// ═══════════════════════════════════════════════════════
// 3. PROBAR password_verify
// ═══════════════════════════════════════════════════════
echo "<b>Paso 3:</b> Probando contraseñas comunes...<br>";

$passwords_test = ['test1234', 'admin123', 'cobrosec2026', 'password', 'mgomez', '123456'];
$encontrada = null;

foreach ($passwords_test as $p) {
    if (password_verify($p, $u['password_hash'])) {
        echo "&nbsp;&nbsp;✅ ¡ENCONTRADA! La contraseña es: <b>" . $p . "</b><br>";
        $encontrada = $p;
        break;
    }
}

if (!$encontrada) {
    echo "&nbsp;&nbsp;⚠️ Ninguna contraseña común coincide.<br>";
    echo "&nbsp;&nbsp;→ Resetea la contraseña desde el CRUD (botón 🔑) y usa 'test1234'<br>";
}
echo "<br>";

// ═══════════════════════════════════════════════════════
// 4. SIMULAR HASH NUEVO
// ═══════════════════════════════════════════════════════
echo "<b>Paso 4:</b> Test de password_hash() + verify()...<br>";
$nuevo = password_hash('test1234', PASSWORD_DEFAULT);
echo "&nbsp;&nbsp;Hash generado: <code>" . substr($nuevo, 0, 40) . "...</code><br>";
echo "&nbsp;&nbsp;¿Verify OK? " . (password_verify('test1234', $nuevo) ? '✅ SÍ' : '❌ NO') . "<br><br>";

// ═══════════════════════════════════════════════════════
// 5. VERIFICAR ARCHIVO LOGIN
// ═══════════════════════════════════════════════════════
echo "<b>Paso 5:</b> Verificando login_empleados.php...<br>";
$login_path = __DIR__ . '/login_empleados.php';
if (!file_exists($login_path)) {
    echo "&nbsp;&nbsp;❌ NO existe el archivo<br>";
} else {
    $contenido = file_get_contents($login_path);
    $tiene_hardcoded = (strpos($contenido, "usuario_valido") !== false);
    $tiene_pdo = (strpos($contenido, "cobrosec_db") !== false);
    $tiene_verify = (strpos($contenido, "password_verify") !== false);
    
    echo "&nbsp;&nbsp;" . ($tiene_hardcoded ? '❌' : '✅') . " Hardcoded credentials: " . ($tiene_hardcoded ? 'SÍ (problema)' : 'no') . "<br>";
    echo "&nbsp;&nbsp;" . ($tiene_pdo ? '✅' : '❌') . " Conexión a cobrosec_db: " . ($tiene_pdo ? 'SÍ' : 'NO') . "<br>";
    echo "&nbsp;&nbsp;" . ($tiene_verify ? '✅' : '❌') . " Usa password_verify: " . ($tiene_verify ? 'SÍ' : 'NO') . "<br>";
    echo "&nbsp;&nbsp;Tamaño: " . filesize($login_path) . " bytes<br>";
    echo "&nbsp;&nbsp;Última modificación: " . date('d/m/Y H:i:s', filemtime($login_path)) . "<br>";
}

echo "<hr>";
echo "<h3>📋 Resumen</h3>";
echo "Si los pasos 1-4 están en ✅, el problema NO es la BD ni el código de login.<br>";
echo "El problema sería:<br>";
echo "- El archivo login_empleados.php NO se subió (mira Paso 5)<br>";
echo "- La sesión no persiste (mira después de intentar login)<br>";
echo "- Estás en un navegador cacheado (prueba en incógnito)<br>";