<?php

session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    $name     = $_POST['name'];
    $surname  = $_POST['surname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $checkEmail = $conn->query("SELECT * FROM users WHERE Email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email already exists!";
        $_SESSION['active_form'] = "register";
    } else {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $resultInsert = $conn->query(
            "INSERT INTO users (Name, Surname, Email, Password, Role)
             VALUES ('$name', '$surname', '$email', '$passwordHash', '$role')"
        );

        if (!$resultInsert) {
            die("Insert failed: " . $conn->error);
        }
    }

    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE Email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['Password'])) {

            $_SESSION['userID'] = $user['userID'];
            $_SESSION['name']  = $user['Name'];
            $_SESSION['email'] = $user['Email'];
            $_SESSION['role']  = $user['Role'];

            if ($user['Role'] === 'Administrator') {
                header("Location: manager_page.php");
            } elseif ($user['Role'] === 'Dispatcher') {
                header("Location: dispatcher_page.php");
            } else {
                header("Location: operator_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';

    header("Location: index.php");
    exit();
}
