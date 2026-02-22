<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>予約メモ入力</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .field { margin-bottom: 15px; }
        label { display: block; font-size: 0.9em; color: #666; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; background: #f9f9f9; }
        button { width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 4px; font-size: 1em; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h3>▼ 入力内容の確認</h3>
        <div class="field"><label>メニュー</label><input type="text" id="menu"></div>
        <div class="field"><label>予約日時</label><input type="datetime-local" id="datetime"></div>
        <div class="field"><label>お名前</label><input type="text" id="name"></div>
        <div class="field"><label>お電話</label><input type="tel" id="phone"></div>
        <div class="field"><label>人数 大人</label><input type="number" id="adults" value="0"></div>
        <div class="field"><label>人数 子供</label><input type="number" id="children" value="0"></div>
        <div class="field"><label>連絡事項</label><textarea id="notes" rows="3"></textarea></div>
        
        <button onclick="sendOrder()">この内容で印刷する</button>
    </div>

    <script src="/socket.io/socket.io.js"></script>
    <script>
        const socket = io();
        function sendOrder() {
            const data = {
                menu: document.getElementById('menu').value,
                datetime: document.getElementById('datetime').value,
                name: document.getElementById('name').value,
                phone: document.getElementById('phone').value,
                adults: document.getElementById('adults').value,
                children: document.getElementById('children').value,
                notes: document.getElementById('notes').value
            };
            socket.emit('print-order', data);
            alert("プリンターへ送信しました！");
        }
    </script>
</body>
</html>