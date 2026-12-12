<?php
session_start();
if (!empty($_GET['_db_fresh'])) { $_SESSION = []; session_regenerate_id(true); }

// Login automático: não há mais formulário de usuário/senha.
$_SESSION['logado'] = true;
$_SESSION['usuario'] = 'admin';
header('Location: index');
exit;