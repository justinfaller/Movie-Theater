<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="About_page.css">
        <div id="header">
            <h1>Movie Ticket Booking</h1>
            <h3>CPE03 Performance Task</h3>
        
            <div id="navbar">
                <a class="animated-button" href="Movies_page.php">Movies</a>
                <a class="animated-button" href="Ticket_page.php">My Ticket</a>
                <a class="animated-button" href="About_page.php">About</a>
            </div>
            <a class="home-button" href="Front_Page.php">Home</a>
            <a class="login-button" href="Front_Portal.php">Login</a>
        </div>
    </head>

    <script>
        var prevScrollpos = window.pageYOffset;
        window.onscroll = function() {
        var currentScrollPos = window.pageYOffset;
            if (prevScrollpos > currentScrollPos) {
                document.getElementById("header").style.top = "0";
            } else {
                document.getElementById("header").style.top = "-115px";
            }
            prevScrollpos = currentScrollPos;
        }
    </script>
    <body>
        <img src="file.png"><br>
    <div class="description">
        <h1>Movie Theater</h1>
        <fieldset>
        <p>This is a website where a user can view and book tickets to
            movies a a select theater. The user once they have<br><br>
            registered an account and logged in
            through the log in page will be brought to the selection
            of showing films.<br><br>
            Here they can select which movies they woulf like to book a ticket
            for, which will then appear on the tickets page.
        </p>
        </fieldset>
    </div>
    </body>
</html>