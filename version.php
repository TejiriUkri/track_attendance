<!DOCTYPE html>
<html>
<head>
	<title></title>
	<!-- Add this code within the <head> section of your HTML -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  // Hide the session message after 3 seconds (3000 milliseconds)
  setTimeout(function() {
    $('.session-message').fadeOut('slow', function() {
      // Remove the message element from the DOM
      $(this).remove();
    });
  }, 3000);
});
</script>

</head>
<body>

<?php 

echo "Php Version " . phpversion();

// Set the session message
$_SESSION['message'] = 'Your success message or error message';

// Redirect back to the page where the message will be displayed
// header('Location: version.php');
// exit();

?>

<!-- Display the session message -->
<div class="session-message">
  <?php
  // Check if the session message exists and display it
  if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    // Unset or clear the session message
    unset($_SESSION['message']);
  }
  ?>
</div>


</body>
</html>