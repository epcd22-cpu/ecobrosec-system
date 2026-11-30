<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

$pdo = getDB();
$accion = $_REQUEST['accion'] ?? '';

try {
    switch ($accion) {

        // ═══════ LISTAR ═══════
        case 'listar':
            $where  = [];
            $params = [];

            if (!empty($_GET['buscar'])) {
                $where[] = "(n.cedula LIKE :b OR n.nombre LIKE :b OR n.email LIKE :b OR n.telefono LIKE :b)";
                $params[':b'] = '%' . $_GET['buscar'] . '%';
            }
            if (!empty($_GET['producto'])) { $where[] = "n.producto = :p";      $params[':p'] = $_GET['producto']; }
            if (!empty($_GET['cartera']))  { $where[] = "n.tipo_cartera = :c";  $params[':c'] = $_GET['cartera']; }
            if (!empty($_GET['oficina']))  { $where[] = "n.oficina = :o";       $params[':o'] = $_GET['oficina']; }
            if (!empty($_GET['cargo']))    { $where[] = "n.cargo = :g";         $params[':g'] = $_GET['cargo']; }
            if (!empty($_GET['activo']))   { $where[] = "n.activo = :a";        $params[':a'] = ($_GET['activo'] === 'si') ? 1 : 0; }

            $sql = "SELECT n.*,
                        (SELECT COUNT(*) FROM chips c
                         WHERE c.cedula_ejecutivo COLLATE utf8mb4_general_ci
                             = n.cedula COLLATE utf8mb4_general_ci) AS total_chips,
                        (SELECT COUNT(*) FROM chips c
                         WHERE c.cedula_ejecutivo COLLATE utf8mb4_general_ci
                             = n.cedula COLLATE utf8mb4_general_ci
                           AND c.activo_equipo = 1) AS chips_activos
                    FROM nomina_trabajadores n";

            if ($where) $sql .= " WHERE " . implode(' AND ', $where);
            $sql .= " ORDER BY n.nombre ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['success' => true, 'trabajadores' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        // ═══════ CREAR / EDITAR ═══════
        case 'crear':
        case 'editar':
            $id           = $_POST['id'] ?? null;
            $cedula       = trim($_POST['cedula'] ?? '');
            $nombre       = trim($_POST['nombre'] ?? '');
            $email        = trim($_POST['email'] ?? '');
            $telefono     = trim($_POST['telefono'] ?? '');
            $producto     = trim($_POST['producto'] ?? '');
            $tipo_cartera = trim($_POST['tipo_cartera'] ?? '');
            $oficina      = trim($_POST['oficina'] ?? '');
            $cargo        = trim($_POST['cargo'] ?? '');
            $notas        = trim($_POST['notas'] ?? '');
            $activo       = isset($_POST['activo']) ? 1 : 0;

            if (!preg_match('/^\d{10}$/', $cedula)) {
                echo json_encode(['success' => false, 'error' => 'La cédula debe tener 10 dígitos']);
                exit;
            }
            if ($nombre === '') {
                echo json_encode(['success' => false, 'error' => 'El nombre es obligatorio']);
                exit;
            }

            if ($accion === 'crear') {
                $chk = $pdo->prepare("SELECT id FROM nomina_trabajadores WHERE cedula = ?");
                $chk->execute([$cedula]);
                if ($chk->fetch()) {
                    echo json_encode(['success' => false, 'error' => 'Ya existe un trabajador con esa cédula']);
                    exit;
                }
                $stmt = $pdo->prepare("INSERT INTO nomina_trabajadores
                    (cedula, nombre, email, telefono, producto, tipo_cartera, oficina, cargo, activo, notas)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$cedula, $nombre, $email, $telefono, $producto, $tipo_cartera, $oficina, $cargo, $activo, $notas]);
                echo json_encode(['success' => true, 'mensaje' => 'Trabajador creado correctamente', 'id' => $pdo->lastInsertId()]);
            } else {
                if (!$id) { echo json_encode(['success' => false, 'error' => 'ID requerido']); exit; }
                $chk = $pdo->prepare("SELECT id FROM nomina_trabajadores WHERE cedula = ? AND id != ?");
                $chk->execute([$cedula, $id]);
                if ($chk->fetch()) {
                    echo json_encode(['success' => false, 'error' => 'Otra persona ya tiene esa cédula']);
                    exit;
                }
                $stmt = $pdo->prepare("UPDATE nomina_trabajadores SET
                    cedula=?, nombre=?, email=?, telefono=?, producto=?, tipo_cartera=?,
                    oficina=?, cargo=?, activo=?, notas=?
                    WHERE id=?");
                $stmt->execute([$cedula, $nombre, $email, $telefono, $producto, $tipo_cartera, $oficina, $cargo, $activo, $notas, $id]);
                echo json_encode(['success' => true, 'mensaje' => 'Trabajador actualizado']);
            }
            break;

        // ═══════ ELIMINAR ═══════
        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!$id) { echo json_encode(['success' => false, 'error' => 'ID requerido']); exit; }
            $stmt = $pdo->prepare("DELETE FROM nomina_trabajadores WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'mensaje' => 'Trabajador eliminado']);
            break;

        // ═══════ IMPORTAR CSV ═══════
        case 'importar':
            if (empty($_FILES['archivo']['tmp_name'])) {
                echo json_encode(['success' => false, 'error' => 'No se subió archivo']);
                exit;
            }
            $fh = fopen($_FILES['archivo']['tmp_name'], 'r');
            if (!$fh) { echo json_encode(['success' => false, 'error' => 'No se pudo leer archivo']); exit; }

            $importados = 0; $errores = 0; $fila = 0;
            $pdo->beginTransaction();

            $ins = $pdo->prepare("INSERT INTO nomina_trabajadores
                (cedula, nombre, email, telefono, producto, tipo_cartera, oficina, cargo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                nombre=VALUES(nombre), email=VALUES(email), telefono=VALUES(telefono),
                producto=VALUES(producto), tipo_cartera=VALUES(tipo_cartera),
                oficina=VALUES(oficina), cargo=VALUES(cargo)");

            while (($row = fgetcsv($fh, 0, ',')) !== false) {
                $fila++;
                if ($fila === 1 && !preg_match('/^\d{10}$/', trim($row[0] ?? ''))) continue;
                if (count($row) < 2) { $errores++; continue; }

                $cedula   = trim($row[0] ?? '');
                $nombre   = trim($row[1] ?? '');
                $email    = trim($row[2] ?? '');
                $telefono = trim($row[3] ?? '');
                $producto = trim($row[4] ?? '');
                $cartera  = trim($row[5] ?? '');
                $oficina  = trim($row[6] ?? '');
                $cargo    = trim($row[7] ?? '');

                if (!preg_match('/^\d{10}$/', $cedula) || $nombre === '') { $errores++; continue; }

                try {
                    $ins->execute([$cedula, $nombre, $email, $telefono, $producto, $cartera, $oficina, $cargo]);
                    $importados++;
                } catch (Exception $e) { $errores++; }
            }
            fclose($fh);
            $pdo->commit();
            echo json_encode(['success' => true, 'importados' => $importados, 'errores' => $errores]);
            break;

        // ═══════ EXPORTAR CSV ═══════
        case 'exportar':
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=nomina_' . date('Ymd_His') . '.csv');
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['CEDULA','NOMBRE','EMAIL','TELEFONO','PRODUCTO','TIPO_CARTERA','OFICINA','CARGO','ACTIVO','NOTAS']);
            $rows = $pdo->query("SELECT cedula,nombre,email,telefono,producto,tipo_cartera,oficina,cargo,activo,notas FROM nomina_trabajadores ORDER BY nombre")->fetchAll(PDO::FETCH_NUM);
            foreach ($rows as $r) fputcsv($out, $r);
            fclose($out);
            exit;

        default:
            echo json_encode(['success' => false, 'error' => 'Acción no válida: ' . $accion]);
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}