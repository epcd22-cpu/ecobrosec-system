import os

RUTA_HELPER = "/home/cobrosec/public_html/rem_system/modules/ivr/_helpers_ivr.php"

if not os.path.exists(RUTA_HELPER):
    print("❌ Error: No se encontró el archivo _helpers_ivr.php")
    exit()

# Crear copia de seguridad
os.system(f"cp {RUTA_HELPER} {RUTA_HELPER}.bak")

# El nuevo código optimizado para la arquitectura Pull
nuevo_codigo = """<?php
// /rem_system/modules/ivr/_helpers_ivr.php
require_once __DIR__ . '/../../sistema-sms/config.php';

function ivr_regenerar_audio(int $id, string $texto, string $voz): array {
    // En la arquitectura Pull, cPanel NO genera el audio.
    // Solo marca el archivo como NULL. Issabel lo leerá en el próximo minuto.
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE ivr_plantillas SET archivo_wav = NULL WHERE id = ?");
    $stmt->execute([$id]);

    // Simulamos una respuesta exitosa para que la web no se congele
    return ['ok' => true, 'mensaje' => 'Solicitud enviada. El audio se generará en menos de 1 minuto.'];
}

function ivr_obtener_plantilla(int $id): ?array {
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT * FROM ivr_plantillas WHERE id = ? AND estado = 'activo'");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}
"""

with open(RUTA_HELPER, 'w', encoding='utf-8') as f:
    f.write(nuevo_codigo)

print("✅ Archivo _helpers_ivr.php corregido.")
print("👉 Ahora guardar una plantilla será instantáneo.")
