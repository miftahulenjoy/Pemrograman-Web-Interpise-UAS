<?php
$conn = mysqli_connect("localhost", "root", "", "tugas_uas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST["submit"])) {

    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    $query = "INSERT INTO data_customer (name, email, phone, message)
              VALUES ('$name','$email','$phone','$message')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil dikirim!');</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="css/materialize.min.css" media="screen,projection" />
<link rel="stylesheet" href="css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>PT Muhammad miftahul</title>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar-fixed">
<nav class="black darken-2">
<div class="container">
<div class="nav-wrapper">
<a href="#!" class="brand-logo">Mercedez Benz</a>
<a href="#" data-target="mobile-nav" class="sidenav-trigger">
<i class="material-icons">menu</i></a>

<ul class="right hide-on-med-and-down">
<li><a href="#about">About Us</a></li>
<li><a href="#services">Services</a></li>
<li><a href="#portfolio">Portfolio</a></li>
<li><a href="#contact">Contact Us</a></li>
<li><a href="#clients">Clients</a></li>
</ul>

</div>
</div>
</nav>
</div>

<!-- SIDE NAV -->
<ul class="sidenav" id="mobile-nav">
<li><a href="#about">About Us</a></li>
<li><a href="#services">Services</a></li>
<li><a href="#portfolio">Portfolio</a></li>
<li><a href="#contact">Contact Us</a></li>
</ul>

<!-- SLIDER -->
<div class="slider">
<ul class="slides">
<li>
<img src="img/slider/10.jpg">
<div class="caption center-align">
<h3>Temukan Mobil Keren Lu Disini!</h3>
<h5 class="light grey-text text-lighten-3">LOGO</h5>
</div>
</li>

<li>
<img src="img/slider/8.jpg">
<div class="caption center-align">
<h3>Temukan Mobil Keren Lu Disini!</h3>
<h5 class="light grey-text text-lighten-3">Mercedes-Benz EQB 260</h5>
</div>
</li>

<li>
<img src="img/slider/6.jpg">
<div class="caption center-align">
<h3>Temukan Mobil Keren Lu Disini!</h3>
<h5 class="light grey-text text-lighten-3">Mercedes-AMG CLE 53 4MATIC+ Cabriolet</h5>
</div>
</li>
</ul>
</div>

<!-- ABOUT -->
<section id="about" class="about scrollspy">
<div class="container">
<div class="row">
<h3 class="center light grey-text-darken-3">About Us</h3>
<div class="col m6 light">
<h5>We Are Professionals</h5>
<p>Welcome to Mercedes-Benz Indonesia
Mercedes-Benz is a leading automobile manufacturer based in Germany, headquartered in Stuttgart, Baden-Württemberg. It is a multinational division of Mercedes-Benz Group AG, one of the most successful automotive companies globally and a prominent provider of luxury cars and vans worldwide.</p>
</div>
<div class="col m6 light">
<p>WEB DEVELOPMENT</p>
<div class="progress"><div class="determinate blue" style="width: 90%"></div></div>
<p>APP DEVELOPMENT</p>
<div class="progress"><div class="determinate black" style="width: 70%"></div></div>
<p>GAME DEVELOPMENT</p>
<div class="progress"><div class="determinate" style="width: 90%"></div></div>
</div>
</div>
</div>
</section>

<!-- CLIENTS -->
<div class="parallax-container">
<div class="parallax"><img src="img/slider/9.jpg"></div>
<div id="clients" class="container clients scrollspy">
<h3 class="center light white-text">Our Clients</h3>
<div class="row">
<div class="col m4 s12 center"><img src="img/clients/gojek.png"></div>
<div class="col m4 s12 center"><img src="img/clients/tokopedia.png"></div>
<div class="col m4 s12 center"><img src="img/clients/traveloka.png"></div>
</div>
</div>
</div>

<!-- SERVICES -->
<section id="services" class="services grey lighten-3 scrollspy">
<div class="container">
<div class="row">
<h3 class="light center grey-text grey-text-darken-3">Our Services</h3>
<div class="col m4 s12">
<div class="card-panel center">
<i class="material-icons medium">desktop_mac</i>
<h5>Web Development</h5>
<p>Lorem ipsum dolor sit amet.</p>
</div>
</div>
<div class="col m4 s12">
<div class="card-panel center">
<i class="material-icons medium">developer_mode</i>
<h5>Mobile App</h5>
<p>Lorem ipsum dolor sit amet.</p>
</div>
</div>
<div class="col m4 s12">
<div class="card-panel center">
<i class="material-icons medium">games</i>
<h5>Game Development</h5>
<p>Lorem ipsum dolor sit amet.</p>
</div>
</div>
</div>
</div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio" class="portfolio scrollspy">
<div class="container">
<h3 class="light center grey-text text-darken-3">Portfolio</h3>
<div class="row">
<div class="col m3 s12"><img src="img/portfolio/1.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/2.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/3.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/4.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/5.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/6.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/1.png" class="responsive-img materialboxed"></div>
<div class="col m3 s12"><img src="img/portfolio/2.png" class="responsive-img materialboxed"></div>
</div>
</div>
</section>

<!-- Contact us--> <section id="contact" class="contact grey lighten-3 scrollspy">
     <div class="container"> <h3 class="light grey-text text-darken-3 center ">Contact Us</h3>
      <div class="row"> <div class="col m5 s12"> 
        <div class="card-panel blue darken-2 center white-text"> 
            <i class="material-icons">email</i> <h5>Contact</h5>
             <p>Let us know your interest, and we’ll keep you informed every step of the way.</p>
             </div> <ul class="collection with-header"> <li class="collection-header"><h4>Our Office</h4>
            </li>
             <li class="collection-item">Mr Miftahul</li> 
            <li class="collection-item">Jl.Karyawan 2 Ciledug Karang Tengah</li>
             <li class="collection-item">Tangerang Banten</li> </ul> </div> 
             <div class="col m7 s12"> <form method="POST" action=""> <div class="card-panel"> 
                <h5>Please Fill Out This Form</h5> <div class="input-field">    
                    <input type="text" name="name" id="name"> <label for="name">Name</label> </div>
                     <div class="input-field"> <input type="email" name="email" id="email" class="validate"> <label for="email">Email</label> 
                    </div> <div class="input-field"> <input type="text" name="phone" id="phone"> <label for="phone">Phone number</label> </div>
                     <div class="input-field"> <textarea name="message" id="message" class="materialize-textarea"></textarea> 
                     <label for="message">Message</label> </div> 
                     <button type="submit" name="submit" class="btn blue darken-2">Send</button>
                     </div> 
                    </form> 
                </div> 
            </div> 
        </div>
     </div>
     </section>
<footer class="blue darken-2 white-text center">
<p class="flow-text">Muhammad Miftahul Karim. Copyright 2023.</p>
</footer>

<script src="js/materialize.min.js"></script>
<script>
const sideNav = document.querySelectorAll('.sidenav');
M.Sidenav.init(sideNav);
const slider = document.querySelectorAll('.slider');
M.Slider.init(slider,{indicators:true,height:500,transition:600,interval:3000});
const parallax = document.querySelectorAll('.parallax');
M.Parallax.init(parallax);
const materialbox = document.querySelectorAll('.materialboxed');
M.Materialbox.init(materialbox);
const scroll = document.querySelectorAll('.scrollspy');
M.ScrollSpy.init(scroll);
</script>

</body>
</html>