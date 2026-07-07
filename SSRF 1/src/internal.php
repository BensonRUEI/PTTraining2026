<?php
// 內部管理 API：僅允許伺服器本機(127.0.0.1)呼叫。
// 正常情況下外部無法存取,但可透過 SSRF 讓前台伺服器代為呼叫。
@include __DIR__ . '/flag_config.php';   // $INTERNAL_FLAG
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'])) {
    http_response_code(403);
    echo "403 Forbidden - internal only. Your IP: " . htmlspecialchars($remote);
    exit;
}
header('Content-Type: text/plain');
echo "Internal Admin API\n";
echo "==================\n";
echo "service: metadata\n";
echo "flag: " . ($INTERNAL_FLAG ?? 'CTFTraining{test}') . "\n";
