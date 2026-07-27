<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hobi Saya</title>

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

    z-index:1000;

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

/*================ CONTENT ================*/

.container{

    width:90%;
    margin:auto;

    padding-top:130px;
    padding-bottom:60px;

}

.title{

    text-align:center;
    margin-bottom:50px;

}

.title h1{

    font-size:45px;
    margin-bottom:10px;

}

.title p{

    color:#ddd;

}

.hobbies{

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

    margin-bottom:15px;

}

.card-content p{

    color:#ddd;
    line-height:28px;

}

.badge{

    margin-top:20px;

}

.badge span{

    display:inline-block;

    padding:8px 15px;

    background:#1E90FF;

    border-radius:20px;

    margin:5px;

    font-size:14px;

}

.footer{

    margin-top:60px;
    text-align:center;
    color:#ccc;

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

<div class="title">

<h1>Hobi Saya</h1>

<p>Beberapa kegiatan yang saya sukai di waktu luang.</p>

</div>

<div class="hobbies">

<!-- Basket -->

<div class="card">

<img src="{{ asset('images/basket.jpg') }}" alt="Basket">

<div class="card-content">

<h2>Basket</h2>

<p>
Saya senang bermain basket karena olahraga ini melatih kerja sama tim,
kecepatan berpikir, serta menjaga kebugaran tubuh.
</p>

</div>

</div>

<!-- Coding -->

<div class="card">

<img src="{{ asset('images/musik.jpg') }}" alt="Coding">

<div class="card-content">

<h2>Musik</h2>

<p>
    Musik adalah salah satu hobi yang saya sukai. Selain mendengarkan
    berbagai genre musik, saya juga senang bermain gitar untuk mengisi
    waktu luang. Bermain gitar membantu saya mengekspresikan kreativitas,
    melatih kesabaran, dan menjadi hiburan yang menyenangkan.
</p>

</div>

</div>

<!-- Gaming -->

<div class="card">

<img src="{{ asset('images/gaming.png') }}" alt="Gaming">

<div class="card-content">

<h2>Gaming</h2>

<p>
Di waktu senggang saya bermain game sebagai hiburan sekaligus untuk
melatih strategi, kerja sama tim, dan kemampuan mengambil keputusan.
</p>

</div>

</div>

</div>

</div>

<div class="footer">

<p>© 2026 Putra Portfolio</p>

</div>

</div>

</body>
</html>