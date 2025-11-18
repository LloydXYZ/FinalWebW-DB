<?php
require_once 'db_config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

// Handle preflight requests
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    switch ($request) {
        // Academic Year Operations
        case 'set_year':
            setAcademicYear($pdo);
            break;
        case 'get_current_year':
            getCurrentYear($pdo);
            break;
        case 'update_semester':
            updateSemester($pdo);
            break;
            
        // Room Operations
        case 'create_rooms':
            createRooms($pdo);
            break;
        case 'get_rooms':
            getRooms($pdo);
            break;
        case 'delete_rooms':
            deleteRooms($pdo);
            break;
            
        // Student Operations
        case 'add_student':
            addStudent($pdo);
            break;
        case 'import_students':
            importStudents($pdo);
            break;
        case 'remove_student':
            removeStudent($pdo);
            break;
        case 'transfer_student':
            transferStudent($pdo);
            break;
        case 'get_students':
            getStudents($pdo);
            break;
            
        // Archive Operations
        case 'archive_year':
            archiveYear($pdo);
            break;
        case 'get_archives':
            getArchives($pdo);
            break;
        case 'get_archive_details':
            getArchiveDetails($pdo);
            break;
            
        default:
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// ============= ACADEMIC YEAR FUNCTIONS =============
function setAcademicYear($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $year = $data['year'];
    $semester = $data['semester'] ?? 'First Semester';
    
    // Deactivate all previous years
    $stmt = $pdo->prepare("UPDATE academic_years SET is_active = 0");
    $stmt->execute();
    
    // Check if this EXACT year + semester combination exists
    $stmt = $pdo->prepare("SELECT id FROM academic_years WHERE year = ? AND semester = ?");
    $stmt->execute([$year, $semester]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Reactivate existing year+semester
        $stmt = $pdo->prepare("UPDATE academic_years SET is_active = 1 WHERE id = ?");
        $stmt->execute([$existing['id']]);
        $yearId = $existing['id'];
    } else {
        // Create new year+semester entry
        $stmt = $pdo->prepare("INSERT INTO academic_years (year, semester, is_active) VALUES (?, ?, 1)");
        $stmt->execute([$year, $semester]);
        $yearId = $pdo->lastInsertId();
    }
    
    echo json_encode(['success' => true, 'year_id' => $yearId, 'year' => $year, 'semester' => $semester]);
}

function getCurrentYear($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM academic_years WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $year = $stmt->fetch();
    
    if ($year) {
        echo json_encode(['success' => true, 'year' => $year]);
    } else {
        echo json_encode(['success' => false, 'year' => null]);
    }
}

function updateSemester($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $semester = $data['semester'];
    
    $stmt = $pdo->prepare("UPDATE academic_years SET semester = ? WHERE is_active = 1");
    $stmt->execute([$semester]);
    
    echo json_encode(['success' => true, 'semester' => $semester]);
}

// ============= ROOM FUNCTIONS =============
function createRooms($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $numRooms = $data['num_rooms'];
    
    // Get current active year
    $stmt = $pdo->prepare("SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $year = $stmt->fetch();
    
    if (!$year) {
        echo json_encode(['error' => 'No active academic year']);
        return;
    }
    
    $yearId = $year['id'];
    
    // Delete existing rooms for this year
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE year_id = ?");
    $stmt->execute([$yearId]);
    
    // Create new rooms
    $stmt = $pdo->prepare("INSERT INTO rooms (year_id, room_number, name) VALUES (?, ?, ?)");
    for ($i = 1; $i <= $numRooms; $i++) {
        $stmt->execute([$yearId, $i, "Room $i"]);
    }
    
    echo json_encode(['success' => true, 'num_rooms' => $numRooms]);
}

function getRooms($pdo) {
    // Get current active year
    $stmt = $pdo->prepare("SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $year = $stmt->fetch();
    
    if (!$year) {
        echo json_encode(['success' => true, 'rooms' => []]);
        return;
    }
    
    $yearId = $year['id'];
    
    // Get rooms with students
    $stmt = $pdo->prepare("
        SELECT r.id, r.room_number, r.name,
               s.id as student_id, s.name as student_name, s.course, s.year_level,
               ra.student_number
        FROM rooms r
        LEFT JOIN room_assignments ra ON r.id = ra.room_id
        LEFT JOIN students s ON ra.student_id = s.id
        WHERE r.year_id = ?
        ORDER BY r.room_number, ra.student_number
    ");
    $stmt->execute([$yearId]);
    $results = $stmt->fetchAll();
    
    // Organize data
    $rooms = [];
    foreach ($results as $row) {
        $roomId = $row['id'];
        if (!isset($rooms[$roomId])) {
            $rooms[$roomId] = [
                'id' => $row['id'],
                'room_number' => $row['room_number'],
                'name' => $row['name'],
                'students' => []
            ];
        }
        
        if ($row['student_id']) {
            $rooms[$roomId]['students'][] = [
                'id' => $row['student_id'],
                'name' => $row['student_name'],
                'course' => $row['course'],
                'year' => $row['year_level'],
                'number' => $row['student_number']
            ];
        }
    }
    
    echo json_encode(['success' => true, 'rooms' => array_values($rooms)]);
}

function deleteRooms($pdo) {
    $stmt = $pdo->prepare("SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $year = $stmt->fetch();
    
    if ($year) {
        $stmt = $pdo->prepare("DELETE FROM rooms WHERE year_id = ?");
        $stmt->execute([$year['id']]);
    }
    
    echo json_encode(['success' => true]);
}

// ============= STUDENT FUNCTIONS =============
function addStudent($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $name = $data['name'];
    $course = $data['course'];
    $year = $data['year'];
    $roomId = $data['room_id'];
    
    // Insert or get existing student
    $stmt = $pdo->prepare("SELECT id FROM students WHERE name = ? AND course = ? AND year_level = ?");
    $stmt->execute([$name, $course, $year]);
    $student = $stmt->fetch();
    
    if ($student) {
        $studentId = $student['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)");
        $stmt->execute([$name, $course, $year]);
        $studentId = $pdo->lastInsertId();
    }
    
    // Get next student number for this room
    $stmt = $pdo->prepare("SELECT COALESCE(MAX(student_number), 0) + 1 as next_num FROM room_assignments WHERE room_id = ?");
    $stmt->execute([$roomId]);
    $nextNum = $stmt->fetch()['next_num'];
    
    // Assign to room
    $stmt = $pdo->prepare("INSERT INTO room_assignments (room_id, student_id, student_number) VALUES (?, ?, ?)");
    $stmt->execute([$roomId, $studentId, $nextNum]);
    
    echo json_encode(['success' => true, 'student_id' => $studentId]);
}

function importStudents($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $students = $data['students'];
    $roomAssignments = $data['room_assignments'];
    
    $pdo->beginTransaction();
    
    try {
        // Clear existing assignments for current year
        $stmt = $pdo->prepare("SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1");
        $stmt->execute();
        $year = $stmt->fetch();
        
        if ($year) {
            $stmt = $pdo->prepare("DELETE ra FROM room_assignments ra INNER JOIN rooms r ON ra.room_id = r.id WHERE r.year_id = ?");
            $stmt->execute([$year['id']]);
        }
        
        // Insert students and assignments
        $studentIdMap = [];
        
        foreach ($students as $tempId => $student) {
            // Check if student exists
            $stmt = $pdo->prepare("SELECT id FROM students WHERE name = ? AND course = ? AND year_level = ?");
            $stmt->execute([$student['name'], $student['course'], $student['year']]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $studentIdMap[$tempId] = $existing['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)");
                $stmt->execute([$student['name'], $student['course'], $student['year']]);
                $studentIdMap[$tempId] = $pdo->lastInsertId();
            }
        }
        
        // Insert room assignments
        $stmt = $pdo->prepare("INSERT INTO room_assignments (room_id, student_id, student_number) VALUES (?, ?, ?)");
        foreach ($roomAssignments as $assignment) {
            $realStudentId = $studentIdMap[$assignment['temp_student_id']];
            $stmt->execute([$assignment['room_id'], $realStudentId, $assignment['student_number']]);
        }
        
        $pdo->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function removeStudent($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $roomId = $data['room_id'];
    $studentId = $data['student_id'];
    
    $stmt = $pdo->prepare("DELETE FROM room_assignments WHERE room_id = ? AND student_id = ?");
    $stmt->execute([$roomId, $studentId]);
    
    // Renumber remaining students
    $stmt = $pdo->prepare("
        SELECT ra.id, s.name 
        FROM room_assignments ra 
        JOIN students s ON ra.student_id = s.id 
        WHERE ra.room_id = ? 
        ORDER BY s.name
    ");
    $stmt->execute([$roomId]);
    $students = $stmt->fetchAll();
    
    $updateStmt = $pdo->prepare("UPDATE room_assignments SET student_number = ? WHERE id = ?");
    foreach ($students as $index => $student) {
        $updateStmt->execute([$index + 1, $student['id']]);
    }
    
    echo json_encode(['success' => true]);
}

function transferStudent($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $fromRoomId = $data['from_room_id'];
    $toRoomId = $data['to_room_id'];
    $studentId = $data['student_id'];
    
    // Remove from old room
    $stmt = $pdo->prepare("DELETE FROM room_assignments WHERE room_id = ? AND student_id = ?");
    $stmt->execute([$fromRoomId, $studentId]);
    
    // Get next number in new room
    $stmt = $pdo->prepare("SELECT COALESCE(MAX(student_number), 0) + 1 as next_num FROM room_assignments WHERE room_id = ?");
    $stmt->execute([$toRoomId]);
    $nextNum = $stmt->fetch()['next_num'];
    
    // Add to new room
    $stmt = $pdo->prepare("INSERT INTO room_assignments (room_id, student_id, student_number) VALUES (?, ?, ?)");
    $stmt->execute([$toRoomId, $studentId, $nextNum]);
    
    // Renumber both rooms
    foreach ([$fromRoomId, $toRoomId] as $roomId) {
        $stmt = $pdo->prepare("
            SELECT ra.id, s.name 
            FROM room_assignments ra 
            JOIN students s ON ra.student_id = s.id 
            WHERE ra.room_id = ? 
            ORDER BY s.name
        ");
        $stmt->execute([$roomId]);
        $students = $stmt->fetchAll();
        
        $updateStmt = $pdo->prepare("UPDATE room_assignments SET student_number = ? WHERE id = ?");
        foreach ($students as $index => $student) {
            $updateStmt->execute([$index + 1, $student['id']]);
        }
    }
    
    echo json_encode(['success' => true]);
}

function getStudents($pdo) {
    $roomId = $_GET['room_id'] ?? null;
    
    if ($roomId) {
        $stmt = $pdo->prepare("
            SELECT s.id, s.name, s.course, s.year_level 
            FROM students s
            JOIN room_assignments ra ON s.id = ra.student_id
            WHERE ra.room_id = ?
            ORDER BY s.name
        ");
        $stmt->execute([$roomId]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM students ORDER BY name");
        $stmt->execute();
    }
    
    $students = $stmt->fetchAll();
    echo json_encode(['success' => true, 'students' => $students]);
}

// ============= ARCHIVE FUNCTIONS =============
function archiveYear($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Get current active year
    $stmt = $pdo->prepare("SELECT * FROM academic_years WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $year = $stmt->fetch();
    
    if (!$year) {
        echo json_encode(['error' => 'No active year to archive']);
        return;
    }
    
    // Get all rooms and students for this year
    $stmt = $pdo->prepare("
        SELECT r.id, r.room_number, r.name,
               s.id as student_id, s.name as student_name, s.course, s.year_level,
               ra.student_number
        FROM rooms r
        LEFT JOIN room_assignments ra ON r.id = ra.room_id
        LEFT JOIN students s ON ra.student_id = s.id
        WHERE r.year_id = ?
        ORDER BY r.room_number, ra.student_number
    ");
    $stmt->execute([$year['id']]);
    $results = $stmt->fetchAll();
    
    // Organize data
    $rooms = [];
    foreach ($results as $row) {
        $roomId = $row['id'];
        if (!isset($rooms[$roomId])) {
            $rooms[$roomId] = [
                'id' => $row['room_number'],
                'name' => $row['name'],
                'students' => []
            ];
        }
        
        if ($row['student_id']) {
            $rooms[$roomId]['students'][] = [
                'id' => $row['student_id'],
                'name' => $row['student_name'],
                'course' => $row['course'],
                'year' => $row['year_level'],
                'number' => $row['student_number']
            ];
        }
    }
    
    $archiveData = [
        'year' => $year['year'],
        'semester' => $year['semester'],
        'rooms' => array_values($rooms),
        'archivedDate' => date('m/d/Y')
    ];
    
    // Always create NEW archive entry (never update existing)
    $stmt = $pdo->prepare("INSERT INTO archives (year_id, archived_data, archived_at) VALUES (?, ?, NOW())");
    $stmt->execute([$year['id'], json_encode($archiveData)]);
    
    echo json_encode(['success' => true, 'message' => 'Archive created']);
}

function getArchives($pdo) {
    $stmt = $pdo->prepare("
        SELECT a.id, a.archived_data, a.archived_at, ay.year, ay.semester
        FROM archives a
        JOIN academic_years ay ON a.year_id = ay.id
        ORDER BY a.archived_at DESC
    ");
    $stmt->execute();
    $archives = $stmt->fetchAll();
    
    $result = [];
    foreach ($archives as $archive) {
        $data = json_decode($archive['archived_data'], true);
        $result[] = $data;
    }
    
    echo json_encode(['success' => true, 'archives' => $result]);
}

function getArchiveDetails($pdo) {
    $archiveId = $_GET['archive_id'] ?? null;
    
    if (!$archiveId) {
        echo json_encode(['error' => 'Archive ID required']);
        return;
    }
    
    $stmt = $pdo->prepare("SELECT archived_data FROM archives WHERE id = ?");
    $stmt->execute([$archiveId]);
    $archive = $stmt->fetch();
    
    if ($archive) {
        $data = json_decode($archive['archived_data'], true);
        echo json_encode(['success' => true, 'archive' => $data]);
    } else {
        echo json_encode(['error' => 'Archive not found']);
    }
}
?>