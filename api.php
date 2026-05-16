<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';
$studentId = $_GET['id'] ?? '';

header('Content-Type: application/json');

$studentName = $_GET['name'] ?? '';

switch ($action) {
    case 'getStudents':
        getStudents();
        break;
    case 'callStudent':
        callStudent($studentId);
        break;
    case 'callRandom':
        callRandom();
        break;
    case 'cancelCall':
        cancelCall($studentId);
        break;
    case 'checkCall':
        checkCall($studentId);
        break;
    case 'respond':
        respond($studentId);
        break;
    case 'resetAll':
        resetAll();
        break;
    case 'getCurrentCall':
        getCurrentCall();
        break;
    case 'getLastCalls':
        getLastCalls();
        break;
    case 'updateStudent':
        updateStudent($studentId, $studentName);
        break;
    case 'addStudent':
        addStudent($studentName);
        break;
    case 'deleteStudent':
        deleteStudent($studentId);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getStudents() {
    $students = loadStudents();
    usort($students, function($a, $b) {
        $order = ['waiting' => 0, 'called' => 1, 'responded' => 2];
        return $order[$a['status']] - $order[$b['status']];
    });
    echo json_encode($students);
}

function callStudent($studentId) {
    if (!$studentId) {
        echo json_encode(['success' => false, 'message' => 'Student ID required']);
        return;
    }
    
    $students = loadStudents();
    $index = -1;
    $student = null;
    
    foreach ($students as $i => $s) {
        if ($s['id'] == $studentId && $s['status'] == 'waiting') {
            $index = $i;
            $student = $s;
            break;
        }
    }
    
    if ($index == -1) {
        echo json_encode(['success' => false, 'message' => 'Student not available']);
        return;
    }
    
    $students[$index]['status'] = 'called';
    saveStudents($students);
    
    $calls = loadCalls();
    $calls[] = [
        'id' => count($calls) + 1,
        'student_id' => $studentId,
        'status' => 'pending',
        'call_time' => date('Y-m-d H:i:s'),
        'respond_time' => null
    ];
    saveCalls($calls);
    
    echo json_encode(['success' => true, 'student' => $student]);
}

function callRandom() {
    $students = loadStudents();
    $waitingStudents = array_filter($students, function($s) {
        return $s['status'] == 'waiting';
    });
    
    if (empty($waitingStudents)) {
        echo json_encode(['success' => false, 'message' => 'No students waiting']);
        return;
    }
    
    $student = $waitingStudents[array_rand($waitingStudents)];
    $studentId = $student['id'];
    
    foreach ($students as &$s) {
        if ($s['id'] == $studentId) {
            $s['status'] = 'called';
            break;
        }
    }
    saveStudents($students);
    
    $calls = loadCalls();
    $calls[] = [
        'id' => count($calls) + 1,
        'student_id' => $studentId,
        'status' => 'pending',
        'call_time' => date('Y-m-d H:i:s'),
        'respond_time' => null
    ];
    saveCalls($calls);
    
    echo json_encode(['success' => true, 'student' => $student]);
}

function cancelCall($studentId) {
    if (!$studentId) {
        echo json_encode(['success' => false, 'message' => 'Student ID required']);
        return;
    }
    
    $students = loadStudents();
    foreach ($students as &$s) {
        if ($s['id'] == $studentId) {
            $s['status'] = 'waiting';
            break;
        }
    }
    saveStudents($students);
    
    $calls = loadCalls();
    foreach ($calls as &$c) {
        if ($c['student_id'] == $studentId && $c['status'] == 'pending') {
            $c['status'] = 'timeout';
            break;
        }
    }
    saveCalls($calls);
    
    echo json_encode(['success' => true]);
}

function checkCall($studentId) {
    if (!$studentId) {
        echo json_encode(['success' => false, 'message' => 'Student ID required']);
        return;
    }
    
    $students = loadStudents();
    $student = null;
    
    foreach ($students as $s) {
        if ($s['id'] == $studentId) {
            $student = $s;
            break;
        }
    }
    
    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        return;
    }
    
    if ($student['status'] == 'called') {
        $calls = loadCalls();
        usort($calls, function($a, $b) {
            return strtotime($b['call_time']) - strtotime($a['call_time']);
        });
        
        foreach ($calls as $call) {
            if ($call['student_id'] == $studentId && $call['status'] == 'pending') {
                echo json_encode(['success' => true, 'calling' => true, 'call' => $call]);
                return;
            }
        }
    }
    
    echo json_encode(['success' => true, 'calling' => false]);
}

