<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>SanNews Blog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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

.nav-link.active{
color:#facc15 !important;
}

.nav-link.active::after{
width:100%;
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

/* DARK MODE */

.dark{
background:#121212;
color:white;
}

.dark .card{
background:#1f1f1f;
color:white;
}

.dark .sidebar-card{
background:#1f1f1f;
}

#loader{
position:fixed;
width:100%;
height:100vh;
background:white;
display:flex;
align-items:center;
justify-content:center;
z-index:9999;
}

.dark #loader{
background:#121212;
}

/* BLOG CARD */

.blog-post{
border:none;
border-radius:12px;
overflow:hidden;
margin-bottom:30px;
transition:all .35s ease;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.blog-post:hover{
transform:translateY(-8px);
box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.blog-post img{
transition:transform .4s ease;
}

.blog-post:hover img{
transform:scale(1.05);
}

/* BLOG IMAGE */

.blog-img{
height:320px;
width:100%;
object-fit:cover;
}

/* BLOG CONTENT */

.blog-content{
padding:25px;
}

.blog-meta{
font-size:14px;
color:#6b7280;
}

/* CATEGORY BADGE */

.category{
background:#2563eb;
color:white;
padding:5px 12px;
font-size:12px;
border-radius:20px;
font-weight:600;
}

/* SIDEBAR */

.sidebar-card{
background:white;
padding:20px;
border-radius:12px;
margin-bottom:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* RECENT POST */

.recent-post{
display:flex;
gap:12px;
margin-bottom:15px;
cursor:pointer;
}

.recent-post img{
width:90px;
height:70px;
object-fit:cover;
border-radius:8px;
}

html{
scroll-behavior:smooth;
}

/* FADE IN PAGE */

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


/* CATEGORY HOVER */

.category{
transition:.3s;
}

.category:hover{
background:#1d4ed8;
transform:scale(1.05);
}


/* RECENT POST HOVER */

.recent-post{
transition:.3s;
}

.recent-post:hover{
transform:translateX(8px);
}


/* TRENDING ICON ANIMATION */

.trending-icon{
animation:flame 1.5s infinite alternate;
}

@keyframes flame{
from{transform:scale(1);}
to{transform:scale(1.2);}
}


/* SOCIAL ICON ANIMATION */

.social-icons a{
transition:.4s;
}

.social-icons a:hover{
transform:translateY(-6px) scale(1.15);
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}


/* BLOG IMAGE PARALLAX */

.blog-post:hover img{
transform:scale(1.08) rotate(.5deg);
}

/* FOLLOW US */

.social-icons{
display:flex;
gap:15px;
margin-top:10px;
}

.social-icons a{
display:flex;
align-items:center;
justify-content:center;
width:45px;
height:45px;
border-radius:50%;
font-size:20px;
color:white;
transition:.3s;
text-decoration:none;
}

/* SOCIAL COLORS */

.instagram{background:#E1306C;}
.twitter{background:#1DA1F2;}
.facebook{background:#1877F2;}

.social-icons a:hover{
transform:translateY(-5px) scale(1.15);
box-shadow:0 8px 20px rgba(0,0,0,0.3);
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
<a class="nav-link active" href="blog.php">Blog</a>
</li>

</ul>

<button onclick="toggleDark()" class="btn btn-warning me-3">
🌙 Dark Mode
</button>

<form class="d-flex">
<input class="form-control me-2" type="search" placeholder="Cari artikel">
<button class="btn btn-warning">Search</button>
</form>

</div>
</div>

</nav>


<!-- BLOG CONTENT -->

<div class="container mt-5">

<div class="row g-5">

<!-- BLOG -->

<div class="col-lg-8">

<h3 class="mb-4 fw-bold">Artikel Sistem Informasi</h3>

<div class="blog-post">

<img src="https://picsum.photos/900/400?1" class="blog-img">

<div class="blog-content">

<span class="category">Media Sosial</span>

<h3 class="mt-2">Pemblokiran Akun Media Sosial Anak Di Indonesia</h3>

<p class="blog-meta">12 Maret 2026 • oleh Admin</p>

<p>
Media sosial semakin banyak digunakan oleh anak-anak di Indonesia namun juga menjadi salah satu target dari pemblokiran akun.
</p>

<a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>

</div>

</div>


<div class="blog-post">

<img src="https://picsum.photos/900/400?2" class="blog-img">

<div class="blog-content">

<span class="category">Teknologi</span>

<h3 class="mt-2">Perkembangan Kecerdasan Buatan Semakin Pesat di Tahun 2026</h3>

<p class="blog-meta">11 Maret 2026 • oleh Admin</p>

<p>
Perkembangan teknologi Artificial Intelligence (AI) semakin pesat dan mulai digunakan di berbagai bidang seperti pendidikan, kesehatan, hingga bisnis. Perusahaan teknologi seperti OpenAI dan Google terus mengembangkan teknologi AI yang mampu membantu manusia dalam menyelesaikan berbagai pekerjaan secara otomatis
</p>

<a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>

</div>

</div>


<div class="blog-post">

<img src="https://picsum.photos/900/400?3" class="blog-img">

<div class="blog-content">

<span class="category">Berita Sistem Informasi</span>

<h3 class="mt-2">Sistem Informasi Digital Mulai Menggantikan Proses Manual di Perusahaan</h3>

<p class="blog-meta">10 Maret 2026 • oleh Admin</p>

<p>
Banyak perusahaan kini mulai beralih menggunakan Sistem Informasi Manajemen (SIM) untuk meningkatkan efisiensi kerja. Sistem ini memungkinkan pengolahan data perusahaan dilakukan secara otomatis dan terintegrasi.
</p>

<a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>

</div>

</div>

</div>


<!-- SIDEBAR -->

<div class="col-lg-4">

<div class="sidebar-card">

<h5 class="fw-bold">Tentang SanNews</h5>

<p>
SanNews adalah portal berita teknologi yang dibuat oleh mahasiswa UIN Imam Bonjol Padang prodi Sistem Informasi.
</p>

</div>


<div class="sidebar-card">

<h5 class="fw-bold mb-3">
<span class="trending-icon">🔥</span> Recent Posts
</h5>

<div class="recent-post">
<img src="https://picsum.photos/200/200?4">
<div>
<b>Open AI Meluncurkan Codex di MacOs</b>
<br>
<small class="text-muted">10 Maret 2026</small>
</div>
</div>

<div class="recent-post">
<img src="https://picsum.photos/200/200?5">
<div>
<b>Apple Rilis IOS 18.2 dengan Fitur AI</b>
<br>
<small class="text-muted">9 Maret 2026</small>
</div>
</div>

<div class="recent-post">
<img src="https://picsum.photos/200/200?6">
<div>
<b>Apple Gelar Ajang Developer Daring</b>
<br>
<small class="text-muted">8 Maret 2026</small>
</div>
</div>

</div>


<div class="sidebar-card">

<h5 class="fw-bold">Follow Us</h5>

<div class="social-icons">

<a href="#" class="instagram">
<i class="bi bi-instagram"></i>
</a>

<a href="#" class="twitter">
<i class="bi bi-twitter-x"></i>
</a>

<a href="#" class="facebook">
<i class="bi bi-facebook"></i>
</a>

</div>

</div>

</div>

</div>
</div>


<!-- FOOTER -->

<footer class="text-center p-4 mt-5">

<p class="mb-1">© 2026 Ihsanul Hakim</p>

<p class="text-secondary">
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