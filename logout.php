<?php
require_once __DIR__ . '/auth.php';

encerrarSessao();
header('Location: login.php');
exit;
