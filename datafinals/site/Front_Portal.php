<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="Front_portal_style.css">
    <div id="header">
        <h1>Movie Ticket Booking</h1>
        <h3>CPE03 Performance Task</h3>
    </div>
</head>
<body>

    <form class="form">
        <p class="form-title">Sign in to your account</p>
         <div class="input-container">
           <input type="email" placeholder="Enter email" >
           <span>
           </span>
           <br><br>
       </div>
       <div class="input-container">
           <input type="password" placeholder="Enter password">
         </div>
            <br>
          <button type="submit" class="submit" >
         Sign in
       </button>
 
       <p class="signup-link" style="text-align: center;">
         No account?
         <a href="">Sign up</a>
       </p>
    </form>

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