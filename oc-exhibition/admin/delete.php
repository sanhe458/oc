<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
requireAdmin();

$type = $_GET['type'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$allowed = ['characters', 'worlds', 'plants', 'creatures'];
if (!in_array($type, $allowed) || $id <= 0) redirect(BASE_URL . '/admin/');

$db = getDB();
$stmt = $db->prepare("DELETE FROM `{$type}` WHERE id = ?");
$stmt->execute([$id]);

redirect(BASE_URL . '/admin/?type=' . $type);