<?php
$server = stream_socket_server("tcp://127.0.0.1:8080", $errno, $errstr);

if (!$server) {
    echo "FAILED: $errstr ($errno)";
} else {
    echo "SUCCESS: PHP can listen on port 8080.";
    fclose($server);
}
