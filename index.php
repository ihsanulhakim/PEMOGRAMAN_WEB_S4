<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>SanNews - Portal Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:#f5f7fb;
}

/* HEADER */

header{
    background:linear-gradient(45deg,#1e3c72,#2a5298);
    color:white;
}

/* HEADLINE SLIDER */

.headline-img{
height:420px;
object-fit:cover;
border-radius:12px;
}

/* DARK OVERLAY */

.headline-overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:linear-gradient(to top,rgba(0,0,0,.7),rgba(0,0,0,.2));
border-radius:12px;
}

/* CAPTION STYLE */

.headline-caption{
bottom:40px;
text-align:left;
animation:slideUp .8s ease;
}

.headline-caption h2{
font-weight:700;
font-size:28px;
}

.headline-caption p{
font-size:15px;
max-width:500px;
}

/* TEXT ANIMATION */

@keyframes slideUp{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* HEADLINE IMAGE */

.headline-img{
height:420px;
object-fit:cover;
border-radius:12px;
transition:transform 6s ease;
}

/* ZOOM EFFECT */

.carousel-item.active img{
transform:scale(1.08);
}

/* DARK OVERLAY */

.headline-overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:linear-gradient(to top,rgba(0,0,0,.7),rgba(0,0,0,.2));
border-radius:12px;
}

/* CAPTION */

.headline-caption{
bottom:40px;
text-align:left;
animation:slideUp 1s ease;
max-width:550px;
}

.headline-caption h2{
font-weight:700;
font-size:30px;
}

.headline-caption p{
font-size:15px;
}

/* TEXT ANIMATION */

