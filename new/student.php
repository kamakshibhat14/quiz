<?php
include ('./partials/header.php');
include ('./conn/conn.php');
include ('./partials/modal.php');

// Define the base URL for the "Take Quiz" button
$quizURL = './take-quiz.php';

// Define an array of categories
$categories = array('easy', 'normal', 'hard');

// Check if a category is selected
if(isset($_GET['category']) && in_array($_GET['category'], $categories)) {
    $selectedCategory = $_GET['category'];
} else {
    // Default to 'easy' category if no category is selected
    $selectedCategory = 'easy';
}

?>

<div class="main">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand ml-4" href="#">Voice-based Quiz System</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <div class="ml-auto">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="./student.php">Home <span class="sr-only">(current)</span></a>
                </li>
            </ul>
        </div>
        </div>
        
        <div class="collapse navbar-collapse mr-4" id="navbarSupportedContent">
            <div class="ml-auto">
                <ul class="navbar-nav">
                    <li class="nav-item active">
                        <a class="nav-link" href="./inst.php">Instructions </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="collapse navbar-collapse mr-4" id="navbarSupportedContent">
            <div class="ml-auto">
                <ul class="navbar-nav">
                    <li class="nav-item active">
                        <a class="nav-link" href="./index.php">Log out</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="pills-home">
        <h2><marquee behavior="scroll" direction="top">WELCOME TO THE WORLD OF VOCAL GENIUS</marquee> </h2>
        <h3>Lets test your knowledge by taking this quiz.</h3><br>
        <h4>Are You Ready</h4>
        <!-- Add a dropdown menu for selecting the quiz category -->
        <form action="<?php echo $quizURL; ?>" method="GET">
            <br><h4><label for="category">Select Category:</label>
            <select name="category" id="category">
                <?php foreach($categories as $category): ?>
                    <option value="<?php echo $category; ?>" <?php if($category == $selectedCategory) echo 'selected'; ?>><?php echo ucfirst($category); ?></option>
                <?php endforeach; ?>
            </select></h4>
            <br><br>
            <h3><button type="submit">Take Quiz</button></h3>
        </form>
    </div>

</div>

<?php include ('./partials/footer.php') ?>
<html>
<head></head><body><style>
/* Navbar Styling */
.navbar {
    background-color: #343a40;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Dark background color */
}

.navbar-brand {
    color: #fff; /* White color for the brand */
    font-weight: bold;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Bold font weight */
}

.navbar-nav .nav-link {
    color: #fff; /* White color for the links */
    font-weight: bold;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Bold font weight */
}

.navbar-nav .nav-link:hover {
    color: #ccc;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Lighter color on hover */
}

/* Main Content Styling */
.main {
    padding: 50px;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Padding for content */
}

/* Marquee Styling */
marquee {
    font-size: 44px; /* Font size */
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Blue color */
}

/* Form Styling */
form {
    margin-top: 20px;
    
     /* Margin at the top */
}

/* Select Styling */
select {
    padding: 8px 12px; /* Padding */
    font-size: 16px; /* Font size */
    border: 1px solid #ccc; /* Border */
    border-radius: 5px; 
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg);
    background-color: black; /* Blue background color */
    color: #fff; /* White text color */
    /* Border radius */
}

/* Button Styling */
button[type="submit"] {
    padding: 10px 20px; /* Padding */
    font-size: 18px; /* Font size */
    background-color: pink; /* Blue background color */
    color: #fff; /* White text color */
    border: none; /* No border */
    border-radius: 5px; /* Border radius */
    cursor: pointer; 
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg);/* Cursor style */
}

button[type="submit"]:hover {
    background-color: pink;
    background-image:url(http://wallpapercave.com/wp/nVZ3wp5.jpg); /* Darker blue color on hover */
}
</style>
</body>
</html>