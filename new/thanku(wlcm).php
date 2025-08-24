
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Success</title>
<style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 10px 20px;
  border: none;
  border-radius:10px;
  padding: 0;
  color:white;
  background-image:url(http://www.pixelstalk.net/wp-content/uploads/2016/03/Dark-Blue-Wallpaper-HD-free-download.jpg) ;
}

.container {
  text-align: center;
  margin-top: 300px;
}

h1 {
  color:white;
}

button {
  background-color:black;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s;
}

button:hover {
  background-image:url(http://www.pixelstalk.net/wp-content/uploads/2016/03/Dark-Blue-Wallpaper-HD-free-download.jpg);
}
.close-icon {
            position: fixed;
            top: 30%;
            right: 350px;
            cursor: pointer;
            color: #fff;
            font-size: 20px;
            transform: translateY(-50%);
        }


</style>
</head>
<body>

<div class="container">
<span class="close-icon" onclick="closeLoginPage()">X</span>
  <h1>Congrats, you have successfully registered!</h1>
  <button onclick="goToHomepage()">Move to Homepage</button>
</div>

<script>
  function goToHomepage() {
    // Here you can define where your homepage URL is.
    // Replace 'homepage.php' with the actual URL of your homepage.
    window.location.href ='student.php';
  }
  
    function closeLoginPage() {
        window.location.href = 'index.php'; // Replace 'some_other_page.php' with the URL of the page you want to redirect to.
    }

</script>

</body>
</html>
