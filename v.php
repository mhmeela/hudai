<?php
session_start();

$message = "";

/* Reset if Back clicked */
if (isset($_POST['back'])) {
    session_destroy();
    header("Location: v.php");
    exit();
}

/* If YES clicked */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['yes'])) {
        $_SESSION['accepted'] = true;
        $message = "Yayyyyy 💖 Now that you have said yes, you can't go back!!!!!! 🌹✨";
    }
}

/* If already accepted */
if (isset($_SESSION['accepted']) && $_SESSION['accepted'] == true) {
    $message ="Yayyyyy 💖 Now that you have said yes, you can't go back!!!!!! 🌹✨";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Be My Valentine? ❤️</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<style>
h1{
       color: #ff0095;
    }
body {
    margin: 0;
    height: 100vh;
    font-family: 'Pacifico', cursive;
    background: 
                url('hearts.jpg');
    background-size: cover;         /* keeps image covering screen */
    background-position: center;    /* center the image */
    background-repeat: no-repeat;   /* no tiling */
    display: flex;
    justify-content: center;
    align-items: center;
}

/* VALENTINE BOX */
.container {
    position: relative;             /* relative to body/flexbox */
    text-align: center;
    background: pink;
    padding: 30px;
    border-radius: 25px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    width: 400px;
    max-width: 90%;                /* makes it responsive on small screens */
    z-index: 1;                     /* make sure it appears above background */
}


/* POPUP FULL SCREEN */
.popup {
    position: fixed;
    top: 15px;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    z-index: 100;
}

.popup img {
    width: 800px;
    border-radius: 15px;
}

button {
    padding: 12px 20px;
    font-size: 18px;
    border: 5px;
    border-radius: 30px;
    cursor: pointer;
    margin: 15px;
    font-family: 'Pacifico', cursive;
    top: 60%;
}

.yes-btn {
    background-color: #ff1871d0;
    color: white;
    margin-right: 250px; /* small spacing adjustment */
}


.no-btn {
    background-color: #ff1871d0;
    position: fixed;  /* not absolute to container */
    top: 60%;
    left: 58%;
    transform: translate(-50%, -50%);
}



.back-btn {
    background-color: #ff1871d0;
    color: white;
}

.message {
    font-size: 24px;
    color: #ff0095;
    margin-top: 20px;
}
</style>
</head>
<body>

<!-- POPUP FIRST -->
<?php if (!isset($_SESSION['accepted'])): ?>
<div class="popup" id="popup">
    <img src="kitty.png" alt="Cute GIF">
    <button onclick="showMain()">Awww 💕</button>
</div>
<?php endif; ?>

<!-- MAIN BOX -->
<div class="container" id="mainBox">

<?php if ($message == ""): ?>
    <h1>Will You Be My Valentine? ❤️</h1>
    <div class="button-group">
        <form method="POST" style="margin:0;">
            <button type="submit" name="yes" class="yes-btn">Yes 💖</button>
        </form>
        <button class="no-btn" id="noBtn">No 😢</button>
    </div>
<?php else: ?>
    <div class="message"><?php echo $message; ?></div>
    <form method="POST">
        <button type="submit" name="back" class="back-btn">Go Back ❤️</button>
    </form>
<?php endif; ?>

</div>


<script>
function showMain() {
    document.getElementById("popup").style.display = "none";
    document.getElementById("mainBox").style.display = "block";
}

/* If already accepted, show main immediately */
<?php if (isset($_SESSION['accepted'])): ?>
document.getElementById("mainBox").style.display = "block";
<?php endif; ?>

const noBtn = document.getElementById("noBtn");

if (noBtn) {
    noBtn.addEventListener("mouseover", function() {

        const btnWidth = noBtn.offsetWidth;
        const btnHeight = noBtn.offsetHeight;

        const maxX = window.innerWidth - btnWidth;
        const maxY = window.innerHeight - btnHeight;

        const x = Math.random() * maxX;
        const y = Math.random() * maxY;

        noBtn.style.position = "fixed"; // important
        noBtn.style.left = x + "px";
        noBtn.style.top = y + "px";

        noBtn.innerText = "No isn't an option 😏";
    });
}


</script>

</body>
</html>
