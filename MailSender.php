<?php
// src/MailSender.php
// CLASE PARA ENVÍO MASIVO CON mail() NATIVO Y MÚLTIPLES CUENTAS

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/mail_config.php';

class MailSender {
    private $db;
    private $cuentas = [];
    private $cuenta_actual = 0;
    private $total_enviados = 0;
    private $total_errores = 0;
    private $total_invalidos = 0;
    private $inicio_tiempo;
    private $cuenta_seleccionada = null;
    private $cuenta_usada = null;
    
    public function __construct($cuenta_id = null) {
        $this->inicio_tiempo = microtime(true);
        $this->cuenta_seleccionada = $cuenta_id;
        
        try {
            $this->db = Database::getInstance();
            $this->cargarCuentas();
        } catch (Exception $e) {
            $this->cuentas = $this->obtenerCuentasPorDefecto();
        }
        
        if (empty($this->cuentas)) {
            $this->cuentas = $this->obtenerCuentasPorDefecto();
        }
    }
    
    private function obtenerCuentasPorDefecto() {
        return [[
            'id' => 1,
            'email' => SMTP_FROM_EMAIL,
            'nombre_mostrar' => SMTP_FROM_NAME,
            'password' => SMTP_PASSWORD,
            'limite_diario' => 500,
            'enviados_hoy' => 0
        ]];
    }
    
    private function cargarCuentas() {
        try {
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare("
                SELECT id, email, nombre_mostrar, password, tipo, limite_diario, enviados_hoy
                FROM cuentas_correo
                WHERE activo = 1
                ORDER BY id
            ");
            $stmt->execute();
            $cuentas = $stmt->fetchAll();
            
            if (!empty($cuentas) && $this->cuenta_seleccionada !== null) {
                $cuentas = array_filter($cuentas, function($c) {
                    return $c['id'] == $this->cuenta_seleccionada;
                });
                $cuentas = array_values($cuentas);
            }
            
            if (!empty($cuentas)) {
                $this->cuentas = $cuentas;
            } else {
                $this->cuentas = $this->obtenerCuentasPorDefecto();
            }
        } catch (Exception $e) {
            $this->cuentas = $this->obtenerCuentasPorDefecto();
        }
    }
    
    public function getCuentas() {
        return $this->cuentas;
    }
    
    public function getCuentaActual() {
        return $this->cuenta_usada;
    }
    
    private function getSiguienteCuenta() {
        if (empty($this->cuentas)) {
            throw new Exception('No hay cuentas disponibles');
        }
        $cuenta = $this->cuentas[$this->cuenta_actual % count($this->cuentas)];
        $this->cuenta_actual++;
        return $cuenta;
    }
    
    /**
     * Envía un correo sin envolver en diseño (para reportes)
     */
    public function enviarCorreoReporte($destinatario, $asunto, $mensaje_html, $cuenta = null) {
        if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
            $this->total_invalidos++;
            return ['success' => false, 'error' => 'Email inválido: ' . $destinatario];
        }
        
        if (!$cuenta) {
            $cuenta = $this->getSiguienteCuenta();
        }
        
        $this->cuenta_usada = $cuenta;
        
        return $this->enviarConMailNativo($destinatario, $asunto, $mensaje_html, $cuenta);
    }
    
    public function enviarCorreo($destinatario, $asunto, $mensaje, $cuenta = null) {
        if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
            $this->total_invalidos++;
            return ['success' => false, 'error' => 'Email inválido: ' . $destinatario];
        }
        
        if (!$cuenta) {
            $cuenta = $this->getSiguienteCuenta();
        }
        
        $this->cuenta_usada = $cuenta;
        
        // 🔧 SOLO ENVOLVER EN DISEÑO SI NO ES UN REPORTE
        // Detectamos si el mensaje ya tiene estructura de reporte (contiene <div class="container">)
        if (strpos($mensaje, '<div class="container">') !== false) {
            $mensaje_html = $mensaje;  // Ya tiene diseño, no envolver
        } else {
            $mensaje_html = $this->formatearMensajeProfesional($mensaje);
        }
        
        return $this->enviarConMailNativo($destinatario, $asunto, $mensaje_html, $cuenta);
    }
    
/**
 * 🔧 DISEÑO PROFESIONAL - CON ESPACIO MÍNIMO ENTRE HEADER Y CONTENIDO
 */
