<?php
    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cathealth";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
     // Get form data and sanitize input
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $addr = mysqli_real_escape_string($conn, $_POST['addr']);
    $radio_button = mysqli_real_escape_string($conn, $_POST['radio_button']);
    $dropdown = mysqli_real_escape_string($conn, $_POST['dropdown']);
    $timee = mysqli_real_escape_string($conn, $_POST['timee']);
    $adults = mysqli_real_escape_string($conn, $_POST['adults']);
    $cat_breed= mysqli_real_escape_string($conn, $_POST['cat_breed']);
    $cat_age = mysqli_real_escape_string($conn, $_POST['cat_age']);
    
// Prepare and bind the INSERT statement
    $sql ="INSERT INTO Booking_form (name, email, phone, addr, radio_button,
dropdown, timee, adults, cat_breed, cat_age) VALUES ('$name', '$email', '$phone', '$addr', '$radio_button', '$dropdown', '$timee', '$adults', '$cat_breed', '$cat_age')";

    


    // Execute the statement and close the connection
     if (mysqli_query($conn, $sql)) {
        echo "Data added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

}
    mysqli_close($conn);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking A Form for Cat Spa</title>
<link rel="stylesheet" href="style.css">
<script type="text/javascript">
            function showMessage() {
                alert("Your Booking is Confirmed.Team Member will Contact you soon");
            }
        </script>
</head>
<body background="https://img.freepik.com/free-vector/abstract-watercolor-background_23-2149038179.jpg?w=2000">
<div class="container">
    <p><h1><center>Booking A Form for Dog Spa</center></h1><p>
    <form method="post">
        <label>Name:</label><br>
        <input type="text" name="name" required><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br>

        <label>Phone:</label><br>
        <input type="tel" name="phone" required><br>

        <label>Address</label><br><input type="text" name="addr" required><br>
        <label>Select your service:</label><br>
        <input type="radio" name="radio_button" value="Step at door">Step at door<br>
        <input type="radio" name="radio_button" value="Visit us">Visit us<br><br>

        <label>Packages:</label><br>
        <select name="dropdown">
            <option value="Bath+Basic">Feline Combined Annual </option>
            <option value="Full Services">Anti-Rabies Annual</option>
        </select><br><br>

        <label>Time:</label><br>
        <input type="text" name="timee"><br><br>

        <label>Number of pets:</label><br>
        <input type="number" name="adults" required><br>

    <label for="cat_breed">Cat Breed:</label><br>
    <input type="text" id="cat_breed" name="cat_breed" required><br>

    <label for="cat_age">Cat Age:</label><br>
    <input type="number" id="cat_age" name="cat_age" min="1" max="20" required><br>

        <input type="submit" name="submit" value="Submit" onClick="showMessage()">
    </form>
</div>
</body>
</html>
