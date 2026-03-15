<?php
session_start();
$storageDir = "storage/";
$dataDir = "data/";
if (!file_exists($storageDir)) mkdir($storageDir, 0777, true);
if (!file_exists($dataDir)) mkdir($dataDir, 0777, true);

if (isset($_GET['action']) && $_GET['action'] == 'wipe' && isset($_GET['room'])) {
    $room = preg_replace('/[^A-Za-z0-9_\-]/', '', $_GET['room']);
    $dir = $storageDir . $room;
    if (is_dir($dir)) { array_map('unlink', glob("$dir/*.*")); rmdir($dir); }
    
    $chats = [];
    if (file_exists($dataDir . 'chats.json')) {
        $chats = json_decode(file_get_contents($dataDir . 'chats.json'), true);
        unset($chats[$room]);
        file_put_contents($dataDir . 'chats.json', json_encode($chats, JSON_PRETTY_PRINT));
    }
    
    $rooms = [];
    if (file_exists($dataDir . 'rooms.json')) {
        $rooms = json_decode(file_get_contents($dataDir . 'rooms.json'), true);
        unset($rooms[$room]);
        file_put_contents($dataDir . 'rooms.json', json_encode($rooms, JSON_PRETTY_PRINT));
    }
    
    exit("wiped");
}

if (isset($_GET['action']) && $_GET['action'] == 'admin') {
    $pass = $_POST['pass'] ?? '';
    if ($pass === 'admin123') {
        $_SESSION['admin'] = true;
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Wrong password']);
    }
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'get_rooms') {
    if (!isset($_SESSION['admin'])) { http_response_code(403); exit; }
    $rooms = [];
    if (file_exists($dataDir . 'rooms.json')) {
        $rooms = json_decode(file_get_contents($dataDir . 'rooms.json'), true);
    }
    echo json_encode(['rooms' => $rooms]);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'get_messages') {
    $room = $_GET['room'] ?? '';
    $lastId = (int)($_GET['last_id'] ?? 0);
    $room = preg_replace('/[^A-Za-z0-9_\-]/', '', $room);
    
    $chats = [];
    if (file_exists($dataDir . 'chats.json')) {
        $chats = json_decode(file_get_contents($dataDir . 'chats.json'), true);
    }
    
    $messages = $chats[$room] ?? [];
    $newMessages = array_filter($messages, function($msg) use ($lastId) {
        return $msg['id'] > $lastId;
    });
    
    echo json_encode(['messages' => array_values($newMessages)]);
    exit;
}

if (isset($_POST['send']) && isset($_POST['room'])) {
    $room = preg_replace('/[^A-Za-z0-9_\-]/', '', $_POST['room']);
    $user = $_POST['user'] ?? 'Anonymous';
    $type = $_POST['type'] ?? 'text';
    $content = $_POST['content'] ?? '';
    $fileName = $_POST['file_name'] ?? '';
    
    $chats = [];
    if (file_exists($dataDir . 'chats.json')) {
        $chats = json_decode(file_get_contents($dataDir . 'chats.json'), true);
    }
    
    if (!isset($chats[$room])) {
        $chats[$room] = [];
    }
    
    $rooms = [];
    if (file_exists($dataDir . 'rooms.json')) {
        $rooms = json_decode(file_get_contents($dataDir . 'rooms.json'), true);
    }
    
    if (!isset($rooms[$room])) {
        $rooms[$room] = [
            'created' => time(),
            'created_by' => $user,
            'active' => true
        ];
    }
    
    $msgId = time() * 1000 + count($chats[$room]);
    
    $chats[$room][] = [
        'id' => $msgId,
        'user' => $user,
        'type' => $type,
        'content' => $content,
        'file_name' => $fileName,
        'time' => time()
    ];
    
    file_put_contents($dataDir . 'chats.json', json_encode($chats, JSON_PRETTY_PRINT));
    file_put_contents($dataDir . 'rooms.json', json_encode($rooms, JSON_PRETTY_PRINT));
    
    echo json_encode(['ok' => true, 'id' => $msgId]);
    exit;
}

