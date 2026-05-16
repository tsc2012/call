<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>点名呼叫系统 - 公共广播</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 600px;
            width: 100%;
        }
        .panel {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            text-align: center;
        }
        .status-idle {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        .status-calling {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            animation: shake 0.5s infinite;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .icon {
            font-size: 100px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        .icon.calling {
            animation: ring 0.8s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @keyframes ring {
            0%, 100% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(-10deg) scale(1.05); }
            75% { transform: rotate(10deg) scale(1.05); }
        }
        h1 {
            color: #374151;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .status-text {
            color: #6b7280;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .status-text.calling {
            color: #b45309;
            font-weight: bold;
            font-size: 24px;
        }
        .calling-name {
            font-size: 48px;
            font-weight: bold;
            color: #dc2626;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .calling-message {
            font-size: 20px;
            color: #92400e;
            margin-bottom: 30px;
        }
        .timer {
            font-size: 28px;
            color: #ef4444;
            font-weight: bold;
        }
        .connection-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
        }
        .connection-status.online {
            background: rgba(16, 185, 129, 0.9);
            color: white;
        }
        .connection-status.offline {
            background: rgba(239, 68, 68, 0.9);
            color: white;
        }
        .footer {
            margin-top: 30px;
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }
        .last-call-list {
            margin-top: 30px;
            text-align: left;
        }
        .last-call-list h3 {
            color: #374151;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .last-call-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 15px;
            background: #f9fafb;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .last-call-name {
            font-weight: 600;
            color: #374151;
        }
        .last-call-time {
            color: #6b7280;
        }
        .last-call-status {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
        .last-call-status.responded {
            background: #dcfce7;
            color: #166534;
        }
        .last-call-status.timeout {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="connection-status online" id="connection-status">🟢 在线</div>
    
    <div class="container">
        <div class="panel" id="main-panel">
            <div class="icon" id="status-icon">📢</div>
            <h1>班级广播系统</h1>
            <div class="status-text" id="status-text">等待呼叫...</div>
            
            <div id="call-display" style="display: none;">
                <div class="calling-name" id="calling-student"></div>
                <div class="calling-message">📢 请到老师办公室</div>
                <div class="timer">⏱️ <span id="call-timer">0</span> 秒</div>
            </div>
            
            <div class="last-call-list">
                <h3>📋 最近呼叫记录</h3>
                <div id="last-calls"></div>
            </div>
        </div>
        
        <div class="footer">
            系统每2秒自动刷新
        </div>
    </div>

    <script>
        let currentCallStudent = null;
        let timerInterval = null;
        let timerSeconds = 0;
        let audioContext = null;
        let ringInterval = null;
        let lastCalledName = '';

        function initAudio() {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }

        function playRingSound() {
            if (!audioContext) initAudio();
            
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.frequency.setValueAtTime(1000, audioContext.currentTime + 0.1);
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime + 0.2);
            
            gainNode.gain.setValueAtTime(0.4, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.3);
        }

        function speak(text) {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'zh-CN';
                utterance.rate = 0.85;
                utterance.pitch = 1;
                utterance.volume = 1;
                
                window.speechSynthesis.speak(utterance);
            }
        }

        function announceStudent(name) {
            speak(`${name}，请到老师办公室`);
        }

        function startRing() {
            playRingSound();
            ringInterval = setInterval(playRingSound, 2000);
        }

        function stopRing() {
            if (ringInterval) {
                clearInterval(ringInterval);
                ringInterval = null;
            }
        }

        function checkCall() {
            fetch('api.php?action=getCurrentCall')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.call) {
                        if (currentCallStudent !== data.call.student_name) {
                            currentCallStudent = data.call.student_name;
                            showCall(currentCallStudent);
                        }
                    } else {
                        clearCall();
                    }
                    document.getElementById('connection-status').className = 'connection-status online';
                })
                .catch(() => {
                    document.getElementById('connection-status').className = 'connection-status offline';
                });
            
            loadLastCalls();
        }

        function showCall(studentName) {
            document.getElementById('status-icon').textContent = '🔔';
            document.getElementById('status-icon').className = 'icon calling';
            document.getElementById('status-text').textContent = '📢 正在广播';
            document.getElementById('status-text').className = 'status-text calling';
            document.getElementById('main-panel').className = 'panel status-calling';
            document.getElementById('call-display').style.display = 'block';
            document.getElementById('calling-student').textContent = studentName;
            
            timerSeconds = 0;
            document.getElementById('call-timer').textContent = '0';
            
            if (timerInterval) clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timerSeconds++;
                document.getElementById('call-timer').textContent = timerSeconds;
            }, 1000);
            
            playRingSound();
            setTimeout(() => {
                announceStudent(studentName);
            }, 500);
            
            startRing();
        }

        function clearCall() {
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }
            
            stopRing();
            
            currentCallStudent = null;
            document.getElementById('status-icon').textContent = '📢';
            document.getElementById('status-icon').className = 'icon';
            document.getElementById('status-text').textContent = '等待呼叫...';
            document.getElementById('status-text').className = 'status-text';
            document.getElementById('main-panel').className = 'panel status-idle';
            document.getElementById('call-display').style.display = 'none';
        }

        function loadLastCalls() {
            fetch('api.php?action=getLastCalls')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const list = document.getElementById('last-calls');
                        if (data.calls.length === 0) {
                            list.innerHTML = '<div style="text-align: center; color: #9ca3af;">暂无呼叫记录</div>';
                            return;
                        }
                        
                        list.innerHTML = data.calls.map(call => `
                            <div class="last-call-item">
                                <span class="last-call-name">${call.student_name}</span>
                                <span class="last-call-time">${call.call_time}</span>
                                <span class="last-call-status ${call.status}">${call.status === 'responded' ? '已响应' : '未响应'}</span>
                            </div>
                        `).join('');
                    }
                });
        }

        checkCall();
        setInterval(checkCall, 2000);
    </script>
</body>
</html>