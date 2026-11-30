<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual del Sistema SMS - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --cobrosec-blue: #0D2F61;
            --cobrosec-blue-dark: #081F43;
            --cobrosec-blue-light: #123B70;
            --cobrosec-gold: #BD8823;
            --cobrosec-sky: #EDF2F8;
            --cobrosec-slate: #637083;
            --cobrosec-ink: #17243A;
            --white: #FFFFFF;
            --line: #D9E3F0;
            --danger: #9F3E4A;
            --danger-bg: #FFF3F4;
            --success: #1A7A4A;
            --success-bg: #E8F5EE;
            --warning: #B45309;
            --warning-bg: #FEF3E2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cobrosec-sky);
            color: var(--cobrosec-ink);
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }

        /* ═══════════════════════════════════════════
           SIDEBAR (ÍNDICE)
           ═══════════════════════════════════════════ */
        .manual-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 300px;
            background: var(--white);
            border-right: 1px solid var(--line);
            overflow-y: auto;
            padding: 24px 0;
            z-index: 100;
        }
        .manual-sidebar::-webkit-scrollbar { width: 4px; }
        .manual-sidebar::-webkit-scrollbar-thumb { background: var(--line); border-radius: 10px; }

        .sidebar-header {
            padding: 0 24px 20px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 16px;
        }
        .sidebar-header .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .sidebar-header .logo-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--cobrosec-blue-light), var(--cobrosec-blue-dark));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        .sidebar-header .logo-text {
            font-size: 15px;
            font-weight: 800;
            color: var(--cobrosec-blue);
            line-height: 1.1;
        }
        .sidebar-header .logo-sub {
            font-size: 10px;
            color: var(--cobrosec-slate);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }
        .sidebar-header .version {
            font-size: 11px;
            color: var(--cobrosec-slate);
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
        }

        .toc {
            list-style: none;
            padding: 0 12px;
        }
        .toc li { margin-bottom: 2px; }
        .toc a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            color: #30435B;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.15s;
        }
        .toc a:hover {
            background: var(--cobrosec-sky);
            color: var(--cobrosec-blue);
        }
        .toc a.active {
            background: var(--cobrosec-sky);
            color: var(--cobrosec-blue);
            font-weight: 700;
            border-left: 3px solid var(--cobrosec-blue);
        }
        .toc a .num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            color: var(--cobrosec-gold);
            min-width: 22px;
        }

        .sidebar-actions {
            padding: 20px 24px;
            border-top: 1px solid var(--line);
            margin-top: 20px;
        }
        .btn-print {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--cobrosec-blue-light), var(--cobrosec-blue));
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(13, 47, 97, 0.18);
        }
        .btn-print:hover {
            background: linear-gradient(135deg, var(--cobrosec-blue), var(--cobrosec-blue-dark));
            transform: translateY(-1px);
        }
        .btn-back-manual {
            display: block;
            text-align: center;
            padding: 10px;
            margin-top: 8px;
            color: var(--cobrosec-slate);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            border: 1.5px solid var(--line);
        }
        .btn-back-manual:hover {
            background: var(--cobrosec-sky);
            color: var(--cobrosec-blue);
        }

        /* ═══════════════════════════════════════════
           CONTENIDO
           ═══════════════════════════════════════════ */
        .manual-content {
            margin-left: 300px;
            padding: 40px 60px;
            max-width: 1000px;
        }

        .manual-cover {
            background: linear-gradient(135deg, var(--cobrosec-blue), var(--cobrosec-blue-dark));
            color: white;
            padding: 60px 50px;
            border-radius: 20px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        .manual-cover::before {
            content: '';
            position: absolute;
            top: -50%; right: -20%;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(189, 136, 35, 0.15), transparent 70%);
            border-radius: 50%;
        }
        .manual-cover .badge-version {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            margin-bottom: 20px;
        }
        .manual-cover h1 {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin-bottom: 12px;
            position: relative;
        }
        .manual-cover h2 {
            font-size: 20px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .manual-cover .meta {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            position: relative;
            font-size: 13px;
        }
        .manual-cover .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0.9;
        }
        .manual-cover .meta-item i { color: var(--cobrosec-gold); }

        /* ═══════════════════════════════════════════
           SECCIONES
           ═══════════════════════════════════════════ */
        .section {
            background: white;
            padding: 32px 40px;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(13, 47, 97, 0.04);
            border: 1px solid var(--line);
            margin-bottom: 24px;
            page-break-inside: avoid;
        }

        .section h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--cobrosec-blue);
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 3px solid var(--cobrosec-gold);
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.02em;
        }
        .section h2 .num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--cobrosec-blue-light), var(--cobrosec-blue-dark));
            color: white;
            border-radius: 10px;
            font-size: 16px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 800;
            flex-shrink: 0;
        }

        .section h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--cobrosec-blue);
            margin: 24px 0 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section h3 i { color: var(--cobrosec-gold); font-size: 15px; }

        .section h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--cobrosec-blue);
            margin: 18px 0 8px;
        }

        .section p {
            font-size: 14.5px;
            color: var(--cobrosec-ink);
            margin-bottom: 14px;
            line-height: 1.75;
        }

        .section ul, .section ol {
            margin: 12px 0 18px 24px;
            font-size: 14.5px;
            line-height: 1.9;
        }
        .section li { margin-bottom: 6px; }

        .section code {
            background: var(--cobrosec-sky);
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            color: var(--cobrosec-blue);
            font-weight: 600;
        }

        .section pre {
            background: var(--cobrosec-blue-dark);
            color: #e2e8f0;
            padding: 18px 20px;
            border-radius: 10px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            line-height: 1.6;
            overflow-x: auto;
            margin: 14px 0;
        }

        /* TABLAS */
        .section table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            font-size: 13.5px;
        }
        .section table th {
            background: var(--cobrosec-blue);
            color: white;
            padding: 12px 16px;
            text-align: left;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .section table th:first-child { border-top-left-radius: 10px; }
        .section table th:last-child { border-top-right-radius: 10px; }
        .section table td {
            padding: 11px 16px;
            border-bottom: 1px solid var(--line);
        }
        .section table tr:hover td { background: var(--cobrosec-sky); }

        /* CAJAS ESPECIALES */
        .info-box {
            padding: 16px 20px;
            border-radius: 10px;
            margin: 16px 0;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box i { font-size: 18px; margin-top: 2px; flex-shrink: 0; }
        .info-box.success {
            background: var(--success-bg);
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        .info-box.warning {
            background: var(--warning-bg);
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }
        .info-box.danger {
            background: var(--danger-bg);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }
        .info-box.info {
            background: var(--cobrosec-sky);
            color: var(--cobrosec-blue);
            border-left: 4px solid var(--cobrosec-blue);
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-family: 'JetBrains Mono', monospace;
        }
        .badge.blue { background: rgba(13, 47, 97, 0.1); color: var(--cobrosec-blue); }
        .badge.gold { background: rgba(189, 136, 35, 0.1); color: var(--cobrosec-gold); }
        .badge.green { background: var(--success-bg); color: var(--success); }
        .badge.red { background: var(--danger-bg); color: var(--danger); }
        .badge.amber { background: var(--warning-bg); color: var(--warning); }

        /* ═══════════════════════════════════════════
           PRINT STYLES (PDF)
           ═══════════════════════════════════════════ */
        @media print {
            @page { size: A4; margin: 15mm; }
            body { background: white; }
            .manual-sidebar, .sidebar-actions, .btn-back-manual { display: none !important; }
            .manual-content { margin-left: 0; padding: 0; max-width: 100%; }
            .manual-cover {
                background: linear-gradient(135deg, #0D2F61, #081F43) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .section {
                box-shadow: none;
                page-break-inside: avoid;
                border: 1px solid var(--line);
            }
            .section h2 { page-break-after: avoid; }
            .section table { page-break-inside: avoid; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        @media (max-width: 900px) {
            .manual-sidebar { transform: translateX(-100%); }
            .manual-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR ÍNDICE -->
    <aside class="manual-sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon"><i class="fas fa-sms"></i></div>
                <div>
                    <div class="logo-text">COBROSEC</div>
                    <div class="logo-sub">Manual SMS</div>
                </div>
            </div>
            <div class="version">Versión 2.0 · Sept 2026</div>
        </div>

        <ul class="toc">
            <li><a href="#intro" class="toc-link"><span class="num">01</span> Introducción</a></li>
            <li><a href="#acceso" class="toc-link"><span class="num">02</span> Acceso al Sistema</a></li>
            <li><a href="#panel" class="toc-link"><span class="num">03</span> Panel Principal</a></li>
            <li><a href="#envio" class="toc-link"><span class="num">04</span> Envío de Campañas</a></li>
            <li><a href="#colas" class="toc-link"><span class="num">05</span> Colas de Envío</a></li>
            <li><a href="#puertos" class="toc-link"><span class="num">06</span> Puertos GSM</a></li>
            <li><a href="#plantillas" class="toc-link"><span class="num">07</span> Plantillas</a></li>
            <li><a href="#reportes" class="toc-link"><span class="num">08</span> Reportes</a></li>
            <li><a href="#herramientas" class="toc-link"><span class="num">09</span> Herramientas</a></li>
            <li><a href="#problemas" class="toc-link"><span class="num">10</span> Solución de Problemas</a></li>
            <li><a href="#faq" class="toc-link"><span class="num">11</span> Preguntas Frecuentes</a></li>
        </ul>

        <div class="sidebar-actions">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-file-pdf"></i> Descargar PDF
            </button>
            <a href="index.php" class="btn-back-manual">
                <i class="fas fa-arrow-left"></i> Volver al Sistema
            </a>
        </div>
    </aside>

    <!-- CONTENIDO -->
    <main class="manual-content">

        <!-- PORTADA -->
        <div class="manual-cover">
            <span class="badge-version">MANUAL DE USUARIO</span>
            <h1>Sistema SMS<br>COBROSEC</h1>
            <h2>Guía completa de operación y administración</h2>
            <div class="meta">
                <div class="meta-item"><i class="fas fa-code-branch"></i> Versión 2.0</div>
                <div class="meta-item"><i class="fas fa-calendar"></i> Septiembre 2026</div>
                <div class="meta-item"><i class="fas fa-users"></i> Equipo COBROSEC</div>
            </div>
        </div>

        <!-- 01 INTRODUCCIÓN -->
        <section class="section" id="intro">
            <h2><span class="num">01</span> Introducción</h2>

            <p>El <strong>Sistema SMS de COBROSEC</strong> es una plataforma web para el envío masivo de SMS personalizados, utilizando el gateway <strong>OpenVox</strong> con túnel SSH, almacenamiento en base de datos MySQL y generación de reportes avanzados.</p>

            <h3><i class="fas fa-bolt"></i> Capacidades actuales</h3>
            <table>
                <tr><th>Métrica</th><th>Valor</th></tr>
                <tr><td>Chips activos</td><td>7</td></tr>
                <tr><td>Capacidad</td><td>~140 SMS/min (~8,400 SMS/hora)</td></tr>
                <tr><td>Operadora</td><td>MOVISTAR (en roaming)</td></tr>
                <tr><td>Base de datos</td><td>MySQL - cobrosec_sistema_mensajes</td></tr>
            </table>

            <h3><i class="fas fa-sitemap"></i> Arquitectura</h3>
            <pre>Usuario → Sistema Web → Cola → OpenVox (túnel SSH) → Chips GSM → Destinatarios
                                                          ↓
                                                   Registro en BD MySQL</pre>
        </section>

        <!-- 02 ACCESO -->
        <section class="section" id="acceso">
            <h2><span class="num">02</span> Acceso al Sistema</h2>

            <h3><i class="fas fa-link"></i> URL de acceso</h3>
            <pre>https://cobrosec.ec/rem_system/sistema-sms/</pre>

            <h3><i class="fas fa-sign-in-alt"></i> Inicio de sesión</h3>
            <ol>
                <li>Ingresar a <code>login_empleados.php</code></li>
                <li>Ingresar usuario y contraseña</li>
                <li>Una vez autenticado, ir al módulo <strong>SMS</strong> desde el dashboard</li>
            </ol>

            <div class="info-box warning">
                <i class="fas fa-exclamation-triangle"></i>
                <div><strong>Importante:</strong> Cambiar la contraseña por defecto antes de usar en producción.</div>
            </div>
        </section>

        <!-- 03 PANEL -->
        <section class="section" id="panel">
            <h2><span class="num">03</span> Panel Principal</h2>

            <p>El Panel Principal es la pantalla de inicio donde se pueden ver estadísticas del día, cargar campañas desde CSV, seleccionar plantillas y previsualizar el mensaje antes de enviar.</p>

            <h3><i class="fas fa-chart-bar"></i> Elementos principales</h3>
            <table>
                <tr><th>Elemento</th><th>Descripción</th></tr>
                <tr><td><strong>Campañas hoy</strong></td><td>Cantidad de campañas creadas hoy</td></tr>
                <tr><td><strong>SMS hoy</strong></td><td>Cantidad de SMS enviados hoy</td></tr>
                <tr><td><strong>Plantillas</strong></td><td>Total de plantillas guardadas</td></tr>
                <tr><td><strong>Chips activos</strong></td><td>Chips disponibles para envío</td></tr>
            </table>
        </section>

        <!-- 04 ENVÍO -->
        <section class="section" id="envio">
            <h2><span class="num">04</span> Envío de Campañas</h2>

            <h3><i class="fas fa-file-csv"></i> Formato del archivo CSV</h3>
            <p>El archivo debe contener <strong>3 columnas</strong>:</p>
            <pre>telefono,nombre,tel_eje
0979358368,Carlos Perez,0987654321
0987654321,Maria Jose,0987654321</pre>

            <table>
                <tr><th>Campo</th><th>Obligatorio</th><th>Descripción</th></tr>
                <tr><td><code>telefono</code></td><td>✅ Sí</td><td>Número de 10 dígitos</td></tr>
                <tr><td><code>nombre</code></td><td>❌ No</td><td>Nombre del contacto</td></tr>
                <tr><td><code>tel_eje</code></td><td>❌ No</td><td>Teléfono del ejecutivo</td></tr>
            </table>

            <h3><i class="fas fa-code"></i> Variables disponibles</h3>
            <table>
                <tr><th>Variable</th><th>Se reemplaza con</th></tr>
                <tr><td><code>{nombre}</code></td><td>Nombre del contacto</td></tr>
                <tr><td><code>{telefono}</code></td><td>Teléfono del destinatario</td></tr>
                <tr><td><code>{tel_eje}</code></td><td>Teléfono del ejecutivo</td></tr>
            </table>

            <h3><i class="fas fa-list-ol"></i> Proceso paso a paso</h3>
            <ol>
                <li>Seleccionar plantilla (opcional)</li>
                <li>Escribir el mensaje usando variables</li>
                <li>Revisar la vista previa con datos de ejemplo</li>
                <li>Subir el archivo CSV</li>
                <li>Click en "Enviar Campaña"</li>
            </ol>

            <div class="info-box success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Mensaje recomendado:</strong><br>
                    <code>{nombre}, COBROSEC le recuerda contactar a su asesor al 0987654321.</code>
                </div>
            </div>

            <div class="info-box danger">
                <i class="fas fa-times-circle"></i>
                <div>
                    <strong>Evitar palabras filtradas:</strong>
                    banco, Bco., obligación, deuda, solidario, URLs no registradas.
                </div>
            </div>
        </section>

        <!-- 05 COLAS -->
        <section class="section" id="colas">
            <h2><span class="num">05</span> Colas de Envío</h2>

            <p>El sistema de colas procesa campañas en lotes pequeños sin bloquear el navegador. Ideal para campañas grandes (100+ SMS).</p>

            <h3><i class="fas fa-toggle-on"></i> Estados de campaña</h3>
            <table>
                <tr><th>Estado</th><th>Significado</th></tr>
                <tr><td><span class="badge blue">EN COLA</span></td><td>Esperando ser iniciada</td></tr>
                <tr><td><span class="badge amber">ENVIANDO</span></td><td>Procesándose ahora</td></tr>
                <tr><td><span class="badge">PAUSADA</span></td><td>Detenida manualmente</td></tr>
                <tr><td><span class="badge green">COMPLETADA</span></td><td>Envío finalizado</td></tr>
            </table>

            <h3><i class="fas fa-play"></i> Iniciar una campaña</h3>
            <ol>
                <li>Click en el botón <strong>▶ verde</strong> o en la fila de la campaña</li>
                <li>Se expande el panel con la lista de SMS</li>
                <li>Se procesa automáticamente en lotes de 5 SMS</li>
                <li>Cada SMS muestra su estado en tiempo real</li>
            </ol>

            <h3><i class="fas fa-circle-notch"></i> Estados de cada SMS</h3>
            <ul>
                <li>⚪ <strong>Pendiente</strong> (gris)</li>
                <li>🔄 <strong>Enviando</strong> (azul, girando)</li>
                <li>✅ <strong>Enviado</strong> (verde)</li>
                <li>❌ <strong>Fallido</strong> (rojo)</li>
            </ul>
        </section>

        <!-- 06 PUERTOS -->
        <section class="section" id="puertos">
            <h2><span class="num">06</span> Administración de Puertos</h2>

            <p>Panel para escanear, seleccionar y gestionar los chips GSM del OpenVox.</p>

            <h3><i class="fas fa-info-circle"></i> Información mostrada</h3>
            <table>
                <tr><th>Columna</th><th>Ejemplo</th><th>Significado</th></tr>
                <tr><td><strong>Puerto real</strong></td><td>2.6</td><td>Puerto físico del OpenVox</td></tr>
                <tr><td><strong>API</strong></td><td>6</td><td>Número interno de la API</td></tr>
                <tr><td><strong>Estado</strong></td><td>LISTO</td><td>Disponibilidad del chip</td></tr>
            </table>

            <h3><i class="fas fa-satellite-dish"></i> Escanear puertos</h3>
            <ol>
                <li><strong>Rango</strong>: Escanea solo un rango específico (ej: 1-12)</li>
                <li><strong>Escanear todo</strong>: Escanea todos los puertos (1-64)</li>
                <li>Barra de progreso en tiempo real</li>
                <li>Los puertos se ordenan automáticamente</li>
            </ol>

            <div class="info-box info">
                <i class="fas fa-lightbulb"></i>
                <div>
                    <strong>Tip:</strong> Los puertos activos son los que el sistema usará para enviar SMS en rotación. Solo activa los chips que estén operativos.
                </div>
            </div>
        </section>

        <!-- 07 PLANTILLAS -->
        <section class="section" id="plantillas">
            <h2><span class="num">07</span> Gestor de Plantillas</h2>

            <p>Permite crear, editar, eliminar y reutilizar plantillas de mensajes.</p>

            <h3><i class="fas fa-plus-circle"></i> Crear una plantilla</h3>
            <ol>
                <li>Ingresar el <strong>nombre</strong> (ej: "Recordatorio de pago")</li>
                <li>Escribir el <strong>contenido</strong> usando variables</li>
                <li>Revisar la <strong>vista previa</strong></li>
                <li>Click en <strong>"Crear plantilla"</strong></li>
            </ol>

            <h3><i class="fas fa-text-width"></i> Contador de caracteres</h3>
            <table>
                <tr><th>Color</th><th>Rango</th><th>Significado</th></tr>
                <tr><td>🟢 Verde</td><td>≤ 140</td><td>Perfecto, 1 SMS</td></tr>
                <tr><td>🟡 Amarillo</td><td>141-160</td><td>Justo al límite</td></tr>
                <tr><td>🔴 Rojo</td><td>&gt; 160</td><td>Se divide en múltiples SMS</td></tr>
            </table>
        </section>

        <!-- 08 REPORTES -->
        <section class="section" id="reportes">
            <h2><span class="num">08</span> Reportes y Estadísticas</h2>

            <h3><i class="fas fa-filter"></i> Filtros disponibles</h3>
            <ul>
                <li><strong>Desde</strong>: Fecha inicial (opcional)</li>
                <li><strong>Hasta</strong>: Fecha final (por defecto: hoy)</li>
                <li><strong>Estado</strong>: Filtrar por estado de campaña</li>
            </ul>

            <h3><i class="fas fa-chart-pie"></i> Gráficos circulares</h3>
            <ol>
                <li><strong>Distribución de SMS</strong>: Exitosos vs Fallidos (dona)</li>
                <li><strong>Estado de Campañas</strong>: Por estado actual (pie)</li>
                <li><strong>Tasa de Éxito Global</strong>: Velocímetro (gauge)</li>
            </ol>

            <h3><i class="fas fa-trophy"></i> Top 5 campañas</h3>
            <ul>
                <li>🥇 1º lugar (dorado)</li>
                <li>🥈 2º lugar (plata)</li>
                <li>🥉 3º lugar (bronce)</li>
            </ul>

            <h3><i class="fas fa-file-download"></i> Exportar reporte</h3>
            <p>Click en <strong>"Exportar CSV"</strong> para descargar todas las campañas del rango seleccionado.</p>
        </section>

        <!-- 09 HERRAMIENTAS -->
        <section class="section" id="herramientas">
            <h2><span class="num">09</span> Herramientas de Diagnóstico</h2>

            <h3><i class="fas fa-plug"></i> Test de Túnel</h3>
            <p><code>test_tunnel.php</code> — Verifica la conexión al túnel SSH y el estado de los puertos.</p>

            <h3><i class="fas fa-flask"></i> Diagnóstico de Envío</h3>
            <p><code>diagnostico_envio.php</code> — Permite seleccionar chip específico y enviar SMS de prueba.</p>

            <h3><i class="fas fa-font"></i> Test de Plantilla</h3>
            <p><code>test_plantilla.php</code> — Analiza longitud, conversión de tildes y división de SMS.</p>

            <h3><i class="fas fa-heartbeat"></i> Verificar Sistema</h3>
            <p><code>check.php</code> — Verifica extensiones PHP, conexión BD y estado del túnel.</p>
        </section>

        <!-- 10 PROBLEMAS -->
        <section class="section" id="problemas">
            <h2><span class="num">10</span> Solución de Problemas</h2>

            <h3><i class="fas fa-times-circle" style="color: var(--danger);"></i> Los SMS no llegan</h3>
            <ul>
                <li><strong>Rate limiting:</strong> Usar números DIFERENTES en pruebas</li>
                <li><strong>Filtro por contenido:</strong> Reformular el mensaje</li>
                <li><strong>Túnel SSH caído:</strong> Verificar con <code>test_tunnel.php</code></li>
                <li><strong>Chip sin saldo:</strong> Revisar en el panel de puertos</li>
            </ul>

            <h3><i class="fas fa-plug" style="color: var(--warning);"></i> El túnel SSH se cae</h3>
            <p>Solución automática: el sistema tiene auto-reconexión cada 5 minutos.</p>
            <p><strong>Solución manual:</strong></p>
            <pre>taskkill /f /im plink.exe
& "C:\Program Files\PuTTY\plink.exe" -i "$env:USERPROFILE\.ssh\tunel_sms.ppk" -N -R 8084:192.168.20.202:80 cobrosec@23.111.178.102</pre>

            <h3><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Error "Puerto no listo"</h3>
            <ol>
                <li>Ir a <strong>Puertos</strong></li>
                <li>Escanear</li>
                <li>Desactivar los puertos caídos</li>
                <li>Activar solo los que funcionan</li>
            </ol>

            <h3><i class="fas fa-hourglass-half" style="color: var(--warning);"></i> La campaña queda atascada</h3>
            <ol>
                <li>Ir a <strong>Colas</strong></li>
                <li>Filtrar por "Ejecutando"</li>
                <li>Click en <strong>Reiniciar</strong></li>
                <li>Volver a iniciar</li>
            </ol>
        </section>

        <!-- 11 FAQ -->
        <section class="section" id="faq">
            <h2><span class="num">11</span> Preguntas Frecuentes</h2>

            <h3><i class="fas fa-question-circle"></i> ¿Cuántos SMS puedo enviar por día?</h3>
            <p>Con 7 chips activos: ~200,000 SMS/día teórico. En la práctica, depende del saldo y del rate limiting de MOVISTAR.</p>

            <h3><i class="fas fa-question-circle"></i> ¿Cuánto tarda una campaña de 1,000 SMS?</h3>
            <p>Aproximadamente 7-10 minutos con los 7 chips activos.</p>

            <h3><i class="fas fa-question-circle"></i> ¿Se pierden los SMS si cierro el navegador?</h3>
            <p><strong>No.</strong> Las campañas se guardan en la base de datos. Al volver a abrir el panel de Colas, continúan donde se quedaron.</p>

            <h3><i class="fas fa-question-circle"></i> ¿Cómo agregar más chips?</h3>
            <ol>
                <li>Insertar las SIMs en el OpenVox</li>
                <li>Ir a <strong>Puertos</strong></li>
                <li>Escanear</li>
                <li>Seleccionar los nuevos</li>
                <li>Guardar</li>
            </ol>

            <h3><i class="fas fa-question-circle"></i> ¿Puedo programar una campaña?</h3>
            <p><strong>No por ahora</strong>, pero está en el roadmap. Actualmente hay que iniciarla manualmente desde el panel de Colas.</p>
        </section>

        <!-- FOOTER -->
        <div style="text-align: center; padding: 40px 0; color: var(--cobrosec-slate); font-size: 13px;">
            <strong style="color: var(--cobrosec-blue); font-size: 15px;">COBROSEC</strong><br>
            Manual del Sistema SMS · Versión 2.0 · Septiembre 2026<br>
            <span style="font-family: 'JetBrains Mono', monospace; font-size: 11px;">© 2026 Todos los derechos reservados</span>
        </div>

    </main>

    <script>
        // Scroll spy: resaltar item activo del índice
        const sections = document.querySelectorAll('.section');
        const navLinks = document.querySelectorAll('.toc-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth scroll
        document.querySelectorAll('.toc-link').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(link.getAttribute('href'));
                if (target) {
                    window.scrollTo({ top: target.offsetTop - 20, behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>