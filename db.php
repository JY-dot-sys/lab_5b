<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=Lab_5b;charset=utf8mb4','root','', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function guard() { if (empty($_SESSION['matric'])) { header('Location: login.php'); exit; } }
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function csrf() { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check() { if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid request'); } }
