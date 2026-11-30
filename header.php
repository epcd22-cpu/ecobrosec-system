<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDMA - Sistema de Gestión</title>
    
    <!-- ===== FONT AWESOME ===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <!-- ===== ESTILOS GENERALES REUTILIZABLES ===== -->
    <link rel="stylesheet" href="assets/css/app.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
        }
        .main-content {
            margin-left: 270px;
            transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 20px;
            min-height: 100vh;
        }
        .main-content.expandido {
            margin-left: 65px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .main-content.expandido {
                margin-left: 0;
            }
        }
    </style>
    
    <!-- ===== CSS DEL MENU ==== -->
    <link rel="stylesheet" href="assets/css/menu.css">
</head>
<body>
    <?php require_once 'menu_lateral.php'; ?>
    <div class="main-content" id="mainContent">