<?php
require_once __DIR__ .'/init/db.php';

$db = new Db();

echo $db->testConnection();
?>