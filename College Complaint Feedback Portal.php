CREATE DATABASE college_complaint;
USE college_complaint;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role ENUM('student','admin') DEFAULT 'student'
);

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    category VARCHAR(50),
    complaint TEXT,
    status VARCHAR(30) DEFAULT 'Pending',
    response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(name,email,password,role)
VALUES('Admin','admin@gmail.com','admin','admin');


<?php
session_start();
$con = mysqli_connect("localhost","root","","college_complaint");

/* LOGIN */
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];
    $q=mysqli_query($con,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($q)>0){
        $row=mysqli_fetch_assoc($q);
        $_SESSION['uid']=$row['id'];
        $_SESSION['role']=$row['role'];
    }
}

/* REGISTER */
if(isset($_POST['register'])){
    mysqli_query($con,"INSERT INTO users(name,email,password)
    VALUES('$_POST[name]','$_POST[email]','$_POST[password]')");
}

/* LOGOUT */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
}

/* SUBMIT COMPLAINT */
if(isset($_POST['submit_complaint'])){
    mysqli_query($con,"INSERT INTO complaints(user_id,category,complaint)
    VALUES($_SESSION[uid],'$_POST[category]','$_POST[complaint]')");
}

/* ADMIN UPDATE */
if(isset($_POST['update_status'])){
    mysqli_query($con,"UPDATE complaints SET
    status='$_POST[status]',
    response='$_POST[response]'
    WHERE id=$_POST[cid]");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>College Complaint Portal</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">

<h2 class="text-center">College Complaint / Feedback Portal</h2>

<?php if(!isset($_SESSION['uid'])){ ?>

<!-- LOGIN -->
<form method="post">
<input class="form-control" name="email" placeholder="Email" required><br>
<input class="form-control" name="password" placeholder="Password" required><br>
<button class="btn btn-primary" name="login">Login</button>
</form>

<hr>

<!-- REGISTER -->
<form method="post">
<input class="form-control" name="name" placeholder="Name" required><br>
<input class="form-control" name="email" placeholder="Email" required><br>
<input class="form-control" name="password" placeholder="Password" required><br>
<button class="btn btn-success" name="register">Register</button>
</form>

<?php } else { ?>

<a href="?logout=1" class="btn btn-danger float-right">Logout</a>

<?php if($_SESSION['role']=='student'){ ?>

<!-- STUDENT PANEL -->
<h4>Submit Complaint / Feedback</h4>
<form method="post">
<select class="form-control" name="category">
<option>Academic</option>
<option>Infrastructure</option>
<option>Examination</option>
<option>Other</option>
</select><br>
<textarea class="form-control" name="complaint" placeholder="Enter your complaint" required></textarea><br>
<button class="btn btn-warning" name="submit_complaint">Submit</button>
</form>

<h4 class="mt-4">My Complaints</h4>
<?php
$q=mysqli_query($con,"SELECT * FROM complaints WHERE user_id=$_SESSION[uid]");
while($row=mysqli_fetch_assoc($q)){
echo "<div class='border p-2 mb-2'>
<b>Category:</b> $row[category]<br>
<b>Complaint:</b> $row[complaint]<br>
<b>Status:</b> $row[status]<br>
<b>Response:</b> $row[response]
</div>";
}
?>

<?php } else { ?>

<!-- ADMIN PANEL -->
<h4>All Complaints</h4>

<?php
$q=mysqli_query($con,"SELECT c.*,u.name FROM complaints c
JOIN users u ON c.user_id=u.id ORDER BY created_at DESC");

while($row=mysqli_fetch_assoc($q)){
?>
<form method="post" class="border p-2 mb-3">
<b>Student:</b> <?php echo $row['name']; ?><br>
<b>Category:</b> <?php echo $row['category']; ?><br>
<b>Complaint:</b> <?php echo $row['complaint']; ?><br>

<select class="form-control" name="status">
<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>
</select><br>

<textarea class="form-control" name="response" placeholder="Admin Response"></textarea><br>
<input type="hidden" name="cid" value="<?php echo $row['id']; ?>">
<button class="btn btn-success" name="update_status">Update</button>
</form>
<?php } ?>

<?php } } ?>

</body>
</html>
