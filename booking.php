<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>salon_site</title>

    <!-- load CSS -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300">  
    <link rel="stylesheet" href="css/bootstrap.min.css">                                  
    <link rel="stylesheet" href="fontawesome/css/fontawesome-all.min.css">                
    <link rel="stylesheet" type="text/css" href="slick/slick.css"/>                       
    <link rel="stylesheet" type="text/css" href="slick/slick-theme.css"/>
    <link rel="stylesheet" href="css/tooplate-style.css">                               

    <script>document.documentElement.className="js";var supportsCssVars=function(){var e,t=document.createElement("style");return t.innerHTML="root: { --tmp-var: bold; }",document.head.appendChild(t),e=!!(window.CSS&&window.CSS.supports&&window.CSS.supports("font-weight","var(--tmp-var)")),t.parentNode.removeChild(t),e};supportsCssVars()||alert("Please view this in a modern browser such as latest version of Chrome or Microsoft Edge.");</script>
    
</head>

<body>
<div id="tm-bg"></div>
</body>
</html>

<?php
include("connection.php");
error_reporting(0);

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=$_POST["name"];
    $categorie=$_POST["categorie"];
    $time=$_POST["time"];
    $date=$_POST["date"];
    $phone_no=$_POST["phone_no"];
    $email=$_POST["email"];
    $advisory=$_POST["advisory"];

    // insert user into database
    $sql="INSERT INTO salon_booking (name,categorie,time,date,phone_no,email,advisory) VALUES ('$name','$categorie','$time','$date','$phone_no','$email','$advisory')";
if ($conn->query($sql) === TRUE) {
    echo "<div class='success-box'>Your Booking locked at Shoaib's Salon.</div>";
} else {
    echo "<div class='error-box'>Error: " . $sql . "<br>" . $conn->error . "</div>";
}

echo "<div class='booking-detail'>";
echo "<h2 class='booking-heading'>Booking Detail:</h2>";
echo "<p><span class='label'>Name:</span> $name</p>";
echo "<p><span class='label'>Categorie:</span> $categorie</p>";
echo "<p><span class='label'>Time:</span> $time</p>";
echo "<p><span class='label'>Date:</span> $date</p>";
echo "<p><span class='label'>Phone no:</span> $phone_no</p>";
echo "<p><span class='label'>Email:</span> $email</p>";
echo "<p><span class='label'>Advisory:</span> $advisory</p>";
echo "</div>";
}

?>

<html>
<body>
 <footer>
    <p style="background-color: rgb(25, 25, 48);" class="small tm-copyright-text">Copyright &copy; <span class="tm-current-year">2025</span> Shoaib's Salon. 
                 Developed by: Muhammad Shoaib </p>
 </footer>
         </div> <!-- .tm-main-content -->  
    </div>
    <!-- load JS -->
    <script src="js/jquery-3.2.1.slim.min.js"></script>             
    <script src="slick/slick.min.js"></script>                   
    <script src="js/anime.min.js"></script>                     
    <script src="js/main.js"></script>  
    <script>      

        function setupFooter() {
            var pageHeight = $('.tm-site-header-container').height() + $('footer').height() + 100;

            var main = $('.tm-main-content');

            if($(window).height() < pageHeight) {
                main.addClass('tm-footer-relative');
            }
            else {
                main.removeClass('tm-footer-relative');   
            }
        }

        /* DOM is ready
        ------------------------------------------------*/
        $(function(){

            setupFooter();

            $(window).resize(function(){
                setupFooter();
            });

            $('.tm-current-year').text(new Date().getFullYear());             
        });

    </script>             

</body>
</html>