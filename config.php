<?php
define('DATA_DIR', __DIR__ . '/data');

function initData() {
    if (!file_exists(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }
    
    $studentsFile = DATA_DIR . '/students.json';
    $callsFile = DATA_DIR . '/calls.json';
    
    if (!file_exists($studentsFile)) {
        $students = [
            ['id' => 1, 'name' => '张三', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => '李四', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'name' => '王五', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 4, 'name' => '赵六', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 5, 'name' => '钱七', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 6, 'name' => '孙八', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 7, 'name' => '周九', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 8, 'name' => '吴十', 'status' => 'waiting', 'created_at' => date('Y-m-d H:i:s')],
        ];
        file_put_contents($studentsFile, json_encode($students, JSON_UNESCAPED_UNICODE));
    }
    
    if (!file_exists($callsFile)) {
        file_put_contents($callsFile, json_encode([]));
    }
}

function loadStudents() {
    $studentsFile = DATA_DIR . '/students.json';
    if (!file_exists($studentsFile)) {
        initData();
    }
    $content = file_get_contents($studentsFile);
    return json_decode($content, true);
}

function saveStudents($students) {
    $studentsFile = DATA_DIR . '/students.json';
    file_put_contents($studentsFile, json_encode($students, JSON_UNESCAPED_UNICODE));
}

function loadCalls() {
    $callsFile = DATA_DIR . '/calls.json';
    if (!file_exists($callsFile)) {
        initData();
    }
    $content = file_get_contents($callsFile);
    return json_decode($content, true);
}

function saveCalls($calls) {
    $callsFile = DATA_DIR . '/calls.json';
    file_put_contents($callsFile, json_encode($calls, JSON_UNESCAPED_UNICODE));
}

initData();
?>