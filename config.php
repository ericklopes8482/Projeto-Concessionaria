<?php
//nome do arquivo config.php

define('HOST', 'localhost:3307');
define('USER','root');
define('PASS','');
define('BASE', 'concessionaria2122m');

$conn = new MySQLi(HOST,USER,PASS,BASE);