private function formatearMensajeProfesional($mensaje) {
    $contenido = nl2br($mensaje);
    $anio = date('Y');
    $logo_url = 'https://cobrosec.ec/rem_system/correo/public/img/EDMA.png';

    return '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>COBROSEC</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: "Segoe UI", Arial, Helvetica, sans-serif;
                line-height: 1.6;
                color: #1e293b;
                background: #f1f5f9;
                padding: 20px;
            }
            .container {
                max-width: 620px;
                margin: 0 auto;
                background: #ffffff;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            }

            /* HEADER - SOLO LOGO Y LÍNEA */
            .header {
                background: linear-gradient(135deg, #0ea5e9, #0284c7);
                padding: 20px 30px 10px;
                text-align: center;
            }
            .header .logo {
                max-width: 150px;
                height: auto;
                margin-bottom: 4px;
                filter: brightness(0) invert(1);
            }
            .header .linea {
                width: 60px;
                height: 2px;
                background: rgba(255,255,255,0.3);
                margin: 4px auto 0;
                border-radius: 4px;
            }

            /* CUERPO - MÍNIMO ESPACIO */
            .body-content {
                padding: 2px 32px 20px;  /* ← REDUCIDO AL MÍNIMO */
            }
            .body-content p {
                margin: 2px 0;  /* ← MÍNIMO */
                font-size: 15px;
                color: #334155;
            }
            .body-content .destacado {
                background: #f0f9ff;
                padding: 10px 16px;
                border-radius: 8px;
                border-left: 4px solid #0ea5e9;
                margin: 6px 0;
            }
            .body-content .destacado p {
                margin: 2px 0;
                color: #0c4a6e;
            }
            .body-content ul {
                list-style: none;
                padding: 0;
                margin: 4px 0;
            }
            .body-content ul li {
                padding: 2px 0 2px 24px;
                position: relative;
                font-size: 14px;
                color: #334155;
            }
            .body-content ul li::before {
                content: "▸";
                color: #0ea5e9;
                font-size: 16px;
                position: absolute;
                left: 0;
                top: 2px;
            }
            .body-content .divider {
                border: none;
                border-top: 1px solid #e2e8f0;
                margin: 8px 0;
            }
            .body-content .nota {
                font-size: 12px;
                color: #94a3b8;
                text-align: center;
                margin-top: 4px;
            }
            .body-content .nota a {
                color: #0ea5e9;
                text-decoration: none;
            }

            /* FOOTER */
            .footer {
                background: #f8fafc;
                padding: 10px 30px;
                text-align: center;
                border-top: 1px solid #e2e8f0;
            }
            .footer p {
                font-size: 11px;
                color: #94a3b8;
                margin: 1px 0;
            }
            .footer .legal {
                font-size: 10px;
                color: #cbd5e1;
                margin-top: 2px;
            }

            @media (max-width: 480px) {
                .header { padding: 15px; }
                .header .logo { max-width: 120px; }
                .body-content { padding: 2px 16px 16px; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <img src="' . $logo_url . '" alt="EDMA" class="logo">
                <div class="linea"></div>
            </div>
            <div class="body-content">
                ' . $contenido . '
                <hr class="divider">
                <div class="nota">
                    📧 <a href="mailto:soporte@cobrosec.ec">soporte@cobrosec.ec</a>
                </div>
            </div>
            <div class="footer">
                <p>&copy; ' . $anio . ' COBROSEC · Todos los derechos reservados</p>
                <p class="legal">Este mensaje es confidencial y está dirigido exclusivamente a su destinatario.</p>
            </div>
        </div>
    </body>
    </html>';
}
    
    private function enviarConMailNativo($destinatario, $asunto, $mensaje_html, $cuenta) {
        try {
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "From: " . $cuenta['email'] . "\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
            $headers .= "X-Priority: 3\r\n";
            $headers .= "Return-Path: " . $cuenta['email'] . "\r\n";
            
            if (mail($destinatario, $asunto, $mensaje_html, $headers)) {
                $this->total_enviados++;
                
                try {
                    $conn = $this->db->getConnection();
                    $stmt = $conn->prepare("
                        UPDATE cuentas_correo
                        SET enviados_hoy = enviados_hoy + 1,
                            ultimo_envio = NOW()
                        WHERE id = ?
                    ");
                    $stmt->execute([$cuenta['id']]);
                } catch (Exception $e) {}
                
                return ['success' => true, 'cuenta' => $cuenta['email']];
            } else {
                $this->total_errores++;
                return ['success' => false, 'error' => 'Error al enviar con mail() nativo', 'cuenta' => $cuenta['email']];
            }
        } catch (Exception $e) {
            $this->total_errores++;
            return ['success' => false, 'error' => $e->getMessage(), 'cuenta' => $cuenta['email']];
        }
    }
    
    public function enviarMasivo($destinatarios, $asunto, $mensaje) {
        $resultados = [];
        $total = count($destinatarios);
        $cuentas_usadas = [];
        
        $this->cuenta_actual = 0;
        
        foreach ($destinatarios as $index => $destinatario) {
            $cuenta = $this->getSiguienteCuenta();
            $resultado = $this->enviarCorreo($destinatario, $asunto, $mensaje, $cuenta);
            
            $resultados[] = [
                'destinatario' => $destinatario,
                'exitoso' => $resultado['success'],
                'error' => $resultado['success'] ? null : $resultado['error'],
                'cuenta' => $resultado['cuenta'] ?? $cuenta['email']
            ];
            
            if (!in_array($cuenta['email'], $cuentas_usadas)) {
                $cuentas_usadas[] = $cuenta['email'];
            }
            
            $pausa = rand(PAUSA_MIN, PAUSA_MAX);
            usleep($pausa * 1000);
            
            if (($index + 1) % ENVIOS_POR_LOTE == 0) {
                usleep(PAUSA_LOTE * 1000);
            }
        }
        
        return [
            'total' => $total,
            'enviados' => $this->total_enviados,
            'errores' => $this->total_errores,
            'invalidos' => $this->total_invalidos,
            'tiempo' => round(microtime(true) - $this->inicio_tiempo, 2),
            'cuentas_usadas' => $cuentas_usadas,
            'detalle' => $resultados
        ];
    }
}
?>