<?php
require_once 'config.php';
session_start();

$pdo = getDB();
$total      = $pdo->query("SELECT COUNT(*) FROM chips")->fetchColumn();
$activos    = $pdo->query("SELECT COUNT(*) FROM chips WHERE activo_equipo = 1")->fetchColumn();
$con_sms    = $pdo->query("SELECT COUNT(*) FROM chips WHERE plan_sms = 1")->fetchColumn();
$operadoras = $pdo->query("SELECT COUNT(DISTINCT operadora) FROM chips WHERE operadora != ''")->fetchColumn();

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Chips - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:900px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
        .stat-icon.blue{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.gold{background:#fdf3e3;color:#c58b1a}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-info .v{font-size:17px;font-weight:700;line-height:1;color:#173a5e;font-family:'Consolas',monospace}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-top:3px}

        .toolbar{background:#fff;border-radius:8px;padding:10px 12px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:11px;border:1px solid #e0e5e9;box-shadow:0 1px 4px rgba(48,65,82,.03)}
        .search-input{flex:1;min-width:200px;padding:7px 11px;border:1px solid #d4dde5;border-radius:7px;font-size:11px;outline:none;font-family:"Segoe UI",Arial,sans-serif;color:#405469;background:#fff;transition:all .15s}
        .search-input:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .filter-select{padding:7px 11px;border:1px solid #d4dde5;border-radius:7px;font-size:11px;outline:none;font-family:"Segoe UI",Arial,sans-serif;cursor:pointer;font-weight:600;background:#fff;color:#405469;transition:all .15s}
        .filter-select:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}

        .filtros-activos{display:flex;flex-wrap:wrap;gap:6px;align-items:center;flex:1;min-width:0}
        .filtro-chip{display:inline-flex;align-items:center;gap:5px;background:#eaf3fb;color:#0f6cbd;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:600;font-family:"Segoe UI",Arial,sans-serif;border:1px solid #cfe4f5}
        .filtro-chip i{font-size:8px;cursor:pointer;opacity:.6;transition:.15s}
        .filtro-chip i:hover{opacity:1;color:#a64d55}
        .filtros-vacio{color:#94a0af;font-size:10.5px;font-style:italic}

        .btn-filtros{background:#526b82;color:#fff;border:none;padding:7px 14px;border-radius:7px;font-size:11px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;font-family:"Segoe UI",Arial,sans-serif;transition:all .15s;position:relative}
        .btn-filtros:hover{background:#3f5568}
        .btn-filtros .filtro-badge{background:#c58b1a;color:#fff;border-radius:10px;font-size:9px;font-weight:700;min-width:16px;height:16px;display:inline-flex;align-items:center;justify-content:center;padding:0 5px;font-family:'Consolas',monospace}
        .btn-filtros .filtro-badge.hidden{display:none}

        .overlay-filtro{position:fixed;inset:0;background:rgba(31,48,64,.45);backdrop-filter:blur(2px);opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s;z-index:9998}
        .overlay-filtro.active{opacity:1;visibility:visible}
        .panel-filtro{position:fixed;top:0;right:0;width:380px;max-width:92vw;height:100vh;background:#fff;box-shadow:-8px 0 30px rgba(31,48,64,.18);display:flex;flex-direction:column;transform:translateX(100%);transition:transform .3s cubic-bezier(.4,0,.2,1);z-index:9999;border-left:1px solid #dfe5ea}
        .panel-filtro.active{transform:translateX(0)}
        .panel-filtro-header{padding:14px 20px;background:#526b82;color:#fff;display:flex;align-items:center;justify-content:space-between;border-bottom:3px solid #c58b1a}
        .panel-filtro-header h3{font-size:13px;font-weight:700;margin:0;display:flex;align-items:center;gap:8px;letter-spacing:.02em}
        .panel-filtro-header h3 i{font-size:13px;color:#f0c95b}
        .panel-filtro-header .modal-close{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.2);color:#fff;width:28px;height:28px}
        .panel-filtro-header .modal-close:hover{background:#a64d55;border-color:#a64d55;color:#fff}
        .panel-filtro-body{padding:20px;overflow-y:auto;flex:1;display:flex;flex-direction:column;gap:14px}
        .panel-filtro-body .field{margin:0}
        .panel-filtro-body .field label{display:block;font-size:9.5px;font-weight:700;color:#6b7987;text-transform:uppercase;letter-spacing:.04em;margin-bottom:6px}
        .panel-filtro-body .search-input,
        .panel-filtro-body .filter-select{width:100%;padding:9px 12px;font-size:11.5px}
        .panel-filtro-footer{padding:14px 20px;border-top:1px solid #dfe5ea;display:flex;gap:8px;justify-content:space-between;background:#f8f9fa}

        .badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:5px;font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;font-family:'Consolas',monospace}
        .badge::before{content:"";width:5px;height:5px;border-radius:50%;background:currentColor}
        .badge-green{background:#e6f4ec;color:#50715e}
        .badge-red{background:#fcf3f4;color:#a64d55}
        .badge-blue{background:#eaf3fb;color:#0f6cbd}
        .badge-gold{background:#fdf3e3;color:#c58b1a}
        .badge-amber{background:#fdf3e3;color:#c58b1a}

        .cedula-cell{font-family:'Consolas',monospace;font-weight:700;color:#465d73;font-size:11px;background:#f4f7f9;padding:2px 8px;border-radius:4px;border:1px solid #dfe5ea;display:inline-block}
        .chip-num{font-family:'Consolas',monospace;font-weight:700;color:#465d73;font-size:11px}
        .chip-codigo{font-family:'Consolas',monospace;font-weight:700;font-size:10px;background:#eef2f6;color:#465d73;padding:2px 8px;border-radius:4px;display:inline-block}

        .ejec-nomina { line-height: 1.35; }
        .ejec-nomina strong { font-size: 11.5px; display: block; color: #465d73; }
        .ejec-meta { display: flex; flex-wrap: wrap; gap: 4px 10px; margin-top: 3px; }
        .ejec-meta-item { display: inline-flex; align-items: center; gap: 4px; font-size: 9.5px; color: #6b7987; font-family: "Segoe UI", Arial, sans-serif; }
        .ejec-meta-item i { color: #94a0af; font-size: 9px; }
        .ejec-alias { font-size: 9px; color: #94a0af; font-style: italic; margin-top: 2px; }

        .sistema-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#eef2f6;color:#7b8895;border-radius:5px;font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;font-family:'Consolas',monospace}
        .sistema-badge i{font-size:9px}

        .actions{display:flex;gap:4px}
        .btn-icon{width:26px;height:26px;border-radius:6px;border:1px solid #dfe5ea;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:10px;transition:all .12s;background:#f4f7f9;color:#465d73}
        .btn-edit:hover{background:#eaf3fb;color:#0f6cbd;border-color:#0f6cbd}
        .btn-del:hover{background:#fcf3f4;color:#a64d55;border-color:#a64d55}

        .obs-cell{max-width:280px;min-width:180px}
        .obs-preview{font-size:10.5px;color:#405469;line-height:1.4;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;cursor:help;position:relative;padding:4px 8px;background:#f8f9fa;border-radius:5px;border-left:3px solid #c58b1a}
        .obs-preview:hover{background:#fdf3e3}
        .obs-empty{color:#94a0af;font-size:10px;font-style:italic}
        .obs-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;background:#fdf3e3;color:#c58b1a;border-radius:5px;font-size:9.5px;font-weight:700;cursor:help;font-family:"Segoe UI",Arial,sans-serif}
        .obs-badge i{font-size:9px}

        .modal-overlay{position:fixed;inset:0;background:rgba(31,48,64,.5);backdrop-filter:blur(3px);display:none;align-items:center;justify-content:center;z-index:9999;padding:20px}
        .modal-overlay.active{display:flex}
        .modal{background:#fff;border-radius:10px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:0 18px 50px rgba(31,48,64,.25);border:1px solid #dfe5ea}
        .modal-header{padding:14px 20px;border-bottom:1px solid #dfe5ea;display:flex;justify-content:space-between;align-items:center}
        .modal-header h3{font-size:14px;font-weight:650;color:#465d73;margin:0;display:flex;align-items:center;gap:7px}
        .modal-header h3 i{color:#526b82}
        .modal-close{width:30px;height:30px;border-radius:6px;border:1px solid #dfe5ea;background:#fff;color:#7b8895;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;transition:all .12s}
        .modal-close:hover{background:#fcf3f4;color:#a64d55;border-color:#a64d55}
        .modal-body{padding:18px 20px}
        .modal-footer{padding:12px 20px;border-top:1px solid #dfe5ea;display:flex;justify-content:flex-end;gap:8px}

        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        @media (max-width:500px){.form-grid{grid-template-columns:1fr}}
        .form-full{grid-column:1/-1}
        .field{margin-bottom:4px}
        .field label{display:block;font-size:9px;font-weight:700;color:#6b7987;text-transform:uppercase;letter-spacing:.02em;margin-bottom:4px}
        .field input,.field select,.field textarea{width:100%;padding:7px 10px;border:1px solid #d4dde5;border-radius:6px;font-size:11px;font-family:"Segoe UI",Arial,sans-serif;outline:none;color:#405469;background:#fff;transition:all .15s}
        .field input:focus,.field select:focus,.field textarea:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .field textarea{resize:vertical;min-height:80px}
        .field-check{display:flex;align-items:center;gap:7px;padding:8px 0}
        .field-check input{width:auto}
        .field-check label{margin-bottom:0;text-transform:none;font-size:11px;letter-spacing:0;color:#405469;font-weight:500}

        .empty{text-align:center;padding:40px 20px;color:#7b8895}
        .empty i{font-size:32px;color:#dfe5ea;margin-bottom:10px;display:block}

        .toasts{position:fixed;top:20px;right:20px;z-index:10000;display:flex;flex-direction:column;gap:8px}
        .toast{background:#fff;padding:11px 14px;border-radius:8px;box-shadow:0 6px 20px rgba(31,48,64,.15);display:flex;align-items:center;gap:8px;font-size:11px;font-weight:600;min-width:240px;border-left:3px solid;animation:toastIn .3s;color:#405469}
        @keyframes toastIn{from{transform:translateX(400px);opacity:0}to{transform:translateX(0);opacity:1}}
        .toast.success{border-color:#50715e;color:#50715e}
        .toast.error{border-color:#a64d55;color:#a64d55}
        .toast i{font-size:12px}

        /* ═══ Tabla con scroll y paginación ═══ */
        .tabla-contenedor{
            max-height: 480px;
            overflow-y: auto;
            overflow-x: auto;
            border-radius: 8px;
        }
        .tabla-contenedor::-webkit-scrollbar{width:10px;height:10px}
        .tabla-contenedor::-webkit-scrollbar-track{background:#f4f7f9;border-radius:8px}
        .tabla-contenedor::-webkit-scrollbar-thumb{background:#c5d0da;border-radius:8px;border:2px solid #f4f7f9}
        .tabla-contenedor::-webkit-scrollbar-thumb:hover{background:#a8b6c2}
        .tabla-contenedor table thead th{
            position: sticky;
            top: 0;
            background: #f4f7f9;
            z-index: 5;
        }

        /* ═══ Barra de paginación ═══ */
        .paginacion{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            padding:12px 16px;
            background:#f8f9fa;
            border-top:1px solid #dfe5ea;
            flex-wrap:wrap;
            font-size:11px;
            color:#6b7987;
        }
        .paginacion .info{font-weight:600}
        .paginacion .info strong{color:#465d73;font-family:'Consolas',monospace}
        .paginacion .controles{display:flex;align-items:center;gap:6px}
        .paginacion .btn-pag{
            min-width:32px;height:32px;padding:0 10px;
            border:1px solid #d4dde5;background:#fff;border-radius:6px;
            cursor:pointer;font-size:11px;font-weight:700;color:#465d73;
            font-family:'Segoe UI',Arial,sans-serif;
            transition:all .12s;
            display:inline-flex;align-items:center;justify-content:center;
        }
        .paginacion .btn-pag:hover:not(:disabled){background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
        .paginacion .btn-pag:disabled{opacity:.4;cursor:not-allowed}
        .paginacion .btn-pag.activa{background:#526b82;border-color:#526b82;color:#fff}
        .paginacion .btn-pag.activa:hover{background:#3f5568}
        .paginacion .selector-tam{display:flex;align-items:center;gap:6px}
        .paginacion .selector-tam select{
            padding:5px 8px;border:1px solid #d4dde5;border-radius:6px;
            font-size:11px;font-weight:600;color:#465d73;cursor:pointer;
            background:#fff;font-family:'Segoe UI',Arial,sans-serif;
        }
        .paginacion .selector-tam select:focus{
            outline:none;border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12);
        }
        .paginacion .puntos{color:#94a0af;padding:0 4px;user-select:none}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="toasts" id="toasts"></div>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-sim-card"></i></div>
            <div>
                <h1>Gestión de Chips</h1>
                <p>Control de ejecutivos y líneas telefónicas</p>
            </div>
            <div style="margin-left:auto;display:flex;gap:6px;flex-wrap:wrap">
                <button class="ui-btn" onclick="abrirModalImportar()">
                    <i class="fas fa-file-import"></i> Importar
                </button>
                <a href="api_chips.php?accion=exportar" class="ui-btn">
                    <i class="fas fa-file-export"></i> Exportar
                </a>
                <button class="ui-btn primary" onclick="abrirModalCrear()">
                    <i class="fas fa-plus"></i> Nuevo Chip
                </button>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon blue"><i class="fas fa-sim-card"></i></div>
                <div class="stat-info"><div class="v" id="statTotal"><?= $total ?></div><div class="l">Total Chips</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info"><div class="v" id="statActivos"><?= $activos ?></div><div class="l">Activos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon gold"><i class="fas fa-comment-sms"></i></div>
                <div class="stat-info"><div class="v" id="statSMS"><?= $con_sms ?></div><div class="l">Con SMS</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-signal"></i></div>
                <div class="stat-info"><div class="v" id="statOperadoras"><?= $operadoras ?></div><div class="l">Operadoras</div></div>
            </div>
        </div>

        <div class="toolbar">
            <div class="filtros-activos" id="filtrosActivos">
                <span class="filtros-vacio">Sin filtros aplicados</span>
            </div>
            <button class="btn-filtros" onclick="abrirPanelFiltro()">
                <i class="fas fa-filter"></i>
                <span>Filtros</span>
                <span class="filtro-badge hidden" id="filtroBadge">0</span>
            </button>
        </div>

        <div class="ui-card" style="padding:0;overflow:hidden">
            <div class="tabla-contenedor">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th style="width:110px">Número</th>
                            <th style="width:100px">Código</th>
                            <th style="width:105px">Tipo de Uso</th>
                            <th style="width:105px">Cédula</th>
                            <th style="width:220px">Ejecutivo</th>
                            <th style="width:150px">Detalle de uso</th>
                            <th style="width:95px">Operadora</th>
                            <th style="width:85px">Propietario</th>
                            <th style="width:80px">Estado</th>
                            <th style="width:140px">Planes</th>
                            <th style="width:200px">📝 Observación</th>
                            <th style="width:85px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaChips">
                        <tr><td colspan="12" style="text-align:center;padding:30px;color:#7b8895;font-size:11px">
                            <i class="fas fa-spinner fa-spin"></i> Cargando chips...
                        </td></tr>
                    </tbody>
                </table>
            </div>
            <div class="paginacion" id="paginacion" style="display:none">
                <div class="info" id="pagInfo"></div>
                <div class="controles" id="pagControles"></div>
                <div class="selector-tam">
                    <span>Mostrar:</span>
                    <select id="pagTamano" onchange="cambiarTamanoPagina(this.value)">
                        <option value="10">10</option>
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="9999">Todos</option>
                    </select>
                    <span>por página</span>
                </div>
            </div>
        </div>
    </div>

    <div class="overlay-filtro" id="overlayFiltro" onclick="cerrarPanelFiltro()"></div>

    <aside class="panel-filtro" id="panelFiltro" aria-hidden="true">
        <div class="panel-filtro-header">
            <h3><i class="fas fa-filter"></i> Filtros de búsqueda</h3>
            <button class="modal-close" onclick="cerrarPanelFiltro()" title="Cerrar (Esc)">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="panel-filtro-body">
            <div class="field">
                <label>Buscar</label>
                <input type="text" id="buscar" class="search-input"
                       placeholder="Número, código, cédula, ejecutivo, uso u observación..."
                       oninput="aplicarFiltros()">
            </div>

            <div class="field">
                <label>Ejecutivo</label>
                <select id="filtroEjecutivo" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todos los ejecutivos</option>
                </select>
            </div>

            <div class="field">
                <label>Operadora</label>
                <select id="filtroOperadora" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todas las operadoras</option>
                    <option value="CNT">CNT</option>
                    <option value="MOVISTAR">MOVISTAR</option>
                    <option value="CLARO">CLARO</option>
                    <option value="TUENTI">TUENTI</option>
                </select>
            </div>

            <div class="field">
                <label>Propietario</label>
                <select id="filtroPropietario" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="EMPRESA">Empresa</option>
                    <option value="PERSONAL">Personal</option>
                </select>
            </div>

            <div class="field">
                <label>Estado</label>
                <select id="filtroActivo" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="si">Activos</option>
                    <option value="no">Inactivos</option>
                </select>
            </div>

            <div class="field">
                <label>Plan SMS</label>
                <select id="filtroPlanSMS" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="si">Con Plan SMS</option>
                    <option value="no">Sin Plan SMS</option>
                </select>
            </div>

            <div class="field">
                <label>Tipo de uso</label>
                <select id="filtroTipoUso" class="filter-select" onchange="aplicarFiltros()">
                    <option value="">Todos</option>
                    <option value="PERSONAL">Personal</option>
                    <option value="SISTEMA">Sistema</option>
                    <option value="AUTOMATICO">Automático</option>
                </select>
            </div>
        </div>

        <div class="panel-filtro-footer">
            <button class="ui-btn" onclick="limpiarFiltros()">
                <i class="fas fa-times"></i> Limpiar
            </button>
            <button class="ui-btn primary" onclick="cerrarPanelFiltro()">
                <i class="fas fa-check"></i> Aplicar
            </button>
        </div>
    </aside>

    <div class="modal-overlay" id="modalChip">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitulo"><i class="fas fa-plus"></i> Nuevo Chip</h3>
                <button class="modal-close" onclick="cerrarModal('modalChip')"><i class="fas fa-times"></i></button>
            </div>
            <form id="formChip" onsubmit="guardarChip(event)">
                <input type="hidden" name="id" id="chipId">
                <input type="hidden" name="accion" id="chipAccion" value="crear">
                <input type="hidden" name="cedula_ejecutivo" id="chipCedulaEjec">
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Número *</label>
                            <input type="text" name="numero" id="chipNumero" required placeholder="996044281">
                        </div>
                        <div class="field">
                            <label>Código</label>
                            <input type="text" name="codigo" id="chipCodigo" placeholder="Ej: 7131F o CHIP-0001">
                        </div>

                        <div class="field form-full">
                            <label>Tipo de Uso *</label>
                            <select name="tipo_uso" id="chipTipoUso" onchange="toggleEjecutivoRequerido()">
                                <option value="PERSONAL">Personal (asignado a un ejecutivo)</option>
                                <option value="SISTEMA">Sistema (SMS/IVR masivo)</option>
                                <option value="AUTOMATICO">Automático (procesos automáticos)</option>
                            </select>
                        </div>

                        <div class="field form-full">
                            <label>Ejecutivo <small id="chipEjecutivoLabel" style="color:#94a0af;font-weight:400;text-transform:none;letter-spacing:0">(desde nómina)</small></label>
                            <div style="position:relative">
                                <input type="text" name="ejecutivo" id="chipEjecutivo"
                                       list="ejecutivos-list" placeholder="Escribí un nombre de la nómina..."
                                       oninput="validarEjecutivo()" autocomplete="off">
                                <span id="chipEjecutivoBadge"
                                      style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:13px;pointer-events:none"></span>
                            </div>
                            <datalist id="ejecutivos-list"></datalist>
                        </div>

                        <div class="field">
                            <label>&nbsp;</label>
                            <div class="field-check">
                                <input type="checkbox" name="activo_equipo" id="chipActivo" checked>
                                <label for="chipActivo">Activo en equipo</label>
                            </div>
                        </div>

                        <div class="field form-full">
                            <label>Detalle de uso</label>
                            <input type="text" name="detalle_uso" id="chipDetalle" placeholder="SMS Y NOTIFICACIONES">
                        </div>

                        <div class="field">
                            <label>Operadora</label>
                            <select name="operadora" id="chipOperadora">
                                <option value="">-- Seleccionar --</option>
                                <option value="CNT">CNT</option>
                                <option value="MOVISTAR">MOVISTAR</option>
                                <option value="CLARO">CLARO</option>
                                <option value="TUENTI">TUENTI</option>
                                <option value="OTRA">Otra</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Propietario</label>
                            <select name="propietario" id="chipPropietario">
                                <option value="EMPRESA">Empresa</option>
                                <option value="PERSONAL">Personal</option>
                            </select>
                        </div>
                        
                        <div class="field form-full">
                            <label>Categoría</label>
                            <select name="categoria" id="chipCategoria">
                                <option value="TEL_EMPRESA">Tel. Empresa</option>
                                <option value="TEL_PERSONAL">Tel. Personal</option>
                                <option value="WP_ACTIVO">WP Activo</option>
                                <option value="WP_INACTIVO">WP Inactivo</option>
                            </select>
                        </div>

                        <!-- NUEVOS CAMPOS: PLANES -->
                        <div class="field form-full" style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8f9fa; padding:10px; border-radius:6px; border:1px solid #dfe5ea; margin-bottom:8px;">
                            <!-- Plan SMS -->
                            <div>
                                <div class="field-check" style="padding-top:0">
                                    <input type="checkbox" name="plan_sms" id="chipPlanSMS" onchange="toggleCantidades()">
                                    <label for="chipPlanSMS" style="font-weight:700;color:#465d73">Tiene plan SMS</label>
                                </div>
                                <input type="number" name="cant_mensajes" id="chipCantMensajes" placeholder="SMS (0 = ilimitado)" min="0" value="0" style="margin-top:4px; display:none;">
                            </div>
                            
                            <!-- Plan Llamadas (Minutos) -->
                            <div>
                                <div class="field-check" style="padding-top:0">
                                    <input type="checkbox" name="tiene_plan_minutos" id="chipPlanMinutos" onchange="toggleCantidades()">
                                    <label for="chipPlanMinutos" style="font-weight:700;color:#465d73">Tiene plan Llamadas</label>
                                </div>
                                <input type="number" name="cant_minutos" id="chipCantMinutos" placeholder="Llamadas (0 = ilimitado)" min="0" value="0" style="margin-top:4px; display:none;">
                            </div>
                        </div>

                        <div class="field form-full">
                            <label>📝 Observación</label>
                            <textarea name="notas" id="chipNotas" placeholder="Observaciones, notas o comentarios sobre este chip..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="ui-btn" onclick="cerrarModal('modalChip')">Cancelar</button>
                    <button type="submit" class="ui-btn primary" id="btnGuardar"><i class="fas fa-save"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalImportar">
        <div class="modal" style="max-width:500px">
            <div class="modal-header">
                <h3><i class="fas fa-file-import"></i> Importar Chips desde CSV</h3>
                <button class="modal-close" onclick="cerrarModal('modalImportar')"><i class="fas fa-times"></i></button>
            </div>
            <form id="formImportar" onsubmit="importarCSV(event)">
                <div class="modal-body">
                    <div class="field">
                        <label>Archivo CSV</label>
                        <input type="file" name="archivo" accept=".csv" required>
                    </div>
                    <div style="background:#eaf3fb;border-left:3px solid #0f6cbd;padding:10px 12px;border-radius:6px;font-size:10.5px;line-height:1.6;color:#1d5079">
                        <strong style="display:block;margin-bottom:5px;font-size:9.5px;text-transform:uppercase;letter-spacing:.04em;font-weight:700">Formato esperado:</strong>
                        <code style="font-size:10px;background:#fff;padding:2px 6px;border-radius:3px;color:#1d5079;font-family:'Consolas',monospace;font-weight:600">numero,codigo,tipo_uso,ejecutivo,detalle_uso,activo_equipo,propietario,operadora,plan_sms,categoria,notas</code><br><br>
                        <strong>tipo_uso:</strong> PERSONAL · SISTEMA · AUTOMATICO<br>
                        <strong>ejecutivo:</strong> obligatorio si tipo_uso = PERSONAL<br>
                        <strong>codigo:</strong> opcional (se auto-genera si se omite)
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="ui-btn" onclick="cerrarModal('modalImportar')">Cancelar</button>
                    <button type="submit" class="ui-btn primary"><i class="fas fa-upload"></i> Importar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API = 'api_chips.php';
        const API_EJEC = 'api_ejecutivos.php';
        let chipsData = [];
        let ejecutivosData = [];
        let cedulaFiltroActual = null;

        // Paginación
        let paginaActual = 1;
        let tamanoPagina = 25;

        function abrirPanelFiltro() {
            document.getElementById('panelFiltro').classList.add('active');
            document.getElementById('overlayFiltro').classList.add('active');
            document.getElementById('panelFiltro').setAttribute('aria-hidden', 'false');
            setTimeout(() => document.getElementById('buscar').focus(), 300);
        }
        function cerrarPanelFiltro() {
            document.getElementById('panelFiltro').classList.remove('active');
            document.getElementById('overlayFiltro').classList.remove('active');
            document.getElementById('panelFiltro').setAttribute('aria-hidden', 'true');
        }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarPanelFiltro(); });

        async function cargarEjecutivos() {
            try {
                const resp = await fetch(API_EJEC);
                const data = await resp.json();
                if (data.success) {
                    ejecutivosData = data.ejecutivos;
                    const datalist = document.getElementById('ejecutivos-list');
                    datalist.innerHTML = ejecutivosData.map(e =>
                        `<option value="${escapeHtml(e.nombre)}">${escapeHtml(e.cedula)} · ${escapeHtml(e.cargo || '')}</option>`
                    ).join('');

                    const filtro = document.getElementById('filtroEjecutivo');
                    const actual = filtro.value;
                    filtro.innerHTML = '<option value="">Todos los ejecutivos</option>' +
                        ejecutivosData.map(e => `<option value="${escapeHtml(e.nombre)}">${escapeHtml(e.nombre)}</option>`).join('');
                    filtro.value = actual;
                }
            } catch (e) {
                console.error('Error cargando nómina:', e);
                toast('No se pudo cargar la nómina', 'error');
            }
        }

        function validarEjecutivo() {
            const input = document.getElementById('chipEjecutivo');
            const badge = document.getElementById('chipEjecutivoBadge');
            const valor = input.value.trim().replace(/\s+/g, ' ').toUpperCase();
            if (!valor) { badge.textContent = ''; return; }
            const match = ejecutivosData.find(e => e.nombre.trim().replace(/\s+/g, ' ').toUpperCase() === valor);
            badge.innerHTML = match
                ? '<i class="fas fa-check-circle" style="color:#50715e"></i>'
                : '<i class="fas fa-exclamation-circle" style="color:#a64d55"></i>';
        }

        function toggleEjecutivoRequerido() {
            const tipo = document.getElementById('chipTipoUso').value;
            const input = document.getElementById('chipEjecutivo');
            const label = document.getElementById('chipEjecutivoLabel');

            if (tipo === 'PERSONAL') {
                input.required = true;
                label.innerHTML = '* <small style="color:#94a0af;font-weight:400;text-transform:none;letter-spacing:0">(desde nómina)</small>';
            } else {
                input.required = false;
                label.innerHTML = '<small style="color:#94a0af;font-weight:400;text-transform:none;letter-spacing:0">(opcional para chips de sistema)</small>';
            }
        }

        function toggleCantidades() {
            const smsCheck = document.getElementById('chipPlanSMS');
            const smsInput = document.getElementById('chipCantMensajes');
            smsInput.style.display = smsCheck.checked ? 'block' : 'none';
            if (!smsCheck.checked) smsInput.value = 0;

            const minCheck = document.getElementById('chipPlanMinutos');
            const minInput = document.getElementById('chipCantMinutos');
            minInput.style.display = minCheck.checked ? 'block' : 'none';
            if (!minCheck.checked) minInput.value = 0;
        }

        async function cargarChips() {
            try {
                const params = new URLSearchParams({
                    accion: 'listar',
                    buscar: document.getElementById('buscar').value,
                    ejecutivo: document.getElementById('filtroEjecutivo').value,
                    operadora: document.getElementById('filtroOperadora').value,
                    propietario: document.getElementById('filtroPropietario').value,
                    activo: document.getElementById('filtroActivo').value,
                    plan_sms: document.getElementById('filtroPlanSMS').value,
                    tipo_uso: document.getElementById('filtroTipoUso').value
                });

                const resp = await fetch(API + '?' + params);
                const data = await resp.json();

                if (data.success) {
                    chipsData = data.chips;
                    paginaActual = 1;
                    renderTabla(data.chips);
                    actualizarBadgeFiltros();
                    actualizarFiltrosActivos();
                }
            } catch (e) {
                console.error('Error:', e);
                toast('Error al cargar chips', 'error');
            }
        }

        async function cargarChipsPorCedula(cedula) {
            try {
                const params = new URLSearchParams({ accion: 'listar', cedula: cedula });
                const resp = await fetch(API + '?' + params);
                const data = await resp.json();

                if (data.success) {
                    chipsData = data.chips;
                    paginaActual = 1;
                    renderTabla(data.chips);

                    const nombreEjec = data.chips[0]?.nombre_nomina || data.chips[0]?.ejecutivo || ('Cédula ' + cedula);
                    const cont = document.getElementById('filtrosActivos');
                    cont.innerHTML = `
                        <span class="filtro-chip" style="background:#fdf3e3;color:#c58b1a;border-color:#ecd4a1">
                            🎯 Chips de: ${escapeHtml(nombreEjec)} (${data.chips.length})
                            <i class="fas fa-times" onclick="quitarFiltroCedula()"></i>
                        </span>`;

                    cedulaFiltroActual = cedula;
                    document.getElementById('filtroBadge').textContent = '1';
                    document.getElementById('filtroBadge').classList.remove('hidden');
                }
            } catch (e) {
                console.error(e);
                toast('Error al cargar chips del ejecutivo', 'error');
            }
        }

        function quitarFiltroCedula() {
            cedulaFiltroActual = null;
            window.history.replaceState({}, '', 'chips.php');
            cargarChips();
        }

        function renderTabla(chips) {
            const tbody = document.getElementById('tablaChips');
            const paginacion = document.getElementById('paginacion');

            if (!chips || chips.length === 0) {
                tbody.innerHTML = '<tr><td colspan="12"><div class="empty"><i class="fas fa-inbox"></i><p>No hay chips que coincidan</p></div></td></tr>';
                paginacion.style.display = 'none';
                return;
            }

            const total = chips.length;
            const totalPaginas = Math.ceil(total / tamanoPagina);

            if (paginaActual > totalPaginas) paginaActual = totalPaginas;
            if (paginaActual < 1) paginaActual = 1;

            const inicio = (paginaActual - 1) * tamanoPagina;
            const fin = Math.min(inicio + tamanoPagina, total);
            const chipsPagina = chips.slice(inicio, fin);

            let html = '';
            chipsPagina.forEach(c => {
                const estadoBadge = c.activo_equipo == 1
                    ? '<span class="badge badge-green">Activo</span>'
                    : '<span class="badge badge-red">Inactivo</span>';

                const propBadge = c.propietario === 'EMPRESA'
                    ? '<span class="badge badge-blue">Empresa</span>'
                    : '<span class="badge badge-amber">Personal</span>';

                const notas = (c.notas || '').trim();
                let obsHtml = '';

                if (notas.length === 0) {
                    obsHtml = '<span class="obs-empty">Sin observación</span>';
                } else if (notas.length <= 60) {
                    obsHtml = `<div class="obs-preview" title="${escapeHtml(notas)}">${escapeHtml(notas)}</div>`;
                } else {
                    obsHtml = `<span class="obs-badge" title="${escapeHtml(notas)}">
                        <i class="fas fa-comment-dots"></i> Ver observación (${notas.length} chars)
                    </span>`;
                }

                const cedulaCell = c.cedula_ejecutivo
                    ? `<span class="cedula-cell">${escapeHtml(c.cedula_ejecutivo)}</span>`
                    : '<span class="obs-empty">—</span>';

                let ejecutivoCell;
                if (c.nombre_nomina) {
                    const meta = [];
                    if (c.cargo_nomina)   meta.push(`<span class="ejec-meta-item"><i class="fas fa-briefcase"></i>${escapeHtml(c.cargo_nomina)}</span>`);
                    if (c.oficina_nomina) meta.push(`<span class="ejec-meta-item"><i class="fas fa-building"></i>${escapeHtml(c.oficina_nomina)}</span>`);

                    ejecutivoCell = `
                        <div class="ejec-nomina">
                            <strong>${escapeHtml(c.nombre_nomina)}</strong>
                            ${meta.length ? `<div class="ejec-meta">${meta.join('')}</div>` : ''}
                        </div>`;
                } else if (c.ejecutivo) {
                    ejecutivoCell = `
                        <div class="ejec-nomina">
                            <strong>${escapeHtml(c.ejecutivo)}</strong>
                            <div class="ejec-alias" style="color:#c58b1a">⚠ Sin vincular a nómina</div>
                        </div>`;
                } else {
                    ejecutivoCell = `
                        <div class="ejec-nomina">
                            <span class="sistema-badge"><i class="fas fa-robot"></i> Sistema</span>
                            <div class="ejec-alias">Sin ejecutivo asignado</div>
                        </div>`;
                }

                const tipoUsoBadges = {
                    'PERSONAL':   '<span class="badge badge-blue">Personal</span>',
                    'SISTEMA':    '<span class="badge badge-green">Sistema</span>',
                    'AUTOMATICO': '<span class="badge badge-gold">Automático</span>'
                };
                const tipoUsoBadge = tipoUsoBadges[c.tipo_uso] || tipoUsoBadges['PERSONAL'];

                const codigoCell = c.codigo
                    ? `<span class="chip-codigo">${escapeHtml(c.codigo)}</span>`
                    : '<span class="obs-empty">—</span>';

                // Lógica para mostrar los planes (SMS / Llamadas)
                let planBadgesHtml = [];
                
                // SMS
                if (c.plan_sms == 1) {
                    const cantSms = parseInt(c.cant_mensajes) || 0;
                    const txtSms = (cantSms > 0) ? `${cantSms} SMS` : 'SMS ILIMITADO';
                    planBadgesHtml.push(`<span class="badge badge-gold" title="Plan SMS">${txtSms}</span>`);
                }
                
                // Minutos / Llamadas
                if (c.tiene_plan_minutos == 1) {
                    const cantMin = parseInt(c.cant_minutos) || 0;
                    const txtMin = (cantMin > 0) ? `${cantMin} Llamadas` : 'Llamadas ILIMITADO';
                    planBadgesHtml.push(`<span class="badge badge-green" title="Plan Llamadas">${txtMin}</span>`);
                }

                const planBadge = planBadgesHtml.length > 0 
                    ? planBadgesHtml.join('<br>') 
                    : '<span style="color:#7b8895;font-size:10px">—</span>';

                html += `
                    <tr>
                        <td class="chip-num">${escapeHtml(c.numero)}</td>
                        <td>${codigoCell}</td>
                        <td>${tipoUsoBadge}</td>
                        <td>${cedulaCell}</td>
                        <td>${ejecutivoCell}</td>
                        <td style="color:#405469;font-size:10.5px">${escapeHtml(c.detalle_uso || '—')}</td>
                        <td><span class="badge badge-blue">${escapeHtml(c.operadora || '—')}</span></td>
                        <td>${propBadge}</td>
                        <td>${estadoBadge}</td>
                        <td>${planBadge}</td>
                        <td class="obs-cell">${obsHtml}</td>
                        <td>
                            <div class="actions">
                                <button class="btn-icon btn-edit" onclick="editarChip(${c.id})" title="Editar">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button class="btn-icon btn-del" onclick="eliminarChip(${c.id})" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
            renderPaginacion(total, totalPaginas, inicio, fin);
        }

        function renderPaginacion(total, totalPaginas, inicio, fin) {
            const paginacion = document.getElementById('paginacion');
            const info = document.getElementById('pagInfo');
            const controles = document.getElementById('pagControles');

            paginacion.style.display = 'flex';

            if (tamanoPagina >= 9999 || totalPaginas <= 1) {
                info.innerHTML = `Mostrando <strong>${total}</strong> chip${total !== 1 ? 's' : ''}`;
                controles.innerHTML = '';
                return;
            }

            info.innerHTML = `Mostrando <strong>${inicio + 1}-${fin}</strong> de <strong>${total}</strong> chips`;

            let html = '';

            html += `<button class="btn-pag" onclick="irPagina(${paginaActual - 1})"
                     ${paginaActual === 1 ? 'disabled' : ''} title="Anterior">
                     <i class="fas fa-chevron-left"></i></button>`;

            const paginas = generarRangoPaginas(paginaActual, totalPaginas);
            paginas.forEach(p => {
                if (p === '...') {
                    html += '<span class="puntos">…</span>';
                } else {
                    html += `<button class="btn-pag ${p === paginaActual ? 'activa' : ''}"
                             onclick="irPagina(${p})">${p}</button>`;
                }
            });

            html += `<button class="btn-pag" onclick="irPagina(${paginaActual + 1})"
                     ${paginaActual === totalPaginas ? 'disabled' : ''} title="Siguiente">
                     <i class="fas fa-chevron-right"></i></button>`;

            controles.innerHTML = html;
        }

        function generarRangoPaginas(actual, total) {
            const delta = 2;
            const rango = [];
            const izquierda = Math.max(2, actual - delta);
            const derecha = Math.min(total - 1, actual + delta);

            rango.push(1);
            if (izquierda > 2) rango.push('...');
            for (let i = izquierda; i <= derecha; i++) rango.push(i);
            if (derecha < total - 1) rango.push('...');
            if (total > 1) rango.push(total);

            return rango;
        }

        function irPagina(n) {
            const totalPaginas = Math.ceil(chipsData.length / tamanoPagina);
            if (n < 1 || n > totalPaginas) return;
            paginaActual = n;
            renderTabla(chipsData);
            document.querySelector('.tabla-contenedor').scrollTop = 0;
        }

        function cambiarTamanoPagina(nuevoTamano) {
            tamanoPagina = parseInt(nuevoTamano);
            paginaActual = 1;
            renderTabla(chipsData);
        }

        let timeoutBuscar = null;
        function aplicarFiltros() {
            clearTimeout(timeoutBuscar);
            timeoutBuscar = setTimeout(cargarChips, 300);
        }

        function limpiarFiltros() {
            ['buscar','filtroEjecutivo','filtroOperadora','filtroPropietario','filtroActivo','filtroPlanSMS','filtroTipoUso']
                .forEach(id => document.getElementById(id).value = '');
            cargarChips();
        }

        function obtenerFiltrosActivos() {
            const filtros = [];
            const v = id => document.getElementById(id).value.trim();
            if (v('buscar'))            filtros.push({ campo: 'buscar',            label: `🔍 ${v('buscar')}` });
            if (v('filtroEjecutivo'))   filtros.push({ campo: 'filtroEjecutivo',   label: `👤 ${v('filtroEjecutivo')}` });
            if (v('filtroOperadora'))   filtros.push({ campo: 'filtroOperadora',   label: `📡 ${v('filtroOperadora')}` });
            if (v('filtroPropietario')) filtros.push({ campo: 'filtroPropietario', label: `🏢 ${v('filtroPropietario')}` });
            if (v('filtroActivo'))      filtros.push({ campo: 'filtroActivo',      label: `⚡ ${v('filtroActivo') === 'si' ? 'Activos' : 'Inactivos'}` });
            if (v('filtroPlanSMS'))     filtros.push({ campo: 'filtroPlanSMS',     label: `💬 ${v('filtroPlanSMS') === 'si' ? 'Con Plan SMS' : 'Sin Plan SMS'}` });
            if (v('filtroTipoUso'))     filtros.push({ campo: 'filtroTipoUso',     label: `🏷️ ${v('filtroTipoUso')}` });
            return filtros;
        }

        function actualizarBadgeFiltros() {
            const badge = document.getElementById('filtroBadge');
            const n = obtenerFiltrosActivos().length;
            if (n > 0) { badge.textContent = n; badge.classList.remove('hidden'); }
            else { badge.classList.add('hidden'); }
        }

        function actualizarFiltrosActivos() {
            const cont = document.getElementById('filtrosActivos');
            const filtros = obtenerFiltrosActivos();
            if (filtros.length === 0) {
                cont.innerHTML = '<span class="filtros-vacio">Sin filtros aplicados</span>';
                return;
            }
            cont.innerHTML = filtros.map(f =>
                `<span class="filtro-chip">${escapeHtml(f.label)}<i class="fas fa-times" onclick="quitarFiltro('${f.campo}')"></i></span>`
            ).join('');
        }

        function quitarFiltro(campo) {
            const el = document.getElementById(campo);
            if (el) el.value = '';
            cargarChips();
        }

        async function abrirModalCrear() {
            document.getElementById('modalTitulo').innerHTML = '<i class="fas fa-plus"></i> Nuevo Chip';
            document.getElementById('formChip').reset();
            document.getElementById('chipId').value = '';
            document.getElementById('chipAccion').value = 'crear';
            document.getElementById('chipCedulaEjec').value = '';
            document.getElementById('chipEjecutivoBadge').textContent = '';
            document.getElementById('chipActivo').checked = true;
            document.getElementById('chipTipoUso').value = 'PERSONAL';

            // Resetear campos de planes
            document.getElementById('chipPlanSMS').checked = false;
            document.getElementById('chipPlanMinutos').checked = false;
            document.getElementById('chipCantMensajes').value = 0;
            document.getElementById('chipCantMinutos').value = 0;
            toggleCantidades();

            try {
                const resp = await fetch(API + '?accion=sugerir_codigo');
                const data = await resp.json();
                if (data.success) {
                    document.getElementById('chipCodigo').value = data.codigo;
                }
            } catch (e) {
                console.error('No se pudo sugerir código', e);
            }

            toggleEjecutivoRequerido();
            document.getElementById('modalChip').classList.add('active');
        }

        function editarChip(id) {
            const chip = chipsData.find(c => c.id == id);
            if (!chip) return;

            document.getElementById('modalTitulo').innerHTML = '<i class="fas fa-pen"></i> Editar Chip';
            document.getElementById('chipId').value = chip.id;
            document.getElementById('chipAccion').value = 'editar';
            document.getElementById('chipNumero').value = chip.numero;
            document.getElementById('chipCodigo').value = chip.codigo || '';
            document.getElementById('chipTipoUso').value = chip.tipo_uso || 'PERSONAL';
            document.getElementById('chipEjecutivo').value = chip.nombre_nomina || chip.ejecutivo || '';
            document.getElementById('chipCedulaEjec').value = chip.cedula_ejecutivo || '';
            document.getElementById('chipDetalle').value = chip.detalle_uso || '';
            document.getElementById('chipOperadora').value = chip.operadora || '';
            document.getElementById('chipPropietario').value = chip.propietario || 'EMPRESA';
            document.getElementById('chipCategoria').value = chip.categoria || 'TEL_EMPRESA';
            document.getElementById('chipActivo').checked = chip.activo_equipo == 1;
            document.getElementById('chipNotas').value = chip.notas || '';

            // Cargar campos de planes
            document.getElementById('chipPlanSMS').checked = chip.plan_sms == 1;
            document.getElementById('chipCantMensajes').value = chip.cant_mensajes || 0;
            
            document.getElementById('chipPlanMinutos').checked = chip.tiene_plan_minutos == 1;
            document.getElementById('chipCantMinutos').value = chip.cant_minutos || 0;

            validarEjecutivo();
            toggleEjecutivoRequerido();
            toggleCantidades();

            document.getElementById('modalChip').classList.add('active');
        }

        async function guardarChip(e) {
            e.preventDefault();

            const tipoUso = document.getElementById('chipTipoUso').value;
            const nombreBuscado = document.getElementById('chipEjecutivo').value.trim().replace(/\s+/g, ' ').toUpperCase();

            if (tipoUso === 'PERSONAL') {
                const enNomina = ejecutivosData.find(ef => {
                    const nombreNomina = ef.nombre.trim().replace(/\s+/g, ' ').toUpperCase();
                    return nombreNomina === nombreBuscado;
                });

                if (!enNomina) {
                    toast('Los chips personales requieren un ejecutivo válido de la nómina. Verifique el nombre.', 'error');
                    document.getElementById('chipEjecutivo').focus();
                    return;
                }
                document.getElementById('chipCedulaEjec').value = enNomina.cedula;
            } else if (nombreBuscado) {
                const enNomina = ejecutivosData.find(ef => {
                    const nombreNomina = ef.nombre.trim().replace(/\s+/g, ' ').toUpperCase();
                    return nombreNomina === nombreBuscado;
                });
                
                if (!enNomina) {
                    toast('El ejecutivo escrito no existe en la nómina (podés dejarlo vacío)', 'error');
                    return;
                }
                document.getElementById('chipCedulaEjec').value = enNomina.cedula;
            } else {
                document.getElementById('chipCedulaEjec').value = '';
            }

            // Asegurar que los campos numéricos envíen 0 si están vacíos y chequeados
            if(document.getElementById('chipPlanSMS').checked && !document.getElementById('chipCantMensajes').value) {
                document.getElementById('chipCantMensajes').value = 0;
            }
            if(document.getElementById('chipPlanMinutos').checked && !document.getElementById('chipCantMinutos').value) {
                document.getElementById('chipCantMinutos').value = 0;
            }

            const btn = document.getElementById('btnGuardar');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

            try {
                const formData = new FormData(e.target);
                const resp = await fetch(API, { method: 'POST', body: formData });
                const data = await resp.json();

                if (data.success) {
                    toast(data.mensaje || 'Chip guardado correctamente', 'success');
                    cerrarModal('modalChip');
                    if (cedulaFiltroActual) {
                        cargarChipsPorCedula(cedulaFiltroActual);
                    } else {
                        cargarChips();
                    }
                } else {
                    toast(data.error || 'Error al guardar', 'error');
                }
            } catch (err) {
                toast('Error de conexión', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save"></i> Guardar';
            }
        }

        async function eliminarChip(id) {
            const chip = chipsData.find(c => c.id == id);
            if (!chip) return;
            const nombreMostrar = chip.nombre_nomina || chip.ejecutivo || chip.codigo || chip.numero;
            if (!confirm(`¿Eliminar el chip ${chip.numero} (${nombreMostrar})?`)) return;

            try {
                const formData = new FormData();
                formData.append('accion', 'eliminar');
                formData.append('id', id);
                const resp = await fetch(API, { method: 'POST', body: formData });
                const data = await resp.json();
                if (data.success) {
                    toast('Chip eliminado', 'success');
                    if (cedulaFiltroActual) {
                        cargarChipsPorCedula(cedulaFiltroActual);
                    } else {
                        cargarChips();
                    }
                }
                else toast(data.error || 'Error al eliminar', 'error');
            } catch (err) { toast('Error de conexión', 'error'); }
        }

        function abrirModalImportar() {
            document.getElementById('formImportar').reset();
            document.getElementById('modalImportar').classList.add('active');
        }

        async function importarCSV(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Importando...';
            try {
                const formData = new FormData(e.target);
                formData.append('accion', 'importar');
                const resp = await fetch(API, { method: 'POST', body: formData });
                const data = await resp.json();
                if (data.success) {
                    let msg = `✅ ${data.importados} chips importados`;
                    if (data.errores > 0) msg += ` · ${data.errores} errores`;
                    if (data.sin_nomina > 0) msg += ` · ${data.sin_nomina} sin match en nómina`;
                    toast(msg, 'success');
                    cerrarModal('modalImportar');
                    cargarChips();
                } else toast(data.error || 'Error al importar', 'error');
            } catch (err) { toast('Error de conexión', 'error'); }
            finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-upload"></i> Importar';
            }
        }

        function cerrarModal(id) { document.getElementById(id).classList.remove('active'); }

        function toast(msg, tipo = 'info') {
            const icons = { success: 'check-circle', error: 'exclamation-circle' };
            const el = document.createElement('div');
            el.className = `toast ${tipo}`;
            el.innerHTML = `<i class="fas fa-${icons[tipo] || 'info-circle'}"></i><span>${escapeHtml(msg)}</span>`;
            document.getElementById('toasts').appendChild(el);
            setTimeout(() => {
                el.style.transition = 'all 0.3s';
                el.style.transform = 'translateX(400px)';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }, 3500);
        }

        function escapeHtml(t) {
            if (t === null || t === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(t);
            return d.innerHTML;
        }

        const urlParams = new URLSearchParams(window.location.search);
        const cedulaFiltro = urlParams.get('cedula');

        if (cedulaFiltro) {
            cargarEjecutivos().then(() => {
                cargarChipsPorCedula(cedulaFiltro);
            });
        } else {
            cargarEjecutivos().then(cargarChips);
        }
    </script>
</body>
</html>