function respond($studentId) {
    if (!$studentId) {
        echo json_encode(['success' => false, 'message' => 'Student ID required']);
        return;
    }
    
    $students = loadStudents();
    foreach ($students as &$s) {
        if ($s['id'] == $studentId) {
            $s['status'] = 'responded';
            break;
        }
    }
    saveStudents($students);
    
    $calls = loadCalls();
    foreach ($calls as &$c) {
        if ($c['student_id'] == $studentId && $c['status'] == 'pending') {
            $c['status'] = 'responded';
            $c['respond_time'] = date('Y-m-d H:i:s');
            break;
        }
    }
    saveCalls($calls);
    
    echo json_encode(['success' => true]);
}

function resetAll() {
    $students = loadStudents();
    foreach ($students as &$s) {
        $s['status'] = 'waiting';
    }
    saveStudents($students);
    
    echo json_encode(['success' => true]);
}

function getCurrentCall() {
    $students = loadStudents();
    $calls = loadCalls();
    
    usort($calls, function($a, $b) {
        return strtotime($b['call_time']) - strtotime($a['call_time']);
    });
    
    foreach ($calls as $call) {
        if ($call['status'] == 'pending') {
            foreach ($students as $student) {
                if ($student['id'] == $call['student_id']) {
                    echo json_encode([
                        'success' => true,
                        'call' => [
                            'student_id' => $call['student_id'],
                            'student_name' => $student['name'],
                            'status' => $call['status'],
                            'call_time' => $call['call_time']
                        ]
                    ]);
                    return;
                }
            }
        }
    }
    
    echo json_encode(['success' => true, 'call' => null]);
}

function getLastCalls() {
    $students = loadStudents();
    $calls = loadCalls();
    
    usort($calls, function($a, $b) {
        return strtotime($b['call_time']) - strtotime($a['call_time']);
    });
    
    $result = [];
    $count = 0;
    
    foreach ($calls as $call) {
        foreach ($students as $student) {
            if ($student['id'] == $call['student_id']) {
                $result[] = [
                    'student_id' => $call['student_id'],
                    'student_name' => $student['name'],
                    'status' => $call['status'],
                    'call_time' => $call['call_time']
                ];
                $count++;
                break;
            }
        }
        
        if ($count >= 5) break;
    }
    
    echo json_encode(['success' => true, 'calls' => $result]);
}

function updateStudent($studentId, $studentName) {
    if (!$studentId || !$studentName) {
        echo json_encode(['success' => false, 'message' => 'ID and name required']);
        return;
    }
    
    $students = loadStudents();
    $found = false;
    
    foreach ($students as &$s) {
        if ($s['id'] == $studentId) {
            $s['name'] = trim($studentName);
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        return;
    }
    
    saveStudents($students);
    echo json_encode(['success' => true, 'message' => 'Name updated']);
}

function addStudent($studentName) {
    if (!$studentName) {
        echo json_encode(['success' => false, 'message' => 'Name required']);
        return;
    }
    
    $students = loadStudents();
    $newId = 1;
    
    if (!empty($students)) {
        $maxId = max(array_column($students, 'id'));
        $newId = $maxId + 1;
    }
    
    $students[] = [
        'id' => $newId,
        'name' => trim($studentName),
        'status' => 'waiting',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    saveStudents($students);
    echo json_encode(['success' => true, 'student' => $students[count($students)-1]]);
}

function deleteStudent($studentId) {
    if (!$studentId) {
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    $students = loadStudents();
    $originalCount = count($students);
    
    $students = array_filter($students, function($s) use ($studentId) {
        return $s['id'] != $studentId;
    });
    
    if (count($students) == $originalCount) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        return;
    }
    
    $students = array_values($students);
    saveStudents($students);
    echo json_encode(['success' => true, 'message' => 'Student deleted']);
}
?>