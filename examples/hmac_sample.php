<?php

require __DIR__ . '/../vendor/autoload.php';

use Ferdhika31\PhpCrispy\Hmacx;

echo "========================================\n";
echo "   go-crypsi (PHP Port) - Hmacx Core\n";
echo "========================================\n\n";

$plainData = "Rahasia Negara sangat rahasia";

echo "[2] HMAC (Hmacx)\n";
// Utilizing the key you updated
$hmacKey = "kunciRah4si4n394r4"; // minimal 32 bytes
echo "Plain data: $plainData\n";
echo "Key (length " . strlen($hmacKey) . "): $hmacKey\n\n";

$hmacMd5 = Hmacx::md5Hex($hmacKey, $plainData);
echo "HMAC-MD5   : $hmacMd5\n";

$hmacSha256 = Hmacx::sha256Hex($hmacKey, $plainData);
echo "HMAC-SHA256: $hmacSha256\n";

echo "\n========================================\n";
