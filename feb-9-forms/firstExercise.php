<?php 
    function test_input($data) {
        $data = trim($data); // trim whitespace
        $data = stripslashes($data); // remove slashes
        $data = htmlspecialchars($data); // convert special chars
        return $data;
    }

    // input var
    $name = "";
    $email = "";
    $website = "";
    $comment = "";
    $gender = "";

    // error var
    $nameEr = "";
    $emailEr = "";
    $websiteEr = "";
    $commentEr = "";
    $genderEr = "";

    // check form submission method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = test_input($_POST["name"]); // use reusable function test_input
        $email = test_input($_POST["email"]);
        $website = test_input($_POST["website"]);
        $comment = test_input($_POST["comment"]);
        $gender = isset($_POST["gender"]) ? test_input($_POST["gender"]) : "";

        if (empty($_POST["name"])) {
            $nameEr = "Name is required"; // check if empty            
        } else {
            $name = test_input($_POST["name"]);
            if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
                $nameEr = "Only letters and white space allowed"; // check valid chars
            }
        }

        if (empty($_POST["email"])) {
            $emailEr = "Email is required"; // check if empty
        } else {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailEr = "Invalid email format";
            }
        }

          if (empty($_POST["website"])) {
            $websiteEr = "Website URL is required";
        } else {
            $website = test_input($_POST["website"]);
            // check if syntax is valid
            if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$website)) {
                $websiteEr = "Invalid URL";
            }
        }

        if (empty($_POST["comment"])) {
            $commentEr = "Comment is required"; // check if empty
        } else {
            $comment = test_input($_POST["comment"]);
        }

        if ($nameEr === "" && $emailEr === "" && $websiteEr === "" && $genderEr === "" && $commentEr === "") {
            echo "soksis<br><br>Name: $name <br>Email: $email<br>Website: $website<br>Comment: $comment<br>Gender: $gender";
        }
        
        if (empty($_POST["gender"])) {
            $genderEr = "Gender is required"; // check if nothing is checked
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .error {
            color: red;
        }
        .required {
            color: red;
        }
    </style>
</head>
<body>
    <h1>PHP Form Validation Example</h1>

    <form method = "post" action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

        <label>Name: <span class = "required">*</span><label><br><br>
        <input type = "text" name = "name" value = "<?php echo $name; ?>">
        <span class = "error"><?php echo $nameEr; ?></span><br><br>

        <label>Email: <span class = "required">*</span><label><br><br>
        <input type = "text" name = "email" value = "<?php echo $email; ?>">
        <span class = "error"><?php echo $emailEr; ?></span><br><br>

        <label>Website: <span class = "required">*</span></label><br><br>
        <input type = "text" name = "website" value = "<?php echo $website; ?>">
        <span class = "error"><?php echo $websiteEr; ?></span><br><br>

        <label>Comment: <span class = "required">*</span></label><br><br>
        <textarea name = "comment" rows = "3" cols = "50"><?php echo $comment; ?></textarea><br><br>
        <span class = "error"><?php echo $commentEr; ?></span><br><br>

        <label>Gender: <span class = "required">*</span></label><br><br>
        <input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked"; ?>>Female
        <input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked"; ?>>Male
        <input type="radio" name="gender" value="other" <?php if ($gender == "other") echo "checked"; ?>>Other
        <span class="error">* <?php echo $genderEr;?></span><br><br>

        <input type = "submit" name = "submit" value = "Submit">
</body>
</html>