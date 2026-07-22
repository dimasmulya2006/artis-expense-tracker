<?php
$host = 'localhost';
$port = 8000;

echo "=================================================\n";
echo "  Starting ARTIS Coffee Shop Expense Tracker...\n";
echo "=================================================\n\n";
echo "✓ Server is running!\n";
echo "✓ Buka web browser Anda dan akses link berikut:\n";
echo "👉 http://$host:$port\n\n";
echo "Tekan Ctrl+C untuk menghentikan server.\n";
echo "-------------------------------------------------\n\n";

// Menjalankan PHP built-in web server
passthru("php -S $host:$port");
