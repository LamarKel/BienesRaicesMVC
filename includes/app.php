<?php

require 'funciones.php';
require 'config/database.php';
require __DIR__ . '/../vendor/autoload.php';

use model\ActiveRecord;
$db = conectarDB();


ActiveRecord::setDB($db);