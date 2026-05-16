<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>点名呼叫系统 - 呼叫端</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .panel {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 25px;
            margin-bottom: 25px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.5);
        }
        .btn-success {
            background: #10b981;
            color: white;
        }
        .btn-success:hover {
            background: #059669;
        }
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        .btn-warning:hover {
            background: #d97706;
        }
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        .student-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }
        .student-card {
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
        }
        .student-card.waiting {
            background: #f0f9ff;
            border-color: #38bdf8;
        }
        .student-card.called {
            background: #fffbeb;
            border-color: #f59e0b;
            animation: pulse 1s infinite;
        }
        .student-card.responded {
            background: #f0fdf4;
            border-color: #22c55e;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .student-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .student-card.waiting:hover {
            background: #e0f2fe;
        }
        .student-name {
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }
        .student-status {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 10px;
        }
        .student-actions {
            display: flex;
            gap: 5px;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .student-card:hover .student-actions {
            opacity: 1;
        }
        .current-call {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .current-call h2 {
            color: #92400e;
            margin-bottom: 15px;
        }
        .current-call .student-name {
            font-size: 32px;
            color: #b45309;
            margin-bottom: 20px;
        }
        .timer {
            font-size: 24px;
            color: #dc2626;
            font-weight: bold;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        .status-bar {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
        .status-item {
            text-align: center;
            padding: 15px 25px;
            border-radius: 10px;
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .status-item .count {
            font-size: 28px;
            font-weight: bold;
        }
        .status-item .label {
            font-size: 14px;
            opacity: 0.9;
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-overlay.show {
            display: flex;
        }
        .modal {
            background: white;
            border-radius: 15px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .modal h3 {
            color: #374151;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .modal input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .modal input:focus {
            outline: none;
            border-color: #667eea;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .add-student-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            font-size: 28px;
            padding: 0;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.5);
        }
        .add-student-btn:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📢 点名呼叫系统 - 呼叫端</h1>
        
        <div class="status-bar">
            <div class="status-item">
                <div class="count" id="count-waiting">0</div>
                <div class="label">等待中</div>
            </div>
            <div class="status-item">
                <div class="count" id="count-called">0</div>
                <div class="label">已呼叫</div>
            </div>
            <div class="status-item">
                <div class="count" id="count-responded">0</div>
                <div class="label">已响应</div>
            </div>
        </div>

        <div class="panel" id="current-call-panel" style="display: none;">
            <div class="current-call">
                <h2>🔔 当前呼叫</h2>
                <div class="student-name" id="current-student"></div>
                <div class="timer">⏱️ 等待响应: <span id="call-timer">0</span> 秒</div>
            </div>
            <div class="action-buttons">
                <button class="btn btn-warning" onclick="cancelCall()">取消呼叫</button>
                <button class="btn btn-success" onclick="nextCall()">下一位</button>
            </div>
        </div>

        <div class="panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h2 style="color: #374151;">学生列表</h2>
                <button class="btn btn-primary btn-sm" onclick="showAddModal()">+ 添加学生</button>
            </div>
            <div class="student-list" id="student-list"></div>
        </div>

        <div class="panel">
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button class="btn btn-primary" onclick="callRandom()">随机点名</button>
                <button class="btn btn-danger" onclick="resetAll()">重置全部</button>
            </div>
        </div>
    </div>

    <button class="btn btn-primary add-student-btn" onclick="showAddModal()">+</button>

    <div class="modal-overlay" id="modal-overlay">
        <div class="modal">
            <h3 id="modal-title">添加学生</h3>
            <input type="text" id="student-name-input" placeholder="请输入学生姓名">
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="hideModal()">取消</button>
                <button class="btn btn-primary" onclick="saveStudent()">保存</button>
            </div>
        </div>
    </div>

    <script>
        let currentCallId = null;
        let timerInterval = null;
        let timerSeconds = 0;
        let lastRespondedCount = 0;
        let editingStudentId = null;

        function loadStudents() {
            fetch('api.php?action=getStudents')
                .then(response => response.json())
                .then(data => {
                    const list = document.getElementById('student-list');
                    list.innerHTML = '';
                    
                    let waiting = 0, called = 0, responded = 0;
                    
                    data.forEach(student => {
                        const card = document.createElement('div');
                        card.className = `student-card ${student.status}`;
                        card.innerHTML = `
                            <div class="student-name">${student.name}</div>
                            <div class="student-status">${getStatusText(student.status)}</div>
                            <div class="student-actions">
                                <button class="btn btn-primary btn-sm" onclick="showEditModal(${student.id}, '${student.name}')">编辑</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id}, '${student.name}')">删除</button>
                            </div>
                        `;
                        
                        if (student.status === 'waiting') {
                            card.addEventListener('click', (e) => {
                                if (!e.target.classList.contains('btn')) {
                                    callStudent(student.id);
                                }
                            });
                            waiting++;
                        } else if (student.status === 'called') {
                            called++;
                        } else {
                            responded++;
                        }
                        
                        list.appendChild(card);
                    });
                    
                    document.getElementById('count-waiting').textContent = waiting;
                    document.getElementById('count-called').textContent = called;
                    document.getElementById('count-responded').textContent = responded;
                    
                    if (responded > lastRespondedCount) {
                        lastRespondedCount = responded;
                    }
                });
        }

        function getStatusText(status) {
            switch(status) {
                case 'waiting': return '等待中';
                case 'called': return '呼叫中';
                case 'responded': return '已响应';
                default: return status;
            }
        }

        function callStudent(studentId) {
            if (currentCallId !== null) {
                alert('请先结束当前呼叫');
                return;
            }
            
            fetch(`api.php?action=callStudent&id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentCallId = studentId;
                        document.getElementById('current-student').textContent = data.student.name;
                        document.getElementById('current-call-panel').style.display = 'block';
                        startTimer();
                        loadStudents();
                    }
                });
        }

        function callRandom() {
            if (currentCallId !== null) {
                alert('请先结束当前呼叫');
                return;
            }
            
            fetch('api.php?action=callRandom')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentCallId = data.student.id;
                        document.getElementById('current-student').textContent = data.student.name;
                        document.getElementById('current-call-panel').style.display = 'block';
                        startTimer();
                        loadStudents();
                    } else {
                        alert(data.message);
                    }
                });
        }

        function cancelCall() {
            fetch(`api.php?action=cancelCall&id=${currentCallId}`)
                .then(response => response.json())
                .then(data => {
                    stopTimer();
                    currentCallId = null;
                    document.getElementById('current-call-panel').style.display = 'none';
                    loadStudents();
                });
        }

        function nextCall() {
            cancelCall();
            setTimeout(callRandom, 500);
        }

        function resetAll() {
            if (confirm('确定要重置所有学生状态吗？')) {
                fetch('api.php?action=resetAll')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            stopTimer();
                            currentCallId = null;
                            document.getElementById('current-call-panel').style.display = 'none';
                            loadStudents();
                        }
                    });
            }
        }

        function startTimer() {
            timerSeconds = 0;
            document.getElementById('call-timer').textContent = '0';
            timerInterval = setInterval(() => {
                timerSeconds++;
                document.getElementById('call-timer').textContent = timerSeconds;
            }, 1000);
        }

        function stopTimer() {
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }
        }

        function showAddModal() {
            editingStudentId = null;
            document.getElementById('modal-title').textContent = '添加学生';
            document.getElementById('student-name-input').value = '';
            document.getElementById('student-name-input').focus();
            document.getElementById('modal-overlay').classList.add('show');
        }

        function showEditModal(id, name) {
            editingStudentId = id;
            document.getElementById('modal-title').textContent = '修改姓名';
            document.getElementById('student-name-input').value = name;
            document.getElementById('student-name-input').focus();
            document.getElementById('modal-overlay').classList.add('show');
        }

        function hideModal() {
            document.getElementById('modal-overlay').classList.remove('show');
            editingStudentId = null;
        }

        function saveStudent() {
            const name = document.getElementById('student-name-input').value.trim();
            if (!name) {
                alert('请输入学生姓名');
                return;
            }

            if (editingStudentId) {
                fetch(`api.php?action=updateStudent&id=${editingStudentId}&name=${encodeURIComponent(name)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            hideModal();
                            loadStudents();
                        } else {
                            alert(data.message);
                        }
                    });
            } else {
                fetch(`api.php?action=addStudent&name=${encodeURIComponent(name)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            hideModal();
                            loadStudents();
                        } else {
                            alert(data.message);
                        }
                    });
            }
        }

        function deleteStudent(id, name) {
            if (confirm(`确定要删除学生 "${name}" 吗？`)) {
                fetch(`api.php?action=deleteStudent&id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            loadStudents();
                        } else {
                            alert(data.message);
                        }
                    });
            }
        }

        loadStudents();
        setInterval(loadStudents, 3000);
    </script>
</body>
</html>