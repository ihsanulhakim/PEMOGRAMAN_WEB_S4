<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">


<title>SanNews - Pricing</title>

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

/* NAVBAR */

.navbar{
background:#1f2937 !important;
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

.nav-link.active{
color:#facc15 !important;
}

.nav-link.active::after{
width:100%;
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

.dark .pricing-card{
background:#1f1f1f;
}

.dark .feature-list li{
color:#e5e7eb;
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

/* TITLE */

.section-title{
font-weight:700;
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

/* PRICING CARD */

.pricing-card{
border:none;
border-radius:12px;
overflow:hidden;
transition:all .35s ease;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
position:relative;
}

.pricing-card:hover{
transform:translateY(-8px);
box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

/* POPULAR PLAN */

.popular{
border:2px solid #2563eb;
}

.popular-badge{
position:absolute;
top:-12px;
left:50%;
transform:translateX(-50%);
background:#2563eb;
color:white;
padding:6px 16px;
font-size:13px;
border-radius:20px;
font-weight:600;
}

/* PRICE */

.price{
font-size:38px;
font-weight:bold;
color:#2563eb;
}

/* FEATURE LIST */

.feature-list{
list-style:none;
padding:0;
}

.feature-list li{
padding:8px 0;
border-bottom:1px solid #eee;
}

.dark .feature-list li{
border-bottom:1px solid #333;
}

/* BUTTON */

.btn-sannews{
background:#2563eb;
border:none;
}

.btn-sannews:hover{
background:#1d4ed8;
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
<a class="nav-link active" href="pricing.php">Pricing</a>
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


<!-- PRICING -->

<section class="container py-5">

<div class="text-center mb-5">

<h1 class="section-title">
Paket Berlangganan SanNews
</h1>

<p class="text-secondary">
Nikmati berita premium, analisis mendalam, dan konten eksklusif dari SanNews.
</p>

</div>

<div class="row g-4">

<!-- FREE -->

<div class="col-lg-4">

<div class="card pricing-card text-center h-100">

<div class="card-body p-4">

<h5 class="fw-bold mb-3">Free</h5>

<div class="price">
Rp0
</div>

<p class="text-secondary">per bulan</p>

<ul class="feature-list mb-4 text-start">

<li>✔ Akses berita umum</li>
<li>✔ 5 artikel premium / bulan</li>
<li>✔ Newsletter mingguan</li>
<li>✔ Komentar di artikel</li>

</ul>

<button class="btn btn-outline-primary w-100">
Mulai Gratis
</button>

</div>

</div>

</div>


<!-- PRO -->

<div class="col-lg-4">

<div class="card pricing-card popular text-center h-100">

<div class="popular-badge">
Terpopuler
</div>

<div class="card-body p-4">

<h5 class="fw-bold mb-3">Pro</h5>

<div class="price">
Rp49K
</div>

<p class="text-secondary">per bulan</p>

<ul class="feature-list mb-4 text-start">

<li>✔ Semua fitur Free</li>
<li>✔ Akses semua artikel premium</li>
<li>✔ Bebas iklan</li>
<li>✔ Newsletter harian</li>
<li>✔ Notifikasi berita penting</li>

</ul>

<button class="btn btn-sannews text-white w-100">
Berlangganan
</button>

</div>

</div>

</div>


<!-- ENTERPRISE -->

<div class="col-lg-4">

<div class="card pricing-card text-center h-100">

<div class="card-body p-4">

<h5 class="fw-bold mb-3">Enterprise</h5>

<div class="price">
Rp99K
</div>

<p class="text-secondary">per bulan</p>

<ul class="feature-list mb-4 text-start">

<li>✔ Semua fitur Pro</li>
<li>✔ Akses riset eksklusif</li>
<li>✔ Webinar jurnalis SanNews</li>
<li>✔ Support prioritas</li>
<li>✔ Akses API berita</li>

</ul>

<button class="btn btn-dark w-100">
Hubungi Kami
</button>

</div>

</div>

</div>

</div>

</section>


<!-- FOOTER -->

<footer class="text-center p-4 mt-5">

<p class="mb-1">© 2026 Ihsanul Hakim</p>

<p class="text-secondary mb-0">
Website portal berita SanNews Sistem Informasi
</p>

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