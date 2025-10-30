<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ------------------ LOAD WORDPRESS CONFIG ------------------
require_once($_SERVER['DOCUMENT_ROOT'].'/wp-config.php');

// ------------------ DATABASE CONNECTION ------------------
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['error' => 'DB connection failed: ' . $conn->connect_error]);
    exit;
}

// ------------------ CREATE TABLE IF NOT EXISTS ------------------
global $table_prefix;
$table = $table_prefix . 'running_pops_api_user';

$conn->query("
    CREATE TABLE IF NOT EXISTS `$table` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `nickname` VARCHAR(255) NOT NULL UNIQUE,
        `count` INT(11) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
");

// ------------------ READ INPUT ------------------
$input = json_decode(file_get_contents('php://input'), true);
$nickname = isset($_GET['nickname']) ? $_GET['nickname'] : (isset($input['nickname']) ? $input['nickname'] : null);
$count = isset($input['count']) ? (int)$input['count'] : null;

// ------------------ HANDLE REQUEST ------------------
switch ($_SERVER['REQUEST_METHOD']) {

    // ---------- CREATE OR UPDATE ----------
    case 'POST':
        if (!$nickname) {
            echo json_encode(['error' => 'Nickname is required']);
            break;
        }

        $escaped_nickname = $conn->real_escape_string($nickname);

        // Check if user exists
        $res = $conn->query("SELECT * FROM $table WHERE LOWER(nickname)=LOWER('$escaped_nickname')");
        if ($res && $res->num_rows > 0) {
            // Update count if provided
            if ($count !== null) {
                $conn->query("UPDATE $table SET count=$count WHERE LOWER(nickname)=LOWER('$escaped_nickname')");
            }
            echo json_encode(['message' => 'User updated successfully']);
        } else {
            // Create new user
            $sql = "INSERT INTO $table (nickname, count) VALUES ('$escaped_nickname', ".($count ?? 0).")";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['message' => 'User created successfully']);
            } else {
                echo json_encode(['error' => $conn->error]);
            }
        }
        break;

    // ---------- READ ----------
    case 'GET':
        if ($nickname) {
            $sql = "SELECT * FROM $table WHERE LOWER(nickname)=LOWER('".$conn->real_escape_string($nickname)."')";
        } else {
            $sql = "SELECT * FROM $table";
        }
        $res = $conn->query($sql);
        $users = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $users[] = $row;
            }
        }
        echo json_encode($users);
        break;

    // ---------- UPDATE ----------
    case 'PUT':
        if (!$nickname || $count === null) {
            echo json_encode(['error' => 'Nickname and count are required for update']);
            break;
        }
        $sql = "UPDATE $table SET count=$count WHERE LOWER(nickname)=LOWER('".$conn->real_escape_string($nickname)."')";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['message' => 'User updated successfully']);
        } else {
            echo json_encode(['error' => $conn->error]);
        }
        break;

    // ---------- DELETE ----------
    case 'DELETE':
        if (!$nickname) {
            echo json_encode(['error' => 'Nickname is required for delete']);
            break;
        }
        $sql = "DELETE FROM $table WHERE LOWER(nickname)=LOWER('".$conn->real_escape_string($nickname)."')";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['message' => 'User deleted successfully']);
        } else {
            echo json_encode(['error' => $conn->error]);
        }
        break;

    default:
        echo json_encode(['error' => 'Invalid request method']);
        break;
}

$conn->close();
?>
