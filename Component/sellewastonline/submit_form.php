<?php
// database_config.php (Create this file with your database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ewaste_requests";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $collectionType = mysqli_real_escape_string($conn, $_POST["collectionType"]);
    $preferredDate = mysqli_real_escape_string($conn, $_POST["preferredDate"]);
    $containsData = mysqli_real_escape_string($conn, $_POST["containsData"]);
    $businessName = mysqli_real_escape_string($conn, $_POST["businessName"]);
    $notes = mysqli_real_escape_string($conn, $_POST["notes"]);

    // Handle E-Waste Items (arrays)
    $itemTypes = $_POST["itemType"];
    $quantities = $_POST["quantity"];
    $items = [];
    for ($i = 0; $i < count($itemTypes); $i++) {
        $itemType = mysqli_real_escape_string($conn, $itemTypes[$i]);
        $quantity = intval($quantities[$i]); // Ensure quantity is an integer
        $items[] = ["type" => $itemType, "quantity" => $quantity];
    }
    $itemsJson = json_encode($items); // Store items as JSON

    // Handle "How did you hear about us?" (checkboxes)
    $sources = isset($_POST["source"]) ? $_POST["source"] : []; // Check if source is set
    $sourcesJson = json_encode($sources); // Store sources as JSON

    // Handle file uploads (optional)
    $photoPaths = [];
    if (isset($_FILES["photo"]) && !empty($_FILES["photo"]["name"][0])) {
        $totalFiles = count($_FILES["photo"]["name"]);
        for ($i = 0; $i < $totalFiles; $i++) {
            $fileName = $_FILES["photo"]["name"][$i];
            $fileTmpName = $_FILES["photo"]["tmp_name"][$i];
            $fileError = $_FILES["photo"]["error"][$i];

            if ($fileError === 0) {
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExt = ["jpg", "jpeg", "png"];

                if (in_array($fileExt, $allowedExt)) {
                    $newFileName = uniqid("", true) . "." . $fileExt;
                    $fileDestination = "uploads/" . $newFileName; // Create an 'uploads' directory
                    move_uploaded_file($fileTmpName, $fileDestination);
                    $photoPaths[] = $fileDestination;
                }
            }
        }
    }
    $photoPathsJson = json_encode($photoPaths);

    // Insert data into the database
    $sql = "INSERT INTO ewaste_requests (name, email, phone, address, collection_type, preferred_date, ewaste_items, contains_data, business_name, notes, sources, photos) VALUES ('$name', '$email', '$phone', '$address', '$collectionType', '$preferredDate', '$itemsJson', '$containsData', '$businessName', '$notes', '$sourcesJson', '$photoPathsJson')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        // Optionally, redirect to a confirmation page
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>