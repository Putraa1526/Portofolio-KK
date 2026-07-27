<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Putra</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    background:
    linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url('{{ asset('images/background.jpg') }}');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    color:white;
}

/*================ NAVBAR ================*/

nav{

    width:100%;
    height:80px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:0 80px;

    background:rgba(0,0,0,.35);
    backdrop-filter:blur(5px);

    position:fixed;
    top:0;

}

.logo{

    font-size:40px;
    font-weight:bold;

}

.logo span{

    color:#1E90FF;

}

nav ul{

    display:flex;
    list-style:none;

}

nav ul li{

    margin-left:30px;

}

nav ul li a{

    color:white;
    text-decoration:none;
    font-size:18px;
    transition:.3s;

}

nav ul li a:hover{

    color:#1E90FF;

}

/*================ HERO ================*/

.hero{

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;

    text-align:center;

}

.hero h1{

    font-size:75px;
    margin-bottom:15px;

}

.hero h3{

    font-size:35px;
    color:#1E90FF;
    margin-bottom:20px;

}

.hero p{

    width:700px;
    font-size:20px;
    line-height:35px;

}

.button{

    margin-top:40px;

}

.button a{

    text-decoration:none;
    color:white;

    background:#1E90FF;

    padding:15px 35px;

    border-radius:8px;

    margin:10px;

    transition:.3s;

}

.button a:hover{

    background:#0066cc;

}

/*================ STATISTIK ================*/

.statistik{

    display:flex;
    justify-content:center;
    gap:40px;

    margin-top:-120px;
    margin-bottom:80px;

}

.box{

    width:180px;

    background:rgba(255,255,255,.12);

    backdrop-filter:blur(10px);

    border-radius:12px;

    padding:25px;

    text-align:center;

}

.box h2{

    color:#1E90FF;
    font-size:40px;

}

.box p{

    margin-top:10px;

}

/*================ FOOTER ================*/

footer{

    text-align:center;
    padding:30px;
    background:rgba(0,0,0,.4);

}

</style>

</head>

<body>

<nav>

<div class="logo">

PORTO<span>FOLIO</span>

</div>

<ul>

<li><a href="/">Home</a></li>

<li><a href="/profile">Profil</a></li>

<li><a href="/project">Project</a></li>

<li><a href="/hobby">Hobi</a></li>

</ul>

</nav>

<section class="hero">

<h1>Halo, Saya Putra</h1>

<h3>Web Developer • Laravel Developer • UI Designer</h3>

<p>

Saya merupakan siswa SMK Telkom Makassar yang
menyukai dunia Web Development. Saya senang membuat
website menggunakan HTML, CSS, Laravel dan React.

</p>

<div class="button">

<a href="/profile">Lihat Profil</a>

<a href="/project">Project Saya</a>

</div>

</section>

<section class="statistik">

<div class="box">

<h2>3</h2>

<p>Project</p>

</div>

<div class="box">

<h2>5</h2>

<p>Skill</p>

</div>

<div class="box">

<h2>2025</h2>

<p>Mulai Belajar</p>

</div>

</section>

<footer>

© 2026 Putra Portfolio

</footer>

</body>

</html>