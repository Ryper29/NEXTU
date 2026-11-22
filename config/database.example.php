<?php
declare(strict_types=1);

/**
 * Salin file ini menjadi config/database.local.php dan sesuaikan
 * dengan kredensial MySQL pada server lokal/hosting Anda.
 */
return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'database' => 'nextu_db',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
];