if (isset($_FILES['file']) && isset($_POST['room'])) {
    $room = preg_replace('/[^A-Za-z0-9_\-]/', '', $_POST['room']);
    $targetDir = $storageDir . $room . "/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    
    $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
    $filename = time() . "_" . uniqid() . "." . $ext;
    $path = $targetDir . $filename;
    
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $path)) {
        echo $storageDir . $room . "/" . $filename;
    } else {
        http_response_code(500);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ECHAT</title>
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body { height: 100%; margin: 0; padding: 0; background: #000; color: #00ff41; font-family: monospace; overflow: hidden; }
        
        #setup-ui, #admin-ui { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; padding: 20px; }
        input[type="text"], input[type="password"] { background: #111; border: 1px solid #00ff41; color: #00ff41; padding: 15px; width: 80%; max-width: 300px; outline: none; margin-bottom: 10px; border-radius: 5px; }
        .main-btn { background: #00ff41; color: #000; border: none; padding: 15px; width: 80%; max-width: 300px; font-weight: bold; cursor: pointer; border-radius: 5px; margin-bottom: 10px; }
        .danger-btn { background: #440000; color: #ff5555; border: 1px solid #ff5555; }
        
        #room-ui { display: none; flex-direction: column; height: 100%; width: 100%; position: relative; }
        .header { height: 50px; padding: 10px; border-bottom: 1px solid #111; display: flex; justify-content: space-between; align-items: center; background: #050505; }
        
        #chat-area { flex: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 15px; background: #000; }
        .msg { border-left: 2px solid #004400; padding: 5px 10px; animation: fadeIn 0.2s; word-wrap: break-word; max-width: 100%; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .input-group { height: 70px; padding: 10px; background: #0a0a0a; border-top: 1px solid #111; display: flex; gap: 10px; align-items: center; }
        #textInput { flex: 1; background: #000; border: 1px solid #333; color: #fff; padding: 12px; outline: none; border-radius: 20px; }
        .icon-btn { background: #111; color: #00ff41; border: none; font-size: 20px; cursor: pointer; padding: 5px 10px; }

        video.media, img.media { max-width: 100%; border: 1px solid #222; margin: 10px 0; border-radius: 8px; display: block; }
        .dl-link { color: #00ff41; font-size: 11px; text-decoration: none; border: 1px solid #00ff41; padding: 3px 8px; border-radius: 4px; display: inline-block; }
        
        .logo-container { margin-bottom: 20px; }
        .logo { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #00ff41; margin: 0 auto 20px; display: block; }
        
        #admin-panel { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: #000; z-index: 1000; padding: 20px; overflow-y: auto; }
        .room-card { background: #111; border: 1px solid #333; padding: 15px; margin-bottom: 10px; border-radius: 5px; }
        .room-card h3 { margin: 0 0 5px 0; color: #00ff41; }
        .room-card p { margin: 5px 0; color: #888; font-size: 12px; }
        .wipe-room { background: #440000; color: #ff5555; border: 1px solid #ff5555; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
        .close-admin { position: absolute; top: 10px; right: 10px; background: none; border: 1px solid #00ff41; color: #00ff41; padding: 5px 10px; cursor: pointer; }
        .nav-buttons { display: flex; gap: 10px; margin-top: 20px; }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div id="setup-ui">
        <h1>⚡ ECHAT</h1>
        <div class="logo-container">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23000' stroke='%2300ff41' stroke-width='2'/%3E%3Ctext x='50' y='70' font-size='50' text-anchor='middle' fill='%2300ff41' font-family='monospace'%3E⚡%3C/text%3E%3C/svg%3E" alt="EChat Logo" class="logo">
        </div>
        <p style="color:#444; letter-spacing:5px;">STAY ANONYMOUS</p>
        <input type="text" id="roomInp" placeholder="Room Name...">
        <button class="main-btn" onclick="joinRoom()">JOIN ROOM</button>
        <button class="main-btn" style="background:none;" onclick="createRoom()">CREATE ROOM</button>
        <button class="main-btn danger-btn" onclick="showAdminLogin()">ADMIN PANEL</button>
    </div>

    <div id="admin-panel">
        <button class="close-admin" onclick="hideAdminPanel()">✕ CLOSE</button>
        <h2 style="color:#00ff41;">⚡ ADMIN PANEL</h2>
        <div id="admin-login">
            <input type="password" id="adminPass" placeholder="Admin Password">
            <button class="main-btn" onclick="adminLogin()">LOGIN</button>
        </div>
        <div id="admin-rooms" style="display:none;">
            <h3>ACTIVE ROOMS</h3>
            <div id="rooms-list"></div>
        </div>
    </div>

    <div id="room-ui">
        <div class="header">
            <span id="rStatus"></span>
            <span id="userDisplay"></span>
            <button id="endBtn" onclick="terminateRoom()" style="display:none; background:#400; color:#f55; border:none; padding:5px 10px; font-size:10px; border-radius:3px;">WIPE ROOM</button>
        </div>
        
        <div id="chat-area"></div>
        
        <div class="input-group">
            <button class="icon-btn" onclick="document.getElementById('fileInp').click()">📁</button>
            <input type="file" id="fileInp" style="display:none">
            <input type="text" id="textInput" placeholder="Type...">
            <button onclick="sendMessage()" style="background:#00ff41; color:#000; border:none; padding:10px 15px; border-radius:20px; font-weight:bold;">SEND</button>
        </div>
    </div>

    <script>
        let currentRoom = '';
        let username = 'User_' + Math.floor(Math.random() * 9999);
        let lastMsgId = 0;
        let pollInterval = null;
        let isRoomCreator = false;
        let processedMessageIds = new Set();
        
        document.getElementById('userDisplay').innerText = username;
        
        function createRoom() {
            const room = 'ROOM-' + Math.floor(1000 + Math.random() * 9000);
            document.getElementById('roomInp').value = room;
            joinRoom();
        }
        
        function joinRoom() {
            const room = document.getElementById('roomInp').value.trim().toUpperCase();
            if (!room) return;
            
            currentRoom = room;
            document.getElementById('setup-ui').style.display = 'none';
            document.getElementById('room-ui').style.display = 'flex';
            document.getElementById('rStatus').innerText = 'ROOM: ' + room;
            
            lastMsgId = 0;
            processedMessageIds.clear();
            document.getElementById('chat-area').innerHTML = '';
            
            checkIfCreator();
            startPolling();
            
            document.getElementById('textInput').focus();
        }
        
        function checkIfCreator() {
            fetch('data/rooms.json')
                .then(r => r.json())
                .then(data => {
                    if (!data[currentRoom]) {
                        isRoomCreator = true;
                        document.getElementById('endBtn').style.display = 'block';
                    }
                })
                .catch(() => {});
        }
        
        function startPolling() {
            if (pollInterval) clearInterval(pollInterval);
            pollInterval = setInterval(pollMessages, 2000);
            setTimeout(pollMessages, 100);
        }
        
        function pollMessages() {
            fetch(`?action=get_messages&room=${currentRoom}&last_id=${lastMsgId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.messages && data.messages.length > 0) {
                        data.messages.forEach(msg => {
                            if (!processedMessageIds.has(msg.id)) {
                                displayMessage(msg);
                                processedMessageIds.add(msg.id);
                                if (msg.id > lastMsgId) lastMsgId = msg.id;
                            }
                        });
                    }
                });
        }
        
        function displayMessage(msg) {
            const area = document.getElementById('chat-area');
            const div = document.createElement('div');
            div.className = 'msg';
            div.setAttribute('data-msg-id', msg.id);
            
            let content = '';
            let raw = msg.content;
            
            if (msg.type === 'file') {
                const ext = raw.split('.').pop().toLowerCase();
                if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                    content += `<img src="${raw}" class="media" loading="lazy">`;
                } else if (['mp4','webm','mov'].includes(ext)) {
                    content += `<video src="${raw}" controls class="media" preload="metadata"></video>`;
                }
                content += `<div style="font-size:10px; color:#666">${msg.file_name}</div>`;
                content += `<a href="${raw}" download class="dl-link">DOWNLOAD</a>`;
            } else {
                content = `<span>${raw}</span>`;
            }
            
            div.innerHTML = `<b style="font-size:10px; color:#008f11">${msg.user === username ? 'YOU' : msg.user}:</b><br>${content}`;
            area.appendChild(div);
            area.scrollTop = area.scrollHeight;
        }
        
        function sendMessage() {
            const input = document.getElementById('textInput');
            const text = input.value.trim();
            if (!text) return;
            
            const formData = new FormData();
            formData.append('send', '1');
            formData.append('room', currentRoom);
            formData.append('user', username);
            formData.append('type', 'text');
            formData.append('content', text);
            
            fetch('', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        input.value = '';
                    }
                });
        }
        
        document.getElementById('fileInp').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const formData = new FormData();
            formData.append('file', file);
            formData.append('room', currentRoom);
            
            fetch('', { method: 'POST', body: formData })
                .then(r => r.text())
                .then(path => {
                    const fd = new FormData();
                    fd.append('send', '1');
                    fd.append('room', currentRoom);
                    fd.append('user', username);
                    fd.append('type', 'file');
                    fd.append('content', path);
                    fd.append('file_name', file.name);
                    
                    return fetch('', { method: 'POST', body: fd });
                })
                .then(r => r.json())
                .then(() => {
                    document.getElementById('fileInp').value = '';
                });
        });
        
        document.getElementById('textInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') sendMessage();
        });
        
        function terminateRoom() {
            if (!confirm('Wipe this room? All messages will be deleted!')) return;
            
            fetch(`?action=wipe&room=${currentRoom}`)
                .then(() => {
                    location.reload();
                });
        }
        
        function showAdminLogin() {
            document.getElementById('setup-ui').style.display = 'none';
            document.getElementById('admin-panel').style.display = 'block';
            document.getElementById('admin-login').style.display = 'block';
            document.getElementById('admin-rooms').style.display = 'none';
        }
        
        function hideAdminPanel() {
            document.getElementById('admin-panel').style.display = 'none';
            document.getElementById('setup-ui').style.display = 'flex';
        }
        
        function adminLogin() {
            const pass = document.getElementById('adminPass').value;
            
            const formData = new FormData();
            formData.append('pass', pass);
            
            fetch('?action=admin', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        document.getElementById('admin-login').style.display = 'none';
                        document.getElementById('admin-rooms').style.display = 'block';
                        loadActiveRooms();
                    } else {
                        alert('Wrong password');
                    }
                });
        }
        
        function loadActiveRooms() {
            fetch('?action=get_rooms')
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('rooms-list');
                    list.innerHTML = '';
                    
                    const rooms = data.rooms || {};
                    if (Object.keys(rooms).length === 0) {
                        list.innerHTML = '<p style="color:#666;">No active rooms</p>';
                        return;
                    }
                    
                    Object.entries(rooms).forEach(([room, info]) => {
                        const card = document.createElement('div');
                        card.className = 'room-card';
                        card.innerHTML = `
                            <h3>${room}</h3>
                            <p>Created: ${new Date(info.created * 1000).toLocaleString()}</p>
                            <p>Created by: ${info.created_by}</p>
                            <button class="wipe-room" onclick="adminWipeRoom('${room}')">TERMINATE ROOM</button>
                        `;
                        list.appendChild(card);
                    });
                });
        }
        
        function adminWipeRoom(room) {
            if (!confirm(`Terminate room ${room}? All data will be permanently deleted!`)) return;
            
            fetch(`?action=wipe&room=${room}`)
                .then(() => {
                    loadActiveRooms();
                });
        }
    </script>
</body>
</html>