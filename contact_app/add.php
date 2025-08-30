
<?php 
session_start();

include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";

    if($conn->query($sql)=== TRUE){
         header("Location: index.php?success=1");
         exit;
    }else{
        echo "Error: " . $conn->error;
    }
}

?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https:cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">

    <div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="card p-4 shadow" style="width: 400px;">
    <h2 class="text-center">Add Contact</h2>

    <div class="position-absolute mt-1" >
        <a href="index.php" class="btn btn-primary btn-sm"><i class="mdi mdi-home"></i></a>
    </div>
   
    <!-- form here -->

            <form action="add.php" method="post" class="p-4">
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone:</label>
                <input type="text" id="phone" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message:</label>
                <textarea id="message" name="message" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
            </form>


  </div>
</div>