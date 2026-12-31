<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode([
    'servidores' => [
        ['numero' => '1', 'nome' => 'Freevis',     'dns' => 'http://desvany.online:8880'],
        ['numero' => '2', 'nome' => 'Desbrave',    'dns' => 'http://desbrave.shop'],
        ['numero' => '3', 'nome' => 'uniplay',    'dns' => 'http://desvany.site'],
        ['numero' => '4', 'nome' => 'Nano Ignite', 'dns' => 'http://nanoignite.click'],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
