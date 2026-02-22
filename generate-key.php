<?php
// Generate valid Laravel APP_KEY
$key = 'base64:' . base64_encode(random_bytes(32));

echo "✅ Valid APP_KEY generated:\n\n";
echo $key . "\n\n";
echo "📋 Copy this and paste in your .env file:\n";
echo "APP_KEY=" . $key . "\n";