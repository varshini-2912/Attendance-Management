<?php
session_start();
include("connection.php"); // Assumes $conn is your MySQLi connection
if (isset($_POST["adminlogin"])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Get user by username
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc(); // Fetch associative array
        if (($password === $row['password'])) {
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['aname'] = $row['aname'];
            header("Location: admindashboard.php");
            exit();
        } else {
            echo "<script>alert('Log In Fail');window.location='adminlogin.php';</script>";     

        }
    } else {
        echo "<script>alert('Log In Fail');window.location='adminlogin.php';</script>"; 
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
    <title>Admin Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  height: 100vh;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #249a86ff, #3d2db4ff);
  display: flex;
  justify-content: center;
  align-items: center;
  color: #2c3e50;
  overflow: hidden;
}
/*
.login-container 
{
  position: relative;
  width: 350px;
  padding: 40px 30px 50px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 2px solid transparent;
  background-clip: padding-box;
  cursor: default;
  transition: border 0.3s ease;
}

.login-container::before {
  content: "";
  position: absolute;
  top: -3px;
  left: -3px;
  right: -3px;
  bottom: -3px;
  border-radius: 22px;
  background: linear-gradient(135deg, #667eea, #764ba2, #43cea2);
  z-index: -1;
  filter: blur(8px);
  opacity: 0.8;
  transition: opacity 0.3s ease;
}

.login-container:hover::before {
  opacity: 1;
  filter: blur(12px);
}

.login-logo {
  text-align: center;
  margin-bottom: 25px;
}

.login-logo img {
  width: 85px;
  filter: drop-shadow(0 0 6px rgba(255,255,255,0.6));
  border-radius: 15px;
  background: rgba(255,255,255,0.2);
  padding: 8px;
  transition: transform 0.3s ease;
}

.login-logo img:hover {
  transform: scale(1.05);
}

h2 {
  font-weight: 600;
  font-size: 30px;
  text-align: center;
  margin-bottom: 30px;
  color: #fff;
  letter-spacing: 1.1px;
  text-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 15px 18px;
  margin: 15px 0 25px;
  border-radius: 15px;
  border: none;
  background: rgba(255, 255, 255, 0.25);
  box-shadow:
    inset 4px 4px 6px rgba(255, 255, 255, 0.6),
    inset -4px -4px 6px rgba(0, 0, 0, 0.15);
  font-size: 16px;
  color: #2c3e50;
  transition: background 0.3s ease, box-shadow 0.3s ease;
  outline: none;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}

input[type="text"]::placeholder,
input[type="password"]::placeholder {
  color: #555;
  font-weight: 400;
}

input[type="text"]:focus,
input[type="password"]:focus {
  background: rgba(255, 255, 255, 0.4);
  box-shadow:
    inset 6px 6px 8px rgba(255, 255, 255, 0.8),
    inset -6px -6px 8px rgba(0, 0, 0, 0.25);
}

.forgot-password {
  text-align: right;
  margin-top: -20px;
  margin-bottom: 25px;
  font-size: 14px;
  color: #d8e0ff;
  user-select: none;
}

.forgot-password a {
  color: #d8e0ff;
  text-decoration: none;
  font-weight: 600;
  cursor: pointer;
  transition: color 0.3s ease;
}

.forgot-password a:hover {
  color: #ffffff;
  text-decoration: underline;
}

.btn {
  width: 100%;
  padding: 15px;
  border-radius: 18px;
  border: none;
  font-size: 18px;
  font-weight: 700;
  color: #fff;
  background: linear-gradient(135deg, #43cea2, #185a9d);
  box-shadow: 0 6px 15px rgba(67, 206, 162, 0.7);
  cursor: pointer;
  transition: background 0.4s ease, box-shadow 0.4s ease, transform 0.2s ease;
  user-select: none;
  letter-spacing: 1px;
}

.btn:hover {
  background: linear-gradient(135deg, #32b583, #104a7a);
  box-shadow: 0 8px 25px rgba(50, 181, 131, 0.9);
  transform: translateY(-3px);
}

(max-width: 400px) {
  .login-container {
    width: 90vw;
    padding: 30px 20px 40px;
  }
}*/
.login-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      width: 300px;
      position: relative;
      z-index: 1;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .login-container input {
      width: 100%;
      padding: 10px;
      margin: 10px 0 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .forgot-password {
      text-align: right;
      font-size: 14px;
      margin-bottom: 15px;
    }
    .forgot-password a {
      color: #007BFF;
      text-decoration: none;
      cursor: pointer;
    }
    .forgot-password a:hover {
      text-decoration: underline;
      color: #1100ffff;
    }
    .login-container button {
      width: 100%;
      padding: 10px;
      background: #69ae4c;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    .login-container button:hover {
      background: #4cd876ff;
    }
    </style>
</head>
<body>
    <main class="login-container" role="main" aria-label="Admin login form">
    <h2>Admin Login</h2>
    <form action="adminlogin.php" method="POST">
      <input type="text" id="username" name="username" placeholder="Username" required>
      <input type="password" id="password" name="password" placeholder="Password" required>

      <div class="forgot-password">
        <a href="adminfp.php">Forgot Password?</a>
      </div>

      <button type="submit" name="adminlogin" class="btn">Submit</button>
    </form>
  </main>

</body>
</html>