<?php
session_start();

$error_message = ""; // Variable to store login error messages

// Check if the form has been submitted
if (isset($_POST['submit'])) {

    $servername = "localhost";
    $username_db = "root"; // Renamed to avoid conflict with form username
    $password_db = "";   // Renamed to avoid conflict with form password
    $dbname = "registration";

    // Create connection
    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    // Check connection
    if ($conn->connect_error) {
        // Use a more user-friendly error message for the public
        die("There was a problem connecting to the database. Please try again later.");
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the submitted password to match the hashed password in the database
    $password_hashed = hash('sha256', $password);

    // Prepare SQL statement to fetch student details
    $sql = "SELECT * FROM studentslist WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password_hashed);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Login successful
        $row = $result->fetch_assoc();

        // Store user details in session
        $_SESSION['username'] = $row['username'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['semester'] = $row['semester'];
        $_SESSION['course'] = $row['course'];
        $_SESSION['adm_year'] = $row['adm_year'];
        $_SESSION['dob'] = $row['dob'];
        $_SESSION['address'] = $row['address'];
        $_SESSION['district'] = $row['district'];
        $_SESSION['state'] = $row['state'];
        $_SESSION['country'] = $row['country'];
        $_SESSION['pincode'] = $row['pincode'];

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        // Login failed - set the error message
        $error_message = "Invalid username or password. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        .login-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Student Portal Login 🧑‍🎓</h2>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="submit" class="btn-submit">Login</button>
        </form>
    </div>

</body>
</html>