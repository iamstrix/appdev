<?php 
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$name = $email = $website = $comment = $gender = "";
$nameErr = $emailErr = $websiteErr = $genderErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Sanitize
  $name = test_input($_POST["name"]);
  $email = test_input($_POST["email"]);
  $website = test_input($_POST["website"]);
  $comment = test_input($_POST["comment"]);
  $gender = isset($_POST["gender"]) ? test_input($_POST["gender"]) : "";

  // 2. Validation Logic
  if (empty($name)) {
    $nameErr = "Name is required";
  }

  if (empty($email)) {
    $emailErr = "Email is required";
  } else {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }

  if (!empty($website)) {
    if (!filter_var($website, FILTER_VALIDATE_URL)) {
      $websiteErr = "Invalid URL";
    }
  }

  // BUG FIX: Removed the logic that made comments "required" even when they weren't.
  // Also fixed the variable name (was assigning comment errors to $websiteErr).
  if (empty($gender)) {
    $genderErr = "Gender is required";
  }

  // 3. Output
  if ($nameErr === "" && $emailErr === "" && $websiteErr === "" && $genderErr === "") {
    echo "<div style='padding: 10px; background: #e0ffe0; border: 1px solid green;'>";
    echo "<strong>Success! Data Received:</strong><br>";
    echo "Name: $name <br> Email: $email <br> Website: $website <br> Comment: $comment <br> Gender: $gender";
    echo "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Form Validation</title>
  <style>
    .error { color: #FF0000; font-size: 0.9em; }
    .required { color: #FF0000; }
  </style>
</head>
<body>

  <h1>Form Submission</h1>
  <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    
    <label>Name: <span class="required">*</span></label><br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <span class="error"><?php echo $nameErr; ?></span><br><br>

    <label>E-mail: <span class="required">*</span></label><br>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error"><?php echo $emailErr; ?></span><br><br>

    <label>Website:</label><br>
    <input type="text" name="website" value="<?php echo $website; ?>">
    <span class="error"><?php echo $websiteErr; ?></span><br><br>

    <label>Comment:</label><br> 
    <textarea name="comment" rows="5" cols="40"><?php echo $comment; ?></textarea><br><br>

    <label>Gender: <span class="required">*</span></label>
    <span class="error"><?php echo $genderErr; ?></span><br>
    <input type="radio" name="gender" value="female" <?php if ($gender === "female") echo "checked"; ?>> Female
    <input type="radio" name="gender" value="male" <?php if ($gender === "male") echo "checked"; ?>> Male
    <input type="radio" name="gender" value="other" <?php if ($gender === "other") echo "checked"; ?>> Other
    <br><br>

    <input type="submit" name="submit" value="Submit">
  </form>

</body>
</html>