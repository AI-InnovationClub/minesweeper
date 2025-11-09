<?php
// 安全地获取请求方法
$requestMethod = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '';

// 处理POST请求 - 返回JSON
if ($requestMethod === 'POST') {
    header('Content-Type: application/json');
    
    // 获取POST数据（表单形式）
    $difficulty = isset($_POST['difficulty']) ? $_POST['difficulty'] : '';
    
    // 检查是否为高级难度
    if ($difficulty === 'expert') {
        // 从文件中读取flag
        $flag = '';
        if (file_exists('./flag/flag') && is_readable('./flag/flag')) {
            $flag = trim(file_get_contents('./flag/flag'));
        }
        echo json_encode(array(
            'success' => true,
            'message' => '恭喜你完成隐藏挑战！',
            'flag' => $flag
        ));
    }
}
// 处理GET请求 - 展示HTML页面
else if ($requestMethod === 'GET') {
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>扫雷游戏 Flag 接口</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .info {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
        }
        /* .endpoint {
            background-color: #f1f8e9;
            border-left: 4px solid #4caf50;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
        } */
        /* .note {
            background-color: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 15px;
            margin: 20px 0;
        }
        code {
            background-color: #eee;
            padding: 2px 4px;
            border-radius: 3px;
        } */
    </style>
</head>
<body>
    <div class="container">
        <h1>扫雷游戏 Flag 接口</h1>
        
        <div class="info">
            <p>这是扫雷游戏的 flag 获取接口。只有在挑战下完成游戏才能获得 flag</p>
        </div>
        <!-- <div class="endpoint">
            <h3>POST 请求</h3>
            <p><strong>URL:</strong> flag.php</p>
            <p><strong>方法:</strong> POST</p>
            <p><strong>参数:</strong> difficulty=expert</p>
            <p><strong>返回:</strong> JSON 格式的响应</p>
        </div> -->
        <!-- <div class="note">
            <h3>说明</h3>
            <ul>
                <li>通过 GET 方法访问此页面可以看到接口说明</li>
                <li>通过 POST 方法提交 <code>difficulty=expert</code> 参数可以获取 Flag</li>
                <li>其他请求方式将返回错误</li>
            </ul>
        </div> -->
    </div>
</body>
</html>
    <?php
}
// 其他请求方法
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(array(
        'error' => '不支持的请求方法'
    ));
}
?>