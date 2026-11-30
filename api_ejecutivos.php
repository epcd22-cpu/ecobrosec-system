<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

$pdo = getDB();
$soloActivos = ($_GET['todos'] ?? '0') !== '1';

$sql = "SELECT cedula, nombre, oficina, cargo, email, telefono, activo
        FROM nomina_trabajadores";
if ($soloActivos) $sql .= " WHERE activo = 1";
$sql .= " ORDER BY nombre ASC";

$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success' => true, 'ejecutivos' => $rows]);