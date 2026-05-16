<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>点名呼叫系统</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: white;
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 18px;
            margin-bottom: 50px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .card-icon {
            font-size: 56px;
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 24px;
            color: #374151;
            margin-bottom: 10px;
        }
        .card-desc {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }
        .card-primary {
            border-top: 5px solid #667eea;
        }
        .card-success {
            border-top: 5px solid #10b981;
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        .footer {
            margin-top: 50px;
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📢 点名呼叫系统</h1>
        <div class="subtitle">选择您要进入的终端</div>
        
        <div class="cards">
            <div class="card card-primary">
                <div class="card-icon">🎓</div>
                <div class="card-title">呼叫端</div>
                <div class="card-desc">老师/管理员使用，发起点名呼叫，查看学生响应状态</div>
                <a href="caller.php" class="btn">进入呼叫端</a>
            </div>
            
            <div class="card card-success">
                <div class="card-icon">👨‍🎓</div>
                <div class="card-title">被呼叫端</div>
                <div class="card-desc">学生使用，接收呼叫通知，点击响应点名</div>
                <a href="receiver.php" class="btn">进入被呼叫端</a>
            </div>
        </div>
        
        <div class="footer">
            系统已预置8位学生数据：张三、李四、王五、赵六、钱七、孙八、周九、吴十
        </div>
    </div>
</body>
</html>