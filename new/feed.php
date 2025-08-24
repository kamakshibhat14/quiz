<?php
// Database configuration
$servername = "localhost"; // Change this if your database is hosted on a different server
$username = "root"; // Your database username
$password = ""; // Your database password
$database = "online_quiz_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";
}

// Retrieve form data
$Uname = $_POST['uname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$satisfy = $_POST['satisfy'];
$msg = $_POST['msg'];

// SQL to insert data into table
$sql = "INSERT INTO feedback (uname, email, phone, satisfy, msg)  VALUES ('$uname', '$email', '$phone', '$satisfy', '$msg')";

if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
<!DOCTYPE html> 
<html lang="en"> 
  
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" 
          content="width=device-width,initial-scale=1.0"> 
    <title></title> 
    

<style>
    @import url( 
'https://fonts.googleapis.com/css2?family=Poppins&display=swap'); 

body { 
	margin: 0; 
	display: flex; 
	align-items: center; 
	justify-content: space-around; 
	flex-direction: column; 
	height: 100vh; 
	
    background-color:white;
	font-family: 'Poppins', sans-serif; 

} 

.textup { 
	text-align: center; 
	color:yellow; 
	font-weight: 700; 
} 

i { 
	margin-right: 3px; 
} 

.form-box { 
	box-shadow: 0 0 10px rgba(36, 67, 40, 0.8); 
	padding: 15px; 
	border-radius: 8px; 
	width: 500px; 
	background-color:black;

} 

form { 
	max-width: 400px; 
	margin: 0 auto; 
} 

.radio-group { 
	display: inline-flex;
	margin-bottom: 6px; 
} 

input[type="radio"] { 
    
	margin-right:5px; 
} 

label { 
   
	display: block; 
	margin-bottom: 8px; 
	font-size: 17px; 
	color:yellow; 
	font-weight: 600; 
} 

input, 
textarea { 
	width: 100%; 
	padding: 8px; 
	margin-bottom: 12px; 
	box-sizing: border-box; 
	border-radius: 10px; 
    color:yellow;
    background-color:black;

} 

button { 
    background-image: url(https://wallpapers.com/images/hd/black-and-yellow-preppy-smiley-face-usf4wcg7yith046v.jpg); 
	color:yellow; 
	padding: 10px; 
	border: none; 
	border-radius: 25px; 
	cursor: pointer; 
	width: 100%; 
	font-size: 15px; 
	transition: .2s linear; 
} 

button:hover { 
	border: none; 
	transform: translateY(-10px); 
} 

h1 { 
	background-color:black;
    color:yellow; 
}

</style>
</head> 
<body>
    <h1>GIVE YOUR FEEDBACK</h1>
    <div class="form-box">
        <div class="textup">
            <i class="fa fa-solid fa-clock"></i>
            It only takes two minutes!!
        </div>
        <form action="thanku(feed).php" method="post">
            <label for="uname">
                <i class="fa fa-solid fa-user"></i>
                Name
            </label>
            <input type="text" id="uname" name="uname" required>

            <label for="email">
                <i class="fa fa-solid fa-envelope"></i>
                Email id
            </label>
            <input type="email" id="email" name="email" required>

            <label for="phone">
                <i class="fa-solid fa-phone"></i>
                Phone No
            </label>
            <input type="tel" id="phone" name="phone" required>

            <label>
                <i class="fa-solid fa-face-smile"></i>
                Do you satisfy with our service?
            </label>
            <div class="radio-group">
                <input type="radio" id="yes" name="satisfy" value="yes" checked>
                <label for="yes">Yes</label>

                <input type="radio" id="no" name="satisfy" value="no">
                <label for="no">No</label>
            </div>

            <label for="msg">
                <i class="fa-solid fa-comments" style="margin-right: 3px;"></i>
                Write your Suggestions:
            </label>
            <textarea id="msg" name="msg" rows="4" cols="10" required></textarea>

            <button type="submit">
                Submit
            </button>
        </form>
    </div>
</body>
</html>
// Retrieve form data only if it's set
$Uname = isset($_POST['uname']) ? $_POST['uname'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$satisfy = isset($_POST['satisfy']) ? $_POST['satisfy'] : '';
$msg = isset($_POST['msg']) ? $_POST['msg'] : '';

// SQL to insert data into table
$sql = "INSERT INTO feedback (uname, email, phone, satisfy, msg)  VALUES ('$Uname', '$email', '$phone', '$satisfy', '$msg')";
