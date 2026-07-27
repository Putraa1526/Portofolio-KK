<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tentang Saya | Putra</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
    scroll-behavior:smooth;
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
    top:0;
    width:100%;
    height:80px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:0 80px;

    background:rgba(0,0,0,.35);

    backdrop-filter:blur(8px);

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

    margin-left:35px;

}

nav ul li a{

    text-decoration:none;
    color:white;
    transition:.3s;

}

nav ul li a:hover{

    color:#1E90FF;

}

/*================ HERO =================*/

.hero{

    width:90%;
    margin:auto;

    min-height:100vh;

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding-top:90px;

}

.left{

    flex:1;

}

.left h3{

    color:#1E90FF;
    font-size:25px;

}

.left h1{

    font-size:70px;

    margin:15px 0;

}

.left p{

    width:90%;

    color:#ddd;

    line-height:35px;

    font-size:18px;

}

.btn{

    margin-top:35px;

}

.btn a{

    display:inline-block;

    text-decoration:none;

    color:white;

    background:#1E90FF;

    padding:15px 30px;

    border-radius:8px;

    margin-right:15px;

    transition:.3s;

}

.btn a:hover{

    background:#0066cc;

}

.right{

    flex:1;

    display:flex;
    justify-content:center;

}

.right img{

    width:380px;
    height:380px;

    border-radius:50%;

    object-fit:cover;

    border:8px solid rgba(255,255,255,.2);

    box-shadow:0 0 30px rgba(0,0,0,.5);

}

/*================ SECTION =================*/

section{

    width:90%;
    margin:60px auto;

}

.title{

    text-align:center;

    font-size:40px;

    margin-bottom:40px;

}

.title span{

    color:#1E90FF;

}

.card{

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(10px);

    padding:35px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,.25);

}

.card p{

    color:#ddd;

    line-height:34px;

    font-size:18px;

}

/*================ INFORMASI =================*/

.info{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:25px;

}

.box{

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(10px);

    padding:25px;

    border-radius:15px;

    transition:.3s;

}

.box:hover{

    transform:translateY(-8px);

    background:rgba(30,144,255,.18);

}

.box h3{

    color:#1E90FF;

    margin-bottom:10px;

}

.box p{

    color:#ddd;

}

/*================ SKILL =================*/

.skill{

    display:flex;

    flex-wrap:wrap;

    gap:18px;

    justify-content:center;

}

.skill span{

    background:#1E90FF;

    padding:12px 22px;

    border-radius:30px;

    font-weight:bold;

    transition:.3s;

}

.skill span:hover{

    background:white;

    color:#1E90FF;

}

/*================ PENDIDIKAN =================*/

.timeline{

    display:flex;

    flex-direction:column;

    gap:25px;

}

.timeline-item{

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(10px);

    padding:25px;

    border-left:5px solid #1E90FF;

    border-radius:15px;

}

.timeline-item h3{

    color:#1E90FF;

    margin-bottom:10px;

}

.timeline-item p{

    color:#ddd;

}

/*================ TUJUAN =================*/

.goal{

    text-align:center;

}

.goal p{

    font-size:20px;

    color:#ddd;

    line-height:35px;

}

/*================ MOTTO =================*/

.quote{

    text-align:center;

    font-size:28px;

    font-style:italic;

    color:#1E90FF;

}

/*================ FOOTER =================*/

footer{

    text-align:center;

    padding:35px;

    color:#ccc;

}

/*================ RESPONSIVE =================*/

