<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");

require 'config.php';

function clean($conn, $field)
{
    return trim($_POST[$field] ?? '');
}

function createStudent($conn)
{
    $fullname = clean($conn, 'fullname');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');

    if ($fullname == "" || $password == "") {
        return [
            "status" => false,
            "message" => "Full name and password is required"
        ];
    }

    $check = $conn->query("SELECT ID FROM Students WHERE FULLNAME = '$fullname'");

    if ($check->num_rows > 0) {
        return [
            "status" => false,
            "message" => "Student Already Exists"
        ];
    }

    $sql = "INSERT INTO Students(FULLNAME,PASSWORD,phone) VALUES ('$fullname',PASSWORD('$password'),'$phone')";

    if ($conn->query($sql)) {
        return [
            "status" => true,
            "message" => "Student Registration successful",
            "data" => ["id" => $conn->insert_id]
        ];
    }

    return [
        "status" => false,
        "message" => "Registration failed"
    ];
}

function getAllStudents($conn)
{
    $sql = "SELECT * FROM Students order by ID";

    $result = $conn->query($sql);

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    return [
        "status" => true,
        "message" => count($students) . " Students retrieved successfully",
        "data" => $students
    ];
}

function getStudentById($conn)
{
    $id = clean($conn, 'id');

    if ($id == '') {
        return [
            "status" => false,
            "message" => "Student ID is required"
        ];
    }

    $sql = "SELECT * FROM Students WHERE ID = '$id'";

    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Student not found",
            "data" => []
        ];
    }

    return [
        "status" => true,
        "message" => "Student Found",
        "data" => $result->fetch_assoc()
    ];
}

function readname($conn)
{
    $fullname = clean($conn, 'fullname');

    $sql = "SELECT ID, FULLNAME, phone FROM Students WHERE FULLNAME LIKE '%$fullname%'";

    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        return [
            "status" => false,
            "message" => "students not found",
            "data" => []
        ];
    }

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    return [
        "status" => true,
        "message" => $result->num_rows . " Students found",
        "data" => $students
    ];
}

function updateStudent($conn)
{
    $id = clean($conn, 'id');
    $fullname = clean($conn, 'fullname');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');

    if ($id == '') {
        return [
            "status" => false,
            "message" => "Student ID is required"
        ];
    }

    $check = $conn->query("SELECT ID FROM Students WHERE ID = '$id'");

    if ($check->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Student not found"
        ];
    }

    $sql = "UPDATE Students SET FULLNAME = '$fullname', PASSWORD = PASSWORD('$password'), phone = '$phone' WHERE ID = '$id'";

    if ($conn->query($sql)) {
        return [
            "status" => true,
            "message" => "Student Updated Successfully"
        ];
    }

    return [
        "status" => false,
        "message" => "Student Update Failed"
    ];
}

function deleteStudent($conn)
{
    $id = clean($conn, 'id');

    if ($id == '') {
        return [
            "status" => false,
            "message" => "Student ID is required"
        ];
    }

    $check = $conn->query("SELECT ID FROM Students WHERE ID = '$id'");

    if ($check->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Student not found"
        ];
    }

    $sql = "DELETE FROM Students WHERE ID = '$id'";

    if ($conn->query($sql)) {
        return [
            "status" => true,
            "message" => "Student deleted successfully"
        ];
    }

    return [
        "status" => false,
        "message" => "Failed to delete student"
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action == 'getallstd') {

        $response = getAllStudents($conn);

        echo json_encode([
            "All Students" => $response,
        ], JSON_PRETTY_PRINT);
    }

    if ($action == 'createdstd') {

        $response = createStudent($conn);

        echo json_encode([
            "Registration" => $response,
        ], JSON_PRETTY_PRINT);
    }

    if ($action == 'getonestd') {

        $response = getStudentById($conn);

        echo json_encode([
            "Student Details" => $response,
        ], JSON_PRETTY_PRINT);
    }

    if ($action == 'updatestd') {

        $response = updateStudent($conn);

        echo json_encode([
            "Student Updated" => $response,
        ], JSON_PRETTY_PRINT);
    }

    if ($action == 'deletestd') {

        $response = deleteStudent($conn);

        echo json_encode([
            "Student Deleted" => $response,
        ], JSON_PRETTY_PRINT);

    } elseif ($action == 'readname') {

        $response = readname($conn);

        echo json_encode([
            "Students By Name" => $response,
        ], JSON_PRETTY_PRINT);
    }
}

?>