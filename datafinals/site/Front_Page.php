<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="Front_page_style.css">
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

    <body id="body">
        <section class="container">
            <div class="slider-wrapper">
              <div class="slider">
                <img id = "slide-1" src = "Carousel/1_Avengers3.png">
                <img id = "slide-2" src = "Carousel/2_StarTrek2.jpg">
                <img id = "slide-3" src = "Carousel/3_Deadpool.jpeg">
                <img id = "slide-4" src = "Carousel/4_MKS1.jpg">
                <img id = "slide-5" src = "Carousel/5_Marvels.jpg">
              </div>
              <div class="slider-nav">
                <a href="#slide-1"></a>
                <a href="#slide-2"></a>
                <a href="#slide-3"></a>
                <a href="#slide-4"></a>
                <a href="#slide-5"></a>
              </div>
            </div>
          </section>
          
          <h1 id="head">Now Showing</h1>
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
          </div>
    
          <h1 id="head">Coming soon</h1>
          <div class="showing">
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

      <div class="footer-container">
        <h4>Group Members: Anareta, Faye Antonette S. | Faller, Justin Jeci | Francia, Myka Diane</h4>
      </div>
    </body>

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