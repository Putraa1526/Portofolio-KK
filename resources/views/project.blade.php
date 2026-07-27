<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project Saya</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    background:
    linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
    url('{{ asset('images/background.jpg') }}');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    color:white;

}

/*================ NAVBAR ================*/

nav{

    position:fixed;
    width:100%;
    height:80px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:0 80px;

    background:rgba(0,0,0,.35);
    backdrop-filter:blur(5px);

}

.logo{

    font-size:35px;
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
    transition:.3s;

}

nav ul li a:hover{

    color:#1E90FF;

}

/*================ BACK BUTTON ================*/

.back{
    position:absolute;
    top:140px;
    left:80px;
}
.back a{

    display:inline-flex;

    align-items:center;

    gap:8px;

    text-decoration:none;

    color:white;

    background:rgba(30,144,255,.2);

    border:1px solid rgba(30,144,255,.5);

    backdrop-filter:blur(10px);

    padding:12px 24px;

    border-radius:12px;

    font-weight:bold;

    transition:.3s;

}

.back a:hover{

    background:#1E90FF;

    transform:translateX(-5px);

    box-shadow:0 8px 20px rgba(30,144,255,.4);

}

/*================ CONTENT ================*/

.container{

    width:90%;
    margin:auto;

    padding-top:130px;
    padding-bottom:50px;

}

.title{

    text-align:center;
    margin-bottom:50px;

}

.title h1{

    font-size:45px;

}

.title p{

    color:#ddd;
    margin-top:10px;

}

.projects{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:30px;

}

.card{

    background:rgba(255,255,255,.10);

    backdrop-filter:blur(15px);

    border-radius:20px;

    overflow:hidden;

    transition:.3s;

    box-shadow:0 0 20px rgba(0,0,0,.3);

}

.card:hover{

    transform:translateY(-10px);

}

.card img{

    width:100%;
    height:220px;

    object-fit:cover;

}

.card-content{

    padding:25px;

}

.card-content h2{

    margin-bottom:10px;

}

.card-content p{

    line-height:26px;
    color:#ddd;

}

/*================ SKILL TAG ================*/

.tech{

    margin:20px 0;

}

.tech span{

    display:inline-block;

    padding:8px 15px;

    background:#1E90FF;

    border-radius:20px;

    margin:5px;

    font-size:14px;

}

.button{

    margin-top:20px;

}

.button a{

    display:inline-block;

    text-decoration:none;

    color:white;

    background:#1E90FF;

    padding:12px 22px;

    border-radius:8px;

    transition:.3s;

}

.button a:hover{

    background:#0066cc;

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

<div class="container">

<div class="back">

    <a href="/profile">← Kembali ke Profil</a>

</div>

<div class="title">

<h1>Project Saya</h1>

<p>Beberapa project yang pernah saya kerjakan.</p>

</div>



</div>

<div class="projects">

<!-- Project 1 -->

<div class="card">

<img src="{{ asset('images/appbatik.png') }}">

<div class="card-content">

<h2>Gallery Batik Lontara</h2>

<p>
Website penjualan batik khas Makassar yang dibuat menggunakan Laravel dan MySQL.
</p>

<div class="tech">

<span>Nextjs</span>

<span>MySQL</span>

</div>

</div>

</div>

<!-- Project 2 -->

<div class="card">

<img src="{{ asset('images/appkasir.png') }}">

<div class="card-content">

<h2>Aplikasi Kasir</h2>

<p>
Aplikasi kasir ini digunakan untuk mengurangi, menambah, dan mendata stok barang stok barang
</p>

<div class="tech">

<span>C#</span>

</div>


</div>

</div>

<!-- Project 3 -->

<div class="card">

<img src="{{ asset('images/appkas.png') }}">

<div class="card-content">

<h2>Aplikasi Uang Kas</h2>

<p>
Aplikasi ini digunakan untuk para siswa dalam mencatat pemasukan, pengeluaran, dan data siswa menganai uang kas
</p>

<div class="tech">

<span>C#</span>

</body>
</html>