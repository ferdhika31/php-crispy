<?php

require __DIR__ . '/../vendor/autoload.php';

use Ferdhika31\PhpCrispy\Aesx;

echo "========================================\n";
echo "   go-crypsi (PHP Port) - Aesx Core\n";
echo "========================================\n\n";

$plainData = "Rahasia Negara sangat rahasia";

echo "[3] AES Encryption (Aesx)\n";
// Utilizing the key you updated
$aesKey256 = "kunciRah4si4n394r4"; // 32 bytes for AES-256

echo "Plain data: $plainData\n";
echo "Key (length " . strlen($aesKey256) . "): $aesKey256\n";

// AES CBC
echo "\n--- AES CBC Mode ---\n";
$encryptedCbc = Aesx::encryptCBC($aesKey256, $plainData);
echo "Encrypted CBC (Hex): $encryptedCbc\n";

$decryptedCbc = Aesx::decryptCBC($aesKey256, $encryptedCbc);
echo "Decrypted CBC      : $decryptedCbc\n";

// AES CFB
echo "\n--- AES CFB Mode ---\n";
$encryptedCfb = Aesx::encryptCFB($aesKey256, $plainData);
echo "Encrypted CFB (Hex): $encryptedCfb\n";

$decryptedCfb = Aesx::decryptCFB($aesKey256, $encryptedCfb);
echo "Decrypted CFB      : $decryptedCfb\n";

// AES GCM
echo "\n--- AES GCM Mode ---\n";
$encryptedGcm = Aesx::encryptGCM($aesKey256, $plainData);
echo "Encrypted GCM (Hex): $encryptedGcm\n";

$decryptedGcm = Aesx::decryptGCM($aesKey256, $encryptedGcm);
echo "Decrypted GCM      : $decryptedGcm\n";

echo "\n========================================\n";
