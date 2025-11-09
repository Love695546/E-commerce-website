<?php include 'components/header.php'; ?>
<?php
// session_start();

// Handle registration submission
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $name = trim($_POST['name'] ?? '');
//     $email = trim($_POST['email'] ?? '');
//     $password = $_POST['password'] ?? '';
//     $confirm = $_POST['confirm_password'] ?? '';

//     if (!$name || !$email || !$password || !$confirm) {
//         $_SESSION['message'] = ['type' => 'error', 'text' => 'Please fill all fields!'];
//     } elseif ($password !== $confirm) {
//         $_SESSION['message'] = ['type' => 'error', 'text' => 'Passwords do not match!'];
//     } else {
//         // TODO: Add database save logic here
//         $_SESSION['message'] = ['type' => 'success', 'text' => 'Registered successfully!'];
//     }

//     header("Location: register.php");
//     exit();
// }
// ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* --- Container & Body --- */
body {
    font-family: 'Poppins', sans-serif;
    background: #f1f3f6;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}
.register-box {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 450px;
}
.register-box h2 {
    margin-bottom: 25px;
    color: #111;
    font-weight: 600;
}
/* --- Form Inputs & Button --- */
.register-box form input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}
.register-box form button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: linear-gradient(135deg,#6a11cb,#2575fc);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}
.register-box form button:hover {
    transform: scale(1.02);
}
/* --- Link --- */
.register-box .link {
    margin-top: 15px;
    text-align: center;
}
.register-box .link a {
    color: #6a11cb;
    text-decoration: none;
    font-weight: 500;
}
@media (max-width: 500px) {
    .register-box {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>

<div class="register-box">
    <h2>Create Your Account</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <div class="link">
        Already have an account? <a href="login.php">Sign In</a>
    </div>
</div>

<script>
// SweetAlert2 functions
function showSuccess(message){
    Swal.fire({icon:'success',title:'Success',text:message,timer:2000,showConfirmButton:false});
}
function showError(message){
    Swal.fire({icon:'error',title:'Oops',text:message,timer:2000,showConfirmButton:false});
}

// PHP session messages
<?php
if(isset($_SESSION['message'])){
    $type = $_SESSION['message']['type'];
    $text = $_SESSION['message']['text'];
    echo $type === 'success' ? "showSuccess('{$text}');" : "showError('{$text}');";
    unset($_SESSION['message']);
}
?>
</script>

<?php include 'components/footer.php'; ?>
