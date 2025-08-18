<?php
$conn = new mysqli("localhost", "root", "", "trycrud");
if ($conn->connect_error) die("Connection failed! " . $conn->connect_error);


require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// CREATE
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $photoname = "";

    if (!empty($_FILES['photo']['name'])) {
        $original = basename($_FILES['photo']['name']);
        $photoname = time() . "_" . $original;


        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoname);

    }

    $conn->query("INSERT INTO data (name, email, address, photo) VALUES ('$name', '$email', '$address', '$photoname')");
        $mail = new PHPMailer(true);

  try {
    //Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
    $mail->SMTPAuth = true;
    $mail->Username =  'mm29314782@gmail.com';
    $mail->Password = 'vzcg pfcz qvqj kbty';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587; 
    
    $mail->setFrom('mm29314782@gmail.com', 'Aptech Learning');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'SRO Report';

    $mail->Body = "

<h4>
  Dear $name,
</h4>

<p>Your Report is not Good in 
<p>Now you come tomorrow with parents</p>
<br>
<p>Best regards, <br> M.Hassan</p>

";
$mail->send();

    

  }
  catch (Exception $e) {
  echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";  

}




    }


    $stmt = $conn->prepare("INSERT INTO data (name, email, address, photo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $address, $photoname);
 


// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM data WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// EDIT
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM data WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultEdit = $stmt->get_result();
    $editData = $resultEdit->fetch_assoc();
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $photoname = $editData['photo']; // keep old photo by default

    if (!empty($_FILES['photo']['name'])) {
        $original = basename($_FILES['photo']['name']);
        $newname = time() . "_" . $original;

        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $newname);
        $photoname = $newname;
    }

}

$result = $conn->query("SELECT * FROM data");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">PHP CRUD</h2>
    <div class="card p-4 mb-4">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="<?php echo $editData['name'] ?? ''; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="<?php echo $editData['email'] ?? ''; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" value="<?php echo $editData['address'] ?? ''; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control">
                <?php if (!empty($editData['photo'])) : ?>
                    <img src="uploads/<?php echo $editData['photo']; ?>" width="80" alt="Photo" class="mt-2">
                <?php endif; ?>
            </div>
            <button type="submit" name="<?php echo isset($editData) ? 'update' : 'save'; ?>" class="btn btn-<?php echo isset($editData) ? 'warning' : 'primary'; ?>">
                <?php echo isset($editData) ? 'Update' : 'Save'; ?>
            </button>
        </form>
    </div>

    <div class="card">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Photo</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td>
                            <?php if (!empty($row['photo'])) : ?>
                                <img src="uploads/<?php echo $row['photo']; ?>" width="100" alt="Photo">
                            <?php else : ?>
                                No photo
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