@media(max-width:900px){

.hero{

    flex-direction:column-reverse;

    text-align:center;

}

.left p{

    width:100%;

}

.right img{

    width:280px;

    height:280px;

    margin-bottom:40px;

}

.info{

    grid-template-columns:1fr;

}

nav{

    padding:0 25px;

}

nav ul li{

    margin-left:18px;

}

.left h1{

    font-size:50px;

}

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

<li><a href="/profile">Tentang Saya</a></li>

<li><a href="/project">Project</a></li>

<li><a href="/hobby">Hobi</a></li>

</ul>

</nav>

<div class="hero">

<div class="left">

<h3>Halo, Saya</h3>

<h1>Sri Putra Arkananta</h1>

<p>

Saya adalah siswa SMK Telkom Makassar jurusan Rekayasa Perangkat Lunak yang memiliki ketertarikan dalam pengembangan website. Saya senang mempelajari teknologi baru, membangun website yang responsif, serta terus mengembangkan kemampuan di bidang Front-End maupun Back-End Development.

</p>

<div class="btn">

<a href="/project">Lihat Project</a>

<a href="/">Kembali</a>

</div>

</div>

<div class="right">

<img src="{{ asset('images/profile.jpg') }}" alt="Profile">

</div>

</div>

<section>

<h1 class="title">Tentang <span>Saya</span></h1>

<div class="card">

<p>

Halo! Perkenalkan, nama saya <b>Sri Putra Arkananta</b>. Saya merupakan siswa SMK Telkom Makassar jurusan Rekayasa Perangkat Lunak. Saya memiliki minat yang besar dalam dunia teknologi, khususnya pengembangan website menggunakan HTML, CSS, JavaScript, PHP, Laravel, React, dan Next.js.

<br><br>

Saya percaya bahwa belajar adalah proses yang tidak pernah berhenti. Karena itu saya selalu berusaha meningkatkan kemampuan dengan membuat berbagai project, mengikuti perkembangan teknologi, dan mencoba hal-hal baru dalam dunia pemrograman.

</p>

</div>

</section>

<section>

<h1 class="title">Informasi <span>Pribadi</span></h1>

<div class="info">

<div class="box">
<h3>👤 Nama Lengkap</h3>
<p>Sri Putra Arkananta</p>
</div>

<div class="box">
<h3>🎂 Tanggal Lahir</h3>
<p>15 Januari 2009</p>
</div>

<div class="box">
<h3>🏫 Sekolah</h3>
<p>SMK Telkom Makassar</p>
</div>

<div class="box">
<h3>💻 Jurusan</h3>
<p>Rekayasa Perangkat Lunak</p>
</div>

<div class="box">
<h3>📍 Domisili</h3>
<p>Makassar, Sulawesi Selatan</p>
</div>

<div class="box">
<h3>📧 Email</h3>
<p>putra.arkananta15@gmail.com</p>
</div>

</div>

</section>

<section>

<h1 class="title">My <span>Skills</span></h1>

<div class="card">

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
<span>GitHub</span>
<span>Figma</span>

</div>

</div>

</section>

<section>

<h1 class="title">Riwayat <span>Pendidikan</span></h1>

<div class="timeline">

<div class="timeline-item">

<h3>SMPN 1 Sungguminasa</h3>

<p><b>2021 - 2024</b></p>



<p>

Menempuh pendidikan di SMPN 1 Sungguminasa serta mengembangkan minat di bidang teknologi dan komputer yang
menjadi bekal untuk melanjutkan ke jurusan Rekayasa Perangkat Lunak.

</p>

</div>

<div class="timeline-item">

<h3>SMK Telkom Makassar</h3>

<p><b>2024 - 2027</b></p>

<p>

Menempuh pendidikan di jurusan Rekayasa Perangkat Lunak dengan fokus pada
pengembangan website, basis data, UI/UX, dan teknologi web modern.

</p>

</div>

</div>

</section>

<section>

<h1 class="title">Tujuan <span>Saya</span></h1>

<div class="card goal">

<p>

Saya ingin menjadi seorang <b>Full Stack Web Developer</b>
yang mampu membangun website modern, responsif,
dan bermanfaat bagi banyak orang.

Saya juga ingin terus meningkatkan kemampuan
dengan mempelajari teknologi terbaru
serta memperbanyak pengalaman melalui berbagai project.

</p>

</div>

</section>

<section>

<h1 class="title">My <span>Motto</span></h1>

<div class="card">

<p class="quote">

"Lebih baik jadi cupu,<br>
Daripada jadi cepu."<br>


</p>

</div>

</section>

<footer>

<p>

© 2026 Putra Portfolio • Made with Laravel

</p>

</footer>

</body>

</html>