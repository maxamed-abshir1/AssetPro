<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="icons/all.min.css">
  <title>index page</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">  <!--google fonts links-->
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Sansation:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
      background: #f5f7fa;
      color: #333;
      scroll-behavior: smooth;
    }
    nav {
      background:hsl(0, 0%, 100%);
      height: 15vh;
      position: sticky;
      top: 0;
      z-index: 999;
      padding: 30px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: solid 1px hsl(0, 0%, 90%);
      font-family: "Sansation";
      font-weight: 500;
      /* overflow: hidden; */
    }
    nav .logo{
        width: 50px;
        height: 50px;
    }
    nav .logo img{
        width: 100%;
        height: 100%;
    }
    nav .list ul{
        display: flex;
        list-style: none;
        align-items: center;
        margin-top: 10px;
    }
    nav .list ul li {
        margin: 0px 20px;
        transition: all 0.1s;
    }
    nav .list ul li:hover {
        transform: scale(1.1);
    }
    nav .list ul li a{
        color: #000;
        text-decoration: none;
    }
    .hero {
      background: #fff;
      text-align: center;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .hero .text{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 100px;
    }
    .hero .text h1{
        font-family: "Sansation";
    }
    .hero .photo {
        width: 50%;
        height: 100%;
        overflow: hidden;
    }

    .hero .photo img {
        height: 100%;
        width: 100%;
    }
    .section {
      padding: 50px 20px;
      text-align: center;
    }
    .section h2 {
      margin-bottom: 20px;
      font-family: "Sansation";
    }
    .cards-container {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      margin-top: 30px;
    }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      width: 300px;
      padding: 20px;
      transition: 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .card h3 {
      margin-top: 0;
      margin-bottom: 10px;
      font-family: "nunito";
    }
    .card p {
      font-size: 15px;
      color: #666;
      font-family: "roboto";
    }
    footer {
      background: #123;
      color: white;
      padding: 50px 10px;
      display: flex;
      justify-content: space-around;
      align-items: center;
      font-family: "Sansation";
      flex-wrap: wrap;
      gap: 10PX;
      position: relative;
    }
    footer .contact .icons a{
      color :#fff;
      margin: 0px 5px;
      font-size: 20px;
    }
   footer .quick-links{
    display: flex;
    justify-content: center;
    flex-direction: column;
    gap: 5px;
   }
   footer .quick-links a{
    color: #fff;
    text-decoration: none;
   }
   footer .quick-links a:hover{
    transform: scale(1.2);
    color:lightblue;
    text-decoration: underline;
   }
   footer .p{
    position: absolute;
    bottom: 5%;
    right: 37%;
   }
    .button {
        background: linear-gradient(135deg, #1165cb 0%, #8bb2f5 100%);
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 18px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }
    .button:hover {
        transform:scale(1.05);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.3);
    }
    .toggle-btn {
      display: none;
      background: none;
      border: none;
      font-size: 30px;
      color: #000;
      cursor: pointer;
      z-index: 1001;
    }

    @media (max-width: 700px) {
      .toggle-btn {
        display: block;  
        position: absolute;
        right: 5%;
      }

      nav {
        width: 100%;
        height: 15vh;
        display: flex;
        flex-direction: column;
        padding: 20px 10px;
        align-items: start;
        position: relative;
        border: none;
      }
      nav .list ul {
      flex-direction: column;
      align-items: flex-start;
      width: 100%;
      margin-top: 10px;
      display: none;
      margin-bottom: 5px;
      }
      nav .list ul li {
        margin: 10px 0px;
      }
      footer{
        height: 50vh;
      }

      footer .p{
        position: absolute;
        bottom:5%;
        left: 10%;
        text-wrap: nowrap;
      }
      
      
    }
  </style>
</head>
<body>

<nav id="nav">
  <div class="d-flex align-items-center">
      <div class="logo">
          <img src="img/defualt.jpeg" alt="">
      </div>
      <h4 class="ms-2 mt-1">Asset Manegmant</h4>
  </div>
  <div class="list">
      <ul id="ul">
          <li><a href="#">Home</a></li>
          <li><a href="#features">System Features</a></li>
          <li><a href="#contact">Contact</a></li>
          <a href="loging.php"><button class="button">login</button></a>
      </ul>
  </div>

  <!-- Button Toogle for mobile -->
  <button class="toggle-btn d-lg-none" id="button-toggle"> 
    <i class="fa-solid fa-bars"></i>
  </button>
</nav>


  <div class="hero">
    <div class="text">
        <h1>Welcome to Asset Management System</h1>
        <p>Track, manage, and protect your valuable assets effortlessly.</p>
        <a href="loging.php" class="button">
          <span>lets start</span>
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>
    <div class="photo d-none d-lg-block">
        <img src="img/index.jpeg" alt="">
    </div>
  </div>

  <div class="section" id="features">
    <h2>System Features</h2>
    <div class="cards-container">
        <div class="card">
            <img src="img/search.jpeg" alt="Real-Time Search">
            <h3>Advanced Search</h3>
            <p>Find any asset quickly using powerful search and filtering tools to locate assets by name, category, or status.</p>
        </div>

        <div class="card">
            <img src="img/ma.jpeg" alt="Maintenance">
            <h3 class="mt-5">Maintenance Tracking</h3>
            <p>Schedule and track maintenance activities to ensure all assets are functioning optimally and extend their lifespan.</p>
        </div>

        <div class="card">
            <img src="img/tr.jpeg" alt="Reporting">
            <h3>Asset Reporting</h3>
            <p>Generate and download reports on asset conditions, usage, and maintenance history for better management decisions.</p>
        </div>
        </div>

    </div>
  </div>

  <footer>
    <div class="contact" id="contact">
        <h3>Contact Us</h3>
        <p>EMAIL : info@citycotihub.com</p>
        <p>PHONE :  + 252-90-7202657</p>
        <div class="icons">
            <a href="https://github.com/CITYCOTiHub"><i class="fa-brands fa-github"></i></a href="">
            <a href="https://www.instagram.com/citycotihub/"><i class="fa-brands fa-instagram"></i></i></a>
            <a href="https://www.facebook.com/people/Citycot-Innovation-Hub/61567335647757/"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://citycotihub.com/"><i class="fa-solid fa-earth-americas"></i></i></a>
        </div>
    </div>
    <div class="quick-links">
        <h3>quick links</h3>
        <span><a href="#">Home</a></span>
        <span><a href="#features">System Features</a></span>
        <span><a href="#contact">Contact</a></span>
    </div>
    <p class="p">© 2025 CITYCOTihub. All rights reserved.</p>
  </footer>


  <script>
    window.onscroll = function() {
      if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        document.querySelector('.back-to-top').style.display = 'block';
      } else {
        document.querySelector('.back-to-top').style.display = 'none';
      }
    };
    function scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }


    let button_toggle = document.getElementById("button-toggle");
let nav = document.getElementById("nav");
let ul = document.getElementById("ul");

// xaalad cusub: state variable
let isMenuOpen = false;

button_toggle.addEventListener("click", function() {
    if (!isMenuOpen) {
        ul.style.display = "flex";
        nav.style.height = "30vh";
        isMenuOpen = true;
    } else {
        ul.style.display = "none";
        nav.style.height = "15vh";
        isMenuOpen = false;
    }
});

  </script>

</body>
</html>
