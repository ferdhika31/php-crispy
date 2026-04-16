<?php

require __DIR__ . '/../vendor/autoload.php';

use Ferdhika31\PhpCrispy\Digestx;

echo "========================================\n";
echo "   go-crypsi (PHP Port) - Digestx Core\n";
echo "========================================\n\n";

$plainData = "Rahasia Negara sangat rahasia";

echo "[1] Hashing (Digestx)\n";
echo "Plain data: $plainData\n\n";

$md5Hex = Digestx::md5Hex($plainData);
echo "MD5 Hex   : $md5Hex\n";

$sha256Hex = Digestx::sha256Hex($plainData);
echo "SHA256 Hex: $sha256Hex\n";

echo "\n========================================\n";
