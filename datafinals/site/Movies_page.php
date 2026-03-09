<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="Movies_page_style.css">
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

        <h1 id="head">Movies</h1>
        <div class="showing">
            <div class="poster-container">
              <div class="poster">
                <div class="front">
                  <img id="poster-img" src = "Poster 2x3/Deadpool.jpg">
                </div>
                <div class="back">
                  <h3>Deadpool & Wolverine</h3>
                </div>
              </div>
            </div>

            <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/TheWildRobot.jpg">
                  </div>
                  <div class="back">
                    <h3>The Wild Robot</h3>
                  </div>
                </div>
              </div>

              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/T1.jpg">
                  </div>
                  <div class="back">
                    <h3>Transformers One</h3>
                  </div>
                </div>
              </div>

              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/dm4.jpg">
                  </div>
                  <div class="back">
                    <h3>Despicable Me 4</h3>
                  </div>
                </div>
              </div>

              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/mc.jpg">
                  </div>
                  <div class="back">
                    <h3>A Minecraft Movie</h3>
                  </div>
                </div>
              </div>
              
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/httyd.jpg">
                  </div>
                  <div class="back">
                    <h3>How to Train your Dragon</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/caabnw.jpg">
                  </div>
                  <div class="back">
                    <h3>Captain America: Brave New World</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/superman.jpg">
                  </div>
                  <div class="back">
                    <h3>Superman</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/mif.jpg">
                  </div>
                  <div class="back">
                    <h3>Mission: Impossible The Final Reckoning</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/mickey.jpg">
                  </div>
                  <div class="back">
                    <h3>Mickey</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/bg2.jpg">
                  </div>
                  <div class="back">
                    <h3 class="movie-title">The Bad Guys 2</h3>
                  </div>
                </div>
              </div>
  
              <div class="poster-container">
                <div class="poster">
                  <div class="front">
                    <img id="poster-img" src = "Poster 2x3/thunderbolts.jpg">
                  </div>
                  <div class="back">
                    <h3>Thunderbolts*</h3>
                  </div>
                </div>
              </div>
        </div>
    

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
</html>