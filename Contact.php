<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Contact - SanNews</title>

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

/* CONTACT SECTION */

.contact-card{
    background:white;
    border-radius:12px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.contact-title{
    font-weight:700;
    margin-bottom:25px;
}

.contact-info{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
}

.contact-icon{
    font-size:26px;
    color:#2563eb;
}

.form-control{
    border-radius:8px;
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

.contact-card{
background:white;
border-radius:12px;
padding:30px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:all .35s ease;
}

.contact-card:hover{
transform:translateY(-6px);
box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

.contact-info{
display:flex;
align-items:center;
gap:15px;
margin-bottom:20px;
transition:.3s;
cursor:pointer;
}

.contact-info:hover{
transform:translateX(6px);
}

.contact-icon{
font-size:26px;
color:#2563eb;
animation:iconPulse 2s infinite;
}

@keyframes iconPulse{
0%{transform:scale(1);}
50%{transform:scale(1.15);}
100%{transform:scale(1);}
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

.btn-send{
background:#2563eb;
border:none;
transition:.3s;
}

.btn-send:hover{
background:#1d4ed8;
transform:translateY(-3px);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

/* BUTTON */

.btn-send{
    background:#2563eb;
    border:none;
}

.btn-send:hover{
    background:#1d4ed8;
}

/* DARK MODE SUPPORT */

.dark .contact-card{
    background:#1f1f1f;
}

.dark .form-control{
    background:#2a2a2a;
    color:white;
    border:none;
}

/* FOOTER */

footer{
    background:#1f2937;
    color:white;
}

/* DARK MODE BUTTON FIX */

.dark .btn-send{
    background:#3b82f6;
    color:white;
}

.dark .btn-send:hover{
    background:#2563eb;
}

/* Pastikan tulisan tetap terlihat */

.dark textarea,
.dark input{
    color:white;
}

.dark textarea::placeholder,
.dark input::placeholder{
    color:#cccccc;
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
<a class="nav-link active" href="contact.php">Contact</a>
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


<!-- CONTACT SECTION -->

<section class="container py-5">

<div class="row g-4">

<!-- INFO KONTAK -->

<div class="col-lg-5">

<div class="contact-card">

<h3 class="contact-title">
<i class="bi bi-chat-dots text-primary"></i>
Hubungi Tim SanNews
</h3>

<div class="contact-info">
<div class="contact-icon">
<i class="bi bi-telephone"></i>
</div>
<div>
<strong>Phone</strong><br>
+62 857 3204 7263
</div>
</div>

<div class="contact-info">
<div class="contact-icon">
<i class="bi bi-envelope"></i>
</div>
<div>
<strong>Email</strong><br>
info@sannews.com
</div>
</div>

<div class="contact-info">
<div class="contact-icon">
<i class="bi bi-geo-alt"></i>
</div>
<div>
<strong>Location</strong><br>
Padang, Sumatera Barat, Indonesia
</div>
</div>

<div class="contact-info">
<div class="contact-icon">
<i class="bi bi-clock"></i>
</div>
<div>
<strong>Working Hours</strong><br>
Mon - Sat (09:00 - 18:00)
</div>
</div>

</div>

</div>


<!-- FORM KONTAK -->

<div class="col-lg-7">

<div class="contact-card">

<h3 class="contact-title">Kirim Pesan</h3>

<form>

<div class="row mb-3">

<div class="col-md-6">
<input type="text" class="form-control" placeholder="First Name">
</div>

<div class="col-md-6">
<input type="text" class="form-control" placeholder="Last Name">
</div>

</div>

<div class="row mb-3">

<div class="col-md-6">
<input type="text" class="form-control" placeholder="Mobile Number">
</div>

<div class="col-md-6">
<input type="email" class="form-control" placeholder="Email">
</div>

</div>

<div class="mb-3">
<textarea class="form-control" rows="5" placeholder="Message"></textarea>
</div>

<button class="btn btn-send text-white w-100">
Send Message
</button>

</form>

</div>

</div>

</div>

</section>

<!-- GOOGLE MAP -->

<div class="mt-4">

<iframe 
src="https://www.google.com/maps?q=UIN%20Imam%20Bonjol%20Padang&output=embed"
width="100%" 
height="250"
style="border:0;border-radius:10px;">
</iframe>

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