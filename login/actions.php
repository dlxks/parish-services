<?php
ob_start();
// session_start();
require_once('../config.php');

// Get the current date and time in the Philippine timezone
$current_date = date('Y-m-d H:i:s');

// User Registration
if (isset($_POST['register'])) {

    // Data from POST
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($conn, $_POST['phonenumber']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Secure password
    $hash_password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash the password using the default algorithm

    // Static Data
    $role = "customer";
    $status = "pending";

    // Check if email exists
    $chk_email_stmt = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' OR phone_number = '$phonenumber'");
    $chk_email_res = mysqli_fetch_assoc($chk_email_stmt);

    if (mysqli_num_rows($chk_email_stmt) > 0) {
        // Check if Email exists
        $message = "The E-mail or Phone Number you entered already belongs to another account.";
        setcookie('err_message', $message, time() + 15, '/');
        setcookie('message_class', 'alert-danger', time() + 15, '/');
        header("location: register.php");
        exit();
    } else {

        // If no error
        $stmt = "INSERT INTO users (first_name, middle_name, last_name, phone_number, email, address, password) 
            VALUES ('$firstname', '$middlename', '$lastname', '$phonenumber', '$email', '$address', '$hash_password')";
        $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        $message = "Account has been created. Please Sign in!";
        setcookie('message', $message, time() + 15, '/');
        setcookie('message_class', 'alert-success', time() + 15, '/');
        header("location: index.php");
        exit();
    }
}

// User Login
if (isset($_POST['login'])) {

    // Data from POST
    $userinfo = mysqli_real_escape_string($conn, $_POST['userinfo']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (empty($userinfo) || empty($password)) {
        $message = "Please enter your registered email or phone number and password";
        setcookie('message', $message, time() + 15, '/');
        setcookie('message_class', 'alert-danger', time() + 15, '/');
        header("location: index.php");
    } else {
        // Query the database for the user's credentials
        $stmt = "SELECT * FROM users WHERE email='$userinfo' or phone_number='$userinfo' LIMIT 1";
        $res = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        // Query the database for the staff's credentials
        $staff_stmt = "SELECT * FROM staffs WHERE email='$userinfo' or phone_number='$userinfo' LIMIT 1";
        $staff_res = mysqli_query($conn, $staff_stmt) or die(mysqli_error($conn));

        // If the user is found and the password is correct
        if (mysqli_num_rows($res) == 1) {
            $row = mysqli_fetch_assoc($res);

            $hashed_password = $row["password"];
            $verify = password_verify($password, $hashed_password);

            if ($verify) {

                //For generating session ID == student_id
                session_regenerate_id();
                $_SESSION["userinfo"] = $row["email"];
                $_SESSION["user_id"] = $row["id"];

                // Set the remember token if the user selected the "remember me" option
                if (isset($_POST["remember"])) {
                    $remember = mysqli_real_escape_string($conn, $_POST['remember']);

                    $token = bin2hex(random_bytes(16)); // Generate a random 32-character hexadecimal string
                    $expire = time() + (60 * 60 * 2); // Set the expiration time to 2 hours from now
                    setcookie("remember_token", $token, $expire, "/", "", true, true); // Set the cookie with HTTP-only and secure flags
                    $query = "UPDATE users SET remember_token='$token', remember_token_expiry='$expire' WHERE id={$row['id']}";
                    mysqli_query($conn, $query);
                }

                session_write_close();

                // Redirect to home page
                if ($row['role'] == "customer") {
                    header("Location: ../customer");
                    exit();
                } else {
                    header("Location: ../index.php");
                    exit();
                }
                exit();
            } else {
                $message = "The password you entered is incorrect. Please try again.";
                setcookie('message', $message, time() + 15, '/');
                setcookie('message_class', 'alert-danger', time() + 15, '/');
                header("location: index.php");
                exit();
            }
        } elseif (mysqli_num_rows($staff_res) == 1) { // If the staff is found and the password is correct
            $row = mysqli_fetch_assoc($staff_res);

            $hashed_password = $row["password"];
            $verify = password_verify($password, $hashed_password);

            if ($verify) {

                //For generating session ID == student_id
                session_regenerate_id();
                $_SESSION["userinfo"] = $row["email"];
                $_SESSION["staff_id"] = $row["id"];

                // Set the remember token if the user selected the "remember me" option
                if (isset($_POST["remember"])) {
                    $remember = mysqli_real_escape_string($conn, $_POST['remember']);

                    $token = bin2hex(random_bytes(16)); // Generate a random 32-character hexadecimal string
                    $expire = time() + (60 * 60 * 2); // Set the expiration time to 2 hours from now
                    setcookie("remember_token", $token, $expire, "/", "", true, true); // Set the cookie with HTTP-only and secure flags
                    $query = "UPDATE staffs SET remember_token='$token', remember_token_expiry='$expire' WHERE id={$row['id']}";
                    mysqli_query($conn, $query);
                }

                session_write_close();

                // Redirect to home page
                if ($row['role'] == "admin" || $row['role'] == "staff") {
                    header("Location: ../admin");
                    exit();
                } else {
                    header("Location: ../index.php");
                    exit();
                }
                exit();
            } else {
                $message = "The password you entered is incorrect. Please try again.";
                setcookie('message', $message, time() + 15, '/');
                setcookie('message_class', 'alert-danger', time() + 15, '/');
                header("location: index.php");
                exit();
            }
        } else {
            $message = "Please enter correct email or password";
            setcookie('message', $message, time() + 15, '/');
            setcookie('message_class', 'alert-danger', time() + 15, '/');
            header("location: index.php");
        }
    }
}
