<?php
    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dogtrain";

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
    $dog_breed= mysqli_real_escape_string($conn, $_POST['dog_breed']);
    $dog_age = mysqli_real_escape_string($conn, $_POST['dog_age']);
    
// Prepare and bind the INSERT statement
    $sql ="INSERT INTO booking_form (name, email, phone, addr, radio_button,
dropdown, timee, adults, dog_breed, dog_age) VALUES ('$name', '$email', '$phone', '$addr', '$radio_button', '$dropdown', '$timee', '$adults', '$dog_breed', '$dog_age')";

    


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
    <title>Booking A Form for Dog Training</title>
<link rel="stylesheet" href="style.css">
<script type="text/javascript">
            function showMessage() {
                alert("Your Booking is Confirmed.Team Member will Contact you soon");
            }
        </script>
</head>
<body background="https://static.vecteezy.com/system/resources/previews/002/007/760/non_2x/abstract-summer-and-spring-trendy-artistic-background-template-vector.jpg">
<div class="container">
    <p><b><u><h1><center>Booking A Form for Dog Training</h1></center></b></u></p>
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
            <option value="Private Training">Private Training</option>
            <option value="Puppy Group Classes">Puppy Group Classes</option>
            <option value="Speciality Classes">Speciality Classes</option>
        </select><br><br>

        <label>Time:</label><br>
        <input type="text" name="timee"><br><br>

        <label>Number of pets:</label><br>
        <input type="number" name="adults" required><br>

    <label for="dog_breed">Dog Breed:</label><br>
    <input type="text" id="dog_breed" name="dog_breed" required><br>

    <label for="dog_age">Dog Age:</label><br>
    <input type="number" id="dog_age" name="dog_age" min="1" max="20" required><br>

        <input type="submit" name="submit" value="Submit" onClick="showMessage()" >
    </form>
</div>
</body>
</html>