<?php
require 'session_config.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
