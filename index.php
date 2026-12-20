<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode(['project' => 'pilot-b', 'php' => PHP_VERSION], JSON_THROW_ON_ERROR), PHP_EOL;