@keyframes slideUp{

from{
opacity:0;
transform:translateY(40px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* NAVBAR MODERN */

.navbar{
backdrop-filter:blur(10px);
background:rgba(31,41,55,0.9) !important;
transition:all .4s ease;
}

/* LOGO STYLE */

.navbar-brand{
font-size:24px;
letter-spacing:1px;
transition:.3s;
}

.navbar-brand:hover{
color:#facc15 !important;
text-shadow:0 0 10px rgba(250,204,21,.8);
}

/* NAV LINK */

.nav-link{
position:relative;
font-weight:500;
padding:8px 14px !important;
transition:.3s;
}

/* UNDERLINE ANIMATION */

.nav-link::after{
content:"";
position:absolute;
left:0;
bottom:0;
width:0%;
height:2px;
background:#facc15;
transition:.4s;
}

.nav-link:hover::after{
width:100%;
}

/* HOVER EFFECT */

.nav-link:hover{
color:#facc15 !important;
transform:translateY(-2px);
}

/* SEARCH BAR STYLE */

.navbar .form-control{
background:rgba(255,255,255,0.1);
border:none;
color:white;
}

.navbar .form-control::placeholder{
color:#d1d5db;
}

.navbar .form-control:focus{
background:rgba(255,255,255,0.15);
box-shadow:0 0 8px rgba(59,130,246,.5);
}

/* BUTTON EFFECT */

.btn-warning{
position:relative;
overflow:hidden;
transition:.3s;
}

.btn-warning::before{
content:"";
position:absolute;
top:0;
left:-100%;
width:100%;
height:100%;
background:linear-gradient(120deg,transparent,rgba(255,255,255,.4),transparent);
transition:.6s;
}

.btn-warning:hover::before{
left:100%;
}

/* NAVBAR SCROLL EFFECT */

.navbar.scrolled{
background:#111827 !important;
box-shadow:0 10px 30px rgba(0,0,0,.5);
}

/* NAVBAR ANIMATION */

.navbar{
animation:slideDown .8s ease;
}

@keyframes slideDown{
from{
transform:translateY(-60px);
opacity:0;
}
to{
transform:translateY(0);
opacity:1;
}
}

/* INDICATOR STYLE */

.carousel-indicators button{
width:10px;
height:10px;
border-radius:50%;
}

/* DARK MODE */

.dark{
    background:#121212;
    color:white;
}

.dark .card{
    background:#1f1f1f;
    color:white;
}

.dark .trending-box{
    background:#1f1f1f;
    color:white;
}

.dark .trending-number{
    color:#60a5fa;
}

.dark .trending-list li:hover{
    background:#3b82f6;
}

.nav-link.active{
color:#facc15 !important;
}

.nav-link.active::after{
width:100%;
}

/* HERO BERITA */

.hero-title{
font-size:38px;
line-height:1.3;
}

/* HERO IMAGE */

.hero-image{
position:relative;
overflow:hidden;
border-radius:12px;
}

.hero-image img{
transition:transform .5s ease;
}

.hero-image:hover img{
transform:scale(1.05);
}

/* CATEGORY BADGE */

.category-badge{
position:absolute;
top:15px;
left:15px;
background:#2563eb;
color:white;
padding:6px 14px;
font-size:13px;
font-weight:600;
border-radius:20px;
}

/* DARK MODE SUPPORT */

.dark .hero-title{
color:white;
}

.dark .lead{
color:#cbd5e1 !important;
}

/* NAVBAR */

.navbar{
    background:#1f2937 !important;
}

/* CARD BERITA */

.news-card{
    border:none;
    border-radius:12px;
    overflow:hidden;
    transition:all .35s ease;
}

.news-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.news-card img{
    transition:transform .4s ease;
}

.news-card:hover img{
    transform:scale(1.1);
}

/* HEADLINE */

.headline-img{
    height:420px;
    object-fit:cover;
    border-radius:10px;
}

.form-control{
border-radius:8px;
transition:.3s;
}

.form-control:focus{
border-color:#2563eb;
box-shadow:0 0 10px rgba(37,99,235,0.4);
transform:scale(1.02);
}

/* PAGE ANIMATION */

body{
animation:fadePage .8s ease;
}

@keyframes fadePage{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* TRENDING NEWS */

.trending-box{
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.trending-title{
    font-weight:700;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:8px;
}

.trending-list{
    list-style:none;
    padding:0;
}

.trending-list li{
    display:flex;
    gap:15px;
    padding:12px;
    border-radius:8px;
    transition:.3s;
    cursor:pointer;
}

.trending-list li:hover{
    background:#2563eb;
    color:white;
    transform:translateX(6px);
}

.trending-number{
    font-weight:bold;
    font-size:18px;
    color:#2563eb;
}

.trending-list li:hover .trending-number{
    color:white;
}

/* ICON ANIMATION */

.trending-icon{
    animation:flame 1.5s infinite alternate;
}

@keyframes flame{
    from{transform:scale(1);}
    to{transform:scale(1.2);}
}


/* FOOTER */

footer{
    background:#1f2937;
    color:white;
}

</style>

</head>

<body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- HEADER -->

<header class="text-center py-4">
<h1 class="fw-bold">SanNews</h1>
<p>Portal Berita Sistem & Informasi</p>
</header>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">

<div class="container">

<a class="navbar-brand fw-bold text-warning" href="#">SanNews</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>

<li class="nav-item">
<a class="nav-link" href="pricing.php">Pricing</a>
</li>

<li class="nav-item">
<a class="nav-link" href="blog.php">Blog</a>
</li>

</ul>

<button onclick="toggleDark()" class="btn btn-warning me-3">
🌙 Dark Mode
</button>

<form class="d-flex">
<input class="form-control me-2" type="search" placeholder="Cari berita">
<button class="btn btn-warning">Search</button>
</form>

</div>
</div>
</nav>

<!-- HEADLINE -->

<!-- HERO BERITA UTAMA -->

<section class="container py-5">

<div class="row align-items-center g-5">

<!-- GAMBAR BERITA -->

<div class="col-lg-6">

<div class="hero-image">

<img src="https://picsum.photos/800/500?tech" 
class="img-fluid rounded shadow-lg" 
alt="Berita Utama">

<span class="category-badge">Teknologi</span>

</div>

</div>


<!-- KONTEN BERITA -->

<div class="col-lg-6">

<p class="text-primary fw-semibold mb-2">
Breaking News • 12 Maret 2026
</p>

<h1 class="fw-bold mb-3 hero-title">
AI Mengubah Dunia Teknologi Global
</h1>

<p class="lead text-muted mb-4">
Perkembangan Artificial Intelligence semakin pesat dan mulai digunakan 
di berbagai sektor seperti kesehatan, pendidikan, bisnis, dan industri digital.
</p>

<div class="d-flex gap-3">

<a href="#" class="btn btn-primary btn-lg">
Baca Selengkapnya
</a>

<a href="#" class="btn btn-outline-secondary btn-lg">
Berita Lainnya
</a>

</div>

</div>

</div>

</section>

<div class="container mt-4 mb-5">

<div id="headlineNews" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">

<!-- INDICATOR -->
<div class="carousel-indicators">

<button type="button" data-bs-target="#headlineNews" data-bs-slide-to="0" class="active"></button>
<button type="button" data-bs-target="#headlineNews" data-bs-slide-to="1"></button>
<button type="button" data-bs-target="#headlineNews" data-bs-slide-to="2"></button>

</div>

<div class="carousel-inner">

<!-- SLIDE 1 -->
<div class="carousel-item active">

<img src="https://picsum.photos/1200/420?tech" class="d-block w-100 headline-img">

<div class="headline-overlay"></div>

<div class="carousel-caption headline-caption">

<h2>Sistem Cloud Computing Semakin Populer</h2>

<p>Banyak perusahaan mulai menggunakan cloud computing untuk menyimpan dan mengelola data mereka. Platform seperti Amazon Web Services dan Microsoft menyediakan layanan cloud yang memungkinkan perusahaan mengakses data kapan saja dan dari mana saja..</p>

<a href="#" class="btn btn-primary btn-sm">
Baca Selengkapnya
</a>

</div>

</div>

<!-- SLIDE 2 -->
<div class="carousel-item">

<img src="https://picsum.photos/1200/420?ai" class="d-block w-100 headline-img">

<div class="headline-overlay"></div>

<div class="carousel-caption headline-caption">

<h2>Teknologi Jaringan 5G Mulai Meluas</h2>

<p>Beberapa negara mulai mengembangkan jaringan 5G untuk meningkatkan kecepatan internet. Perusahaan teknologi seperti Huawei dan Ericsson berperan dalam pengembangan infrastruktur jaringan tersebut..</p>

<a href="#" class="btn btn-primary btn-sm">
Baca Selengkapnya
</a>

</div>

</div>

<!-- SLIDE 3 -->
<div class="carousel-item">

<img src="https://picsum.photos/1200/420?technology" class="d-block w-100 headline-img">

<div class="headline-overlay"></div>

<div class="carousel-caption headline-caption">

<h2>Sistem Keamanan Siber Semakin Diperkuat</h2>

<p>Ancaman serangan siber semakin meningkat sehingga perusahaan teknologi memperkuat sistem keamanan mereka. Perusahaan keamanan seperti Kaspersky mengembangkan teknologi perlindungan data yang lebih canggih.</p>

<a href="#" class="btn btn-primary btn-sm">
Baca Selengkapnya
</a>

</div>

</div>

</div>

<!-- BUTTON PREV -->
<button class="carousel-control-prev" data-bs-target="#headlineNews" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<!-- BUTTON NEXT -->
<button class="carousel-control-next" data-bs-target="#headlineNews" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>
</div>

<!-- BERITA + SIDEBAR -->

<div class="container mb-5">
<div class="row">

<!-- BERITA TERKINI -->

<div class="col-lg-8">

<h3 class="mb-4">Berita Terkini</h3>

<div class="row g-4">

<div class="col-md-6">
<div class="card news-card h-100">
<img src="https://picsum.photos/400/250?4">
<div class="card-body">
<h5>Apple Merilis Chip M5 Pro dan M5 Max</h5>
<p>Chip M5 Pro dan M5 Max dengan Fusion Architecture baru, CPU dan GPU generasi terbaru dengan Neural Accelerator, serta bandwidth memori lebih tinggi..</p>
<small class="text-muted">12 Maret 2026</small>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card news-card h-100">
<img src="https://picsum.photos/400/250?5">
<div class="card-body">
<h5>Inovasi Prosesor AMD Ryzen AI 400 Series</h5>
<p>AMD memperkenalkan jajaran prosesor Ryzen AI 400 Series terbaru untuk PC desktop dan laptop. Prosesor ini akan mulai tersedia pada kuartal kedua 2026..</p>
<small class="text-muted">11 Maret 2026</small>
</div>
</div>
</div>

</div>
</div>

<!-- TRENDING NEWS -->

<div class="col-lg-4">

<div class="trending-box">

<h4 class="trending-title">
<span class="trending-icon">🔥</span>
Trending News
</h4>

<ul class="trending-list">

<li>
<span class="trending-number">1</span>
<span>Open AI Meluncurkan Codex di MacOs</span>
</li>

<li>
<span class="trending-number">2</span>
<span>Apple Pastikan MacOS 27 "Putus Hubungan" Dengan Intel</span>
</li>

<li>
<span class="trending-number">3</span>
<span>Cara Menggunakan ChatGPT Atlas,Browser AI,Baru Open AI</span>
</li>

<li>
<span class="trending-number">4</span>
<span>Apple Gelar Ajang Kumpulan Developer Daring</span>
</li>

<li>
<span class="trending-number">5</span>
<span>Apple Rilis IOS 18.2 dengan Fitur AI yang Lebih Canggih</span>
</li>

</ul>

</div>
</div>

</div>
</div>

<!-- FOOTER -->

<footer class="text-center p-4">

<p class="mb-1">© 2026 Ihsanul Hakim</p>
<p class="text-secondary">Website portal berita SanNews Sistem Informasi</p>

</footer>

<script>

function toggleDark(){
document.body.classList.toggle("dark");
}
window.addEventListener("load",function(){
document.getElementById("loader").style.display="none";
});

window.addEventListener("scroll",function(){

let navbar=document.querySelector(".navbar");

if(window.scrollY>50){
navbar.classList.add("scrolled");
}else{
navbar.classList.remove("scrolled");
}

});

</script>

</body>
</html>