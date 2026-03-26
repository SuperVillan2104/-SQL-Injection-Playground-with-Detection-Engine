<?php
echo "\n=================================================\n";
echo "   NEURAL-PULSE // AUTOMATED DETECTOR v1.0\n";
echo "=================================================\n";

$targets = [
    "Vulnerable Target" => "http://localhost:3000/login.php",
    "Secure Target" => "http://localhost:3000/secure_login.php"
];

$payloads = ["' OR '1'='1", "admin' --"];

foreach ($targets as $name => $url) {
    echo "\n[*] Scanning $name...\n";
    
    foreach ($payloads as $payload) {
        echo "  [>] Injecting Payload: $payload\n";
        
        $data = http_build_query(['username' => $payload, 'password' => 'x']);
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => $data,
                'timeout' => 5
            ]
        ];
        $context = stream_context_create($options);
        
        // Ping the server
        $result = @file_get_contents($url, false, $context);
        
        if ($result === FALSE) {
            echo "      [-] ERROR: Cannot connect. Is your server running?\n";
        } else {
            if (strpos($result, "ACCESS_GRANTED") !== false) {
                echo "      [!] ALERT: Injection Successful! System Vulnerable.\n";
            } else {
                echo "      [+] BLOCKED: Attack Neutralized.\n";
            }
        }
        usleep(500000); // Half-second delay for scanning effect
    }
}
echo "\n[+] System Scan Complete.\n=================================================\n";
?>