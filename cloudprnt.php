<?php
// 松乃木飯店 予約メモ発行システム (cloudprnt.php)
$dir = dirname(__FILE__) . '/';
$jobFile     = $dir . 'print_job.bin';
$logFile     = $dir . 'log.txt';

function writeLog($msg) {
    global $logFile;
    if (file_exists($logFile) && filesize($logFile) > 1000000) { unlink($logFile); }
    file_put_contents($logFile, date('[Y-m-d H:i:s] ') . $msg . "\n", FILE_APPEND);
}

$method = $_SERVER['REQUEST_METHOD'];
$hasJob = (file_exists($jobFile) && filesize($jobFile) > 0);

// --- 1. ブラウザからの印刷要求 (POST) ---
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] == 'memo') {
    // JSON取得
    $json = file_get_contents('php://input');
    $d = json_decode($json, true);

    // 印刷レイアウト作成
    $text = "      【予約内容確認】\n";
    $text .= "--------------------------\n";
    $text .= "メニュー：{$d['menu']}\n";
    $text .= "日時　　：{$d['datetime']}\n";
    $text .= "お名前　：{$d['name']} 様\n";
    $text .= "お電話　：{$d['phone']}\n";
    $text .= "メール　：{$d['email']}\n";
    $text .= "人数　　：大人{$d['adults']} / 子{$d['children']} / 幼{$d['infants']}\n";
    $text .= "--------------------------\n";
    $text .= "連絡事項：\n{$d['notes']}\n";
    $text .= "\n\n\n\n"; // 紙送り

    // コマンド組み立て
    $data = "\x1b\x40" . // 初期化
            mb_convert_encoding($text, "SJIS-win", "UTF-8") . // 日本語変換
            "\x1b\x64\x02";   // 用紙カット
            
    file_put_contents($jobFile, $data);
    writeLog("★Memo Created: " . $d['name']);
    echo "OK";
    exit;
}

// --- 2. プリンターからのポーリング (POST) ---
if ($method === 'POST') {
    header('Content-Type: application/json');
    echo json_encode([
        "jobReady"   => $hasJob,
        "mediaTypes" => ["application/vnd.star.starprnt"]
    ]);
    exit;
}

// --- 3. プリンターへのデータ送信 (GET) ---
if ($method === 'GET') {
    if ($hasJob) {
        $content = file_get_contents($jobFile);
        header('Content-Type: application/vnd.star.starprnt');
        header('Content-Length: ' . strlen($content));
        echo $content;
        writeLog("Printer: Data sent.");
    } else {
        http_response_code(204);
    }
    exit;
}

// --- 4. 印刷完了報告 (DELETE) ---
if ($method === 'DELETE') {
    if (file_exists($jobFile)) {
        unlink($jobFile);
    }
    writeLog("Printer: Print complete.");
    http_response_code(200);
    exit;
}
?>