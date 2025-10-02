<?php
// include config
require_once __DIR__ .'/../includes/config.php';

// Include header
$custom_js = "index.js";
require_once __DIR__.'/../includes/header.php';

?>
<?php
//messages
$error_message = '';
$success_message = '';

function checkEmpty($value){
    if (empty($value)){
        return false;
    }
    return true;
}
function validEmail($email){
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
        return false;
    }
    return true;
}
?>
<?php
if (isset($_POST['submit'])) {
  $name=trim($_POST['name']);
  $email=trim($_POST['email']);
  $message=trim($_POST['message']);
  if (checkEmpty($name) and checkEmpty($email) and checkEmpty($message)){
    if (validEmail($email)){
      $stmt = $conn->prepare("INSERT INTO contact (name, email, message) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $message);
      if ($stmt->execute()) {
        $success_message = "Message sent successfully.";
    } 
    else {
        $error_message = "Failed to insert data.";
    }
    $stmt->close();
    }
    else{
      $error_message ="correct your email";
    }

  }
  else{
    $error_message ="Fill all this feilds";
  }
}
?>

 <!--start contact form -->
 <div class="contact">
        <div class="container">
        <form method="POST" onsubmit="return validation()">
                <div class="mb-3">
                    <label for="Name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="Name" aria-describedby="emailHelp" name="name">
                    
                  </div>
                <div class="mb-3">
                  <label for="Email" class="form-label">Email address</label>
                  <input type="email" class="form-control" id="Email" aria-describedby="emailHelp" name="email">
                  
                </div>
                <div class="form-floating mb-4">
                   <textarea class="form-control " placeholder="Leave a comment here" id="floatingTextarea" name="message" ></textarea>
                   <label for="floatingInputInvalid">leave a message..</label>
                  </div>
                

                <div class="message">
                <?php if ($error_message): ?>
                    <p class="text-danger bg-danger-subtle text-center"><?= $error_message ?></p>
                <?php elseif ($success_message): ?>
                    <p class="text-success bg-success-subtle text-center"><?= $success_message ?></p>
                <?php endif; ?>
            </div>

                <button type="submit" name="submit" class="btn-main p-2" >Submit</button>
                </form>
        </div>
        
      </div>
      <!-- end contact -->


      <?php
// Include footer
require_once __DIR__.'/../includes/footer.php';
?>