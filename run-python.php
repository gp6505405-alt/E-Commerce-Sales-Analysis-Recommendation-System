<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>PHP is running</h3>";

$command = "python --version 2>&1";
$output = shell_exec($command);

echo "<pre>";
var_dump($output);
echo "</pre>";