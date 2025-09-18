<?php
include 'db.php'; // change this to config.php if your DB file is named that

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = isset($_POST['role']) ? mysqli_real_escape_string($conn, $_POST['role']) : 'customer';

    // Validate allowed roles
    $allowed_roles = ['admin', 'staff', 'customer'];
    if (!in_array($role, $allowed_roles)) {
        $role = 'customer';
    }

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (empty($username)) $errors[] = "Username is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    // Check for duplicates
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' OR username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $errors[] = "Email or Username already exists.";
    }

    // Insert user if no errors
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO userss (email, username, password, role) 
                  VALUES ('$email', '$username', '$hashed', '$role')";

        if (mysqli_query($conn, $query)) {
            $success = "Registration successful! <a href='login.php' class='text-blue-600 underline'>Login here</a>.";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-4 text-center">Register</h2>

        <?php if ($success): ?>
            <div class="mb-4 text-green-600"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="mb-4 text-red-600">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-4">
            <input type="email" name="email" placeholder="Email" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring"
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

            <input type="text" name="username" placeholder="Username" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring"
                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

            <input type="password" name="password" placeholder="Password" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring">

            <input type="password" name="confirm_password" placeholder="Confirm Password" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring">

            <select name="role" required
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring">
                <option value="">Select Role</option>
                <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="staff" <?= (isset($_POST['role']) && $_POST['role'] == 'staff') ? 'selected' : '' ?>>Staff</option>
                <option value="customer" <?= (isset($_POST['role']) && $_POST['role'] == 'customer') ? 'selected' : '' ?>>Customer</option>
            </select>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Register</button>
        </form>

        <p class="mt-4 text-center text-sm">
            Already have an account? <a href="login.php" class="text-blue-600 underline">Login here</a>
        </p>
    </div>
</body>
</html>
