<?php
include 'db.php';

$id = $_GET['id'];  //gets the ID

$sql = "SELECT * FROM contact WHERE id = $id";  //querry
$result = $conn->query($sql);   //stores the ID

if($result->num_rows > 0){  //checks if the ID was found

    $contact = $result->fetch_assoc(); //fetch the row

}else{
    echo "No ID was found";
}


if(isset($_POST['update'])){        //get the data when submitting
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    //query to updated
    $sql = "UPDATE contact          
            SET name = '$name', email = '$email', phone = '$phone', message = '$message'
            WHERE id =  $id";

    //checks if the query is success
    if($conn->query($sql)=== TRUE){
        header("Location: index.php?success=0");
        exit;
    }else{
        echo 'Error updating record: ' . $conn->error;
    }
}


?>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https:cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">

<div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="card p-4 shadow" style="width: 400px;">
    <h2 class="text-center">Edit Contact</h2>

    <div class="position-absolute mt-1" >
        <a href="index.php" class="btn btn-primary btn-sm"><i class="mdi mdi-arrow-left"></i></a>
    </div>

    <form action="" method="post" class="p-4">
      <div class="mb-3">
        <label for="name" class="form-label">Name:</label>
        <input type="text" id="name" name="name" class="form-control" 
               value="<?= htmlspecialchars($contact['name']); ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" id="email" name="email" class="form-control"
               value="<?= htmlspecialchars($contact['email']); ?>">
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone:</label>
        <input type="text" id="phone" name="phone" class="form-control"
               value="<?= htmlspecialchars($contact['phone']); ?>">
      </div>

      <div class="mb-3">
        <label for="message" class="form-label">Message:</label>
        <textarea id="message" name="message" class="form-control" rows="3"><?= htmlspecialchars($contact['message']); ?></textarea>
      </div>

      <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
    </form>
  </div>
</div>
