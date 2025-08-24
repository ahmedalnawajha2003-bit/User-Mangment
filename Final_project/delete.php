<?php
require('../config/database.php');
require '../classes/User.php';

session_start();

$id = intval($_REQUEST['id']);

// استدعاء الحذف
User::delete($connection, $id);

?>