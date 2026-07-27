<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Putra</title>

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

/* ================= NAVBAR ================= */

nav{

    position:fixed;
    top:0;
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

/* ================= PROFILE ================= */

.container{

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding-top:100px;
    padding-bottom:50px;

}

.card{

    width:900px;

    background:rgba(255,255,255,.10);

    backdrop-filter:blur(15px);

    border-radius:20px;

    padding:40px;

    display:flex;

    gap:40px;

    box-shadow:0 0 20px rgba(0,0,0,.3);

}

.left{

    width:35%;
    text-align:center;

}

.left img{

    width:220px;
    height:220px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid white;

}

.left h2{

    margin-top:20px;
    font-size:35px;

}

.left p{

    color:#bdbdbd;

}

.right{

    flex:1;

}

.right h1{

    color:#1E90FF;
    margin-bottom:20px;

}

.info{

    margin-bottom:30px;

}

.info p{

    margin:12px 0;
    font-size:18px;

}

.skill{

    display:flex;
    flex-wrap:wrap;
    gap:15px;

}

.skill span{

    background:#1E90FF;

    padding:10px 18px;

    border-radius:30px;

    font-weight:bold;

}

.button{

    margin-top:40px;

}

.button a{

    display:inline-block;

    text-decoration:none;

    color:white;

    background:#1E90FF;

    padding:14px 30px;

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

<div class="card">

<div class="left">

<img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil">

<h2>Putra</h2>

<p>Web Developer</p>

</div>

<div class="right">

<h1>Tentang Saya</h1>

<div class="info">

<p><b>Nama :</b> Sri Putra Arkananta</p>

<p><b>Sekolah :</b> SMK Telkom Makassar</p>

<p><b>Jurusan :</b> Rekayasa Perangkat Lunak</p>

<p><b>Email :</b> putra@email.com</p>

<p><b>Alamat :</b> Makassar, Sulawesi Selatan</p>

</div>

<h1>Skill</h1>

<div class="skill">

<span>HTML</span>

<span>CSS</span>

<span>JavaScript</span>

<span>PHP</span>

<span>Laravel</span>

<span>React</span>

<span>Next.js</span>

<span>MySQL</span>

<span>Git</span>

</div>

<div class="button">

<a href="/project">Lihat Project →</a>

</div>

</div>

</div>

</div>

</body>
</html>