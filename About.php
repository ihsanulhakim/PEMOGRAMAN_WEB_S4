<!doctype html>

<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>About - SanNews</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
font-family:'Segoe UI',sans-serif;
background:#f5f7fb;
animation:fadePage .8s ease;
}

/* PAGE ANIMATION */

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

/* HEADER */

header{
background:linear-gradient(45deg,#1e3c72,#2a5298);
color:white;
}

/* NAVBAR */

.navbar{
background:#1f2937 !important;
backdrop-filter:blur(10px);
}

.navbar-brand{
font-size:24px;
letter-spacing:1px;
}

.nav-link{
position:relative;
font-weight:500;
}

.nav-link::after{
content:"";
position:absolute;
left:0;
bottom:0;
width:0%;
height:2px;
background:#facc15;
transition:.3s;
}

.nav-link:hover::after{
width:100%;
}

.nav-link:hover{
color:#facc15 !important;
}

/* HERO */

.about-hero{
background:url('https://picsum.photos/1600/900?technology') center/cover fixed;
padding:140px 20px;
position:relative;
}

.about-hero::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.55);
}

.about-hero .container{
position:relative;
z-index:2;
}

/* CARD */

.about-card{
transition:.35s;
}

.about-card:hover{
transform:translateY(-10px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}

/* TEAM */

.team-card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.35s;
}

.team-card:hover{
transform:translateY(-12px);
box-shadow:0 20px 40px rgba(0,0,0,.15);
}

/* STATS */

.stats-section{
background:#1f2937;
padding:80px 20px;
}

/* SCROLL ANIMATION */

.reveal{
opacity:0;
transform:translateY(40px);
transition:all .8s ease;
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

footer{
background:#1f2937;
color:white;
}

</style>

</head>

<body>

<!-- HEADER -->

<header class="text-center py-4">
<h1 class="fw-bold">SanNews</h1>
<p>Portal Berita Sistem Informasi & Teknologi</p>
</header>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">

<div class="container">

<a class="navbar-brand fw-bold text-warning" href="index.php">SanNews</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="about.php">About</a>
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

<button onclick="toggleDark()" class="btn btn-warning">
🌙 Dark Mode
</button>

</div>
</div>
</nav>

<!-- HERO -->

<section class="about-hero">

<div class="container text-center text-white">

<h1 class="display-4 fw-bold mb-3">
Tentang SanNews
</h1>

<p class="lead">
Portal berita teknologi, sistem informasi, dan perkembangan digital modern.
</p>

</div>

</section>

<!-- ABOUT -->

<section class="container py-5 reveal">

<div class="row align-items-center g-5">

<div class="col-lg-6">
<img src="https://picsum.photos/700/450?ai" class="img-fluid rounded shadow-lg">
</div>

<div class="col-lg-6">

<h2 class="fw-bold mb-3">Apa itu SanNews?</h2>

<p class="text-muted">
SanNews adalah portal berita digital yang menghadirkan informasi terbaru
tentang teknologi, sistem informasi, inovasi digital, dan perkembangan dunia IT.
</p>

<p class="text-muted">
Kami berkomitmen menyajikan berita yang akurat, cepat, dan mudah dipahami
oleh pembaca dari berbagai kalangan.
</p>

</div>

</div>

</section>

<!-- VISI MISI -->

<section class="bg-light py-5 reveal">

<div class="container">

<div class="row g-4">

<div class="col-md-6">

<div class="card shadow border-0 p-4 about-card">

<h3 class="fw-bold text-primary">Visi</h3>

<p>
Menjadi portal berita teknologi terpercaya yang memberikan informasi
digital terbaru kepada masyarakat luas.
</p>

</div>

</div>

<div class="col-md-6">

<div class="card shadow border-0 p-4 about-card">

<h3 class="fw-bold text-primary">Misi</h3>

<ul>

<li>Menyediakan berita teknologi terbaru</li>
<li>Menyampaikan informasi yang akurat</li>
<li>Mengembangkan wawasan digital pembaca</li>
<li>Menjadi sumber referensi teknologi</li>

</ul>

</div>

</div>

</div>

</div>

</section>

<!-- STATS -->

<section class="stats-section text-white text-center">

<div class="container">

<div class="row">

<div class="col-md-3">
<h2 class="counter" data-target="120">0</h2>
<p>Artikel</p>
</div>

<div class="col-md-3">
<h2 class="counter" data-target="50000">0</h2>
<p>Pembaca</p>
</div>

<div class="col-md-3">
<h2 class="counter" data-target="25">0</h2>
<p>Kategori</p>
</div>

<div class="col-md-3">
<h2 class="counter" data-target="2026">0</h2>
<p>Tahun Berdiri</p>
</div>

</div>

</div>

</section>

<!-- TEAM -->

<section class="container py-5 reveal">

<h2 class="text-center fw-bold mb-5">
Tim SanNews
</h2>

<div class="row g-4 text-center">

<div class="col-md-4">

<div class="team-card">

<img src="https://i.pravatar.cc/150?img=12" class="rounded-circle mb-3">

<h5 class="fw-bold">Ihsanul Hakim</h5>

<p class="text-muted">Founder & Developer</p>

</div>

</div>

<div class="col-md-4">

<div class="team-card">

<img src="https://i.pravatar.cc/150?img=7" class="rounded-circle mb-3">

<h5 class="fw-bold">Editor SanNews</h5>

<p class="text-muted">Content Editor</p>

</div>

</div>

<div class="col-md-4">

<div class="team-card">

<img src="https://i.pravatar.cc/150?img=5" class="rounded-circle mb-3">

<h5 class="fw-bold">Tech Writer</h5>

<p class="text-muted">Technology Journalist</p>

</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="text-center p-4">

<p class="mb-1">© 2026 Ihsanul Hakim</p>

<p class="text-secondary">
Website portal berita SanNews Sistem Informasi
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* DARK MODE */

function toggleDark(){
document.body.classList.toggle("dark");
}

/* SCROLL REVEAL */

const reveals=document.querySelectorAll(".reveal");

window.addEventListener("scroll",()=>{

reveals.forEach(el=>{

let top=el.getBoundingClientRect().top;
let windowHeight=window.innerHeight;

if(top<windowHeight-100){
el.style.opacity=1;
el.style.transform="translateY(0)";
}

});

});

/* COUNTER */

const counters=document.querySelectorAll(".counter");

counters.forEach(counter=>{

const update=()=>{

const target=+counter.getAttribute("data-target");
const count=+counter.innerText;

const speed=200;
const increment=target/speed;

if(count<target){
counter.innerText=Math.ceil(count+increment);
setTimeout(update,10);
}else{
counter.innerText=target;
}

};

update();

});

</script>

</body>
</html>
