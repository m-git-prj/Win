<?php
$firstName = '';
$lastName = '';
$email = '';

$errors = [
    'firstNameError' => '',
    'lastNameError' => '',
    'emailError' => '',
];

if (isset($_POST['submit'])) {
    if (empty($_POST['firstName'])) {
        $errors['firstNameError'] = 'يرجى إدخال الاسم الأول';
    } else {
        $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    }

    if (empty($_POST['lastName'])) {
        $errors['lastNameError'] = 'يرجى إدخال الاسم الأخير';
    } else {
        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    }
    
    if (empty($_POST['email'])) {
        $errors['emailError'] = 'يرجى إدخال البريد الإلكتروني';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'يرجى إدخال بريد إلكتروني صحيح';  
    } else {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
    }

    if (!array_filter($errors)) {
        $sql = "INSERT INTO users(firstName, lastName, email) VALUES ('$firstName', '$lastName', '$email')";
        
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit();
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    }
}
?>
