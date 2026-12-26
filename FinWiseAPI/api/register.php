
<?php

header("Content-Type: application/json; charset=UTF-8");

function sendResponse($status, $message, $httpCode = 200) {
    http_response_code($httpCode);

    echo json_encode([
        "status" => $status,
        "message" => $message
    ]);

    exit;
}

try {

    require_once "../db.php";

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new Exception("Database connection is unavailable.");
    }

    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (!is_array($data)) {
        sendResponse("error", "Invalid or empty request data.", 400);
    }

    $full_name = trim($data["full_name"] ?? "");
    $email = trim($data["email"] ?? "");
    $password = $data["password"] ?? "";

    if ($full_name === "" || $email === "" || $password === "") {
        sendResponse("error", "All fields are required.", 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse("error", "Invalid email address.", 400);
    }

    if (strlen($password) < 8) {
        sendResponse("error", "Password must contain at least 8 characters.", 400);
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, password_hash)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $full_name, $email, $password_hash);

    $stmt->execute();

    $stmt->close();
    $conn->close();

    sendResponse("success", "Registration successful!");

} catch (mysqli_sql_exception $e) {

    error_log("Registration SQL error: " . $e->getMessage());

    if ($e->getCode() == 1062) {
        sendResponse("error", "Email already registered.", 409);
    }

    sendResponse("error", "Database operation failed.", 500);

} catch (Throwable $e) {

    error_log("Registration error: " . $e->getMessage());

    sendResponse("error", "Server error. Check PHP error logs.", 500);
}
?>
