<?php

require __DIR__ . '/../vendor/autoload.php';

use Ferdhika31\PhpCrispy\Rsax;

echo "========================================\n";
echo "   go-crypsi (PHP Port) - Rsax Core\n";
echo "========================================\n\n";

$plainData = "Rahasia Negara sangat rahasia";

echo "[4] RSA (Rsax)\n";
echo "Generating 1024-bit RSA Key Pairs...\n";

// Generate keys
$keyPairs = Rsax::generateKeyPairs(1024);
$privateKeyStr = $keyPairs['private'];
$publicKeyStr = $keyPairs['public'];

echo "Keys generated successfully.\n";

// RSA Encryption
echo "\n--- RSA Encryption (OAEP) ---\n";
$encryptedRsa = Rsax::encryptWithOAEPSha1($publicKeyStr, $plainData);
echo "Encrypted RSA (Base64) : " . base64_encode($encryptedRsa) . "\n";

$decryptedRsa = Rsax::decryptWithOAEPSha1($privateKeyStr, $encryptedRsa);
echo "Decrypted RSA          : $decryptedRsa\n";

// RSA Signatures
echo "\n--- RSA Digital Signature (PKCS1v15) ---\n";
$signature = Rsax::signSha256($privateKeyStr, $plainData);
echo "Signature (Base64)     : " . base64_encode($signature) . "\n";

$isVerified = Rsax::verifySignSha256($publicKeyStr, $plainData, $signature);
echo "Verification Result    : " . ($isVerified ? 'VALID' : 'INVALID') . "\n";

echo "\n========================================\n";
