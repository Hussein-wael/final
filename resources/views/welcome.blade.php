<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous">

<style>
body {
    background: #f7f7f7;
    margin:0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}

.navbar-custom {
    background: #fff;
    padding: 1rem 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.navbar-custom .navbar-brand {
    font-weight: 700;
    font-size: 1.3rem;
    letter-spacing: 1px;
}
.navbar-custom .nav-link {
    margin-left: 1.5rem;
    color: #333;
    font-weight: 500;
}
.navbar-custom .nav-link:hover {
    color: #0d6efd;
}

.hero {
    position: relative;
    padding: 6rem 1rem;
    text-align: center;
    background: #f7f7f7;
    flex: 1; 
}
.hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: .5rem;
}
.hero h2 {
    font-size: 1.5rem;
    font-weight: 400;
    margin-bottom: 1.5rem;
    color: #666;
}
.hero p {
    max-width: 600px;
    margin: 0 auto 2rem;
    color: #555;
}
.hero .btn-learn {
    padding: 0.7rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 30px;
}
.hero::before {
    content:"";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 250px;
    background: url('https://www.transparenttextures.com/patterns/wavecut.png') center/cover repeat;
    opacity: 0.2;
}

footer {
    background: #fff;
    text-align: center;
    padding: 1rem;
    box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
    font-size: 0.9rem;
    color: #555;
}
footer a {
    color: #0d6efd;
    text-decoration: none;
    margin: 0 5px;
}
footer a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand text-primary fw-bold" href="">My<span class="text-dark"> Final Task</span></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">  <a class="btn btn-info ms-2" href="{{ route('users.create') }}" style="color:#0d6efd;">Register Here</a></li>
        <li class="nav-item"><a class="btn btn-primary ms-2" href="https://www.facebook.com/share/1BAucZ1Z37/">Facebook</a></li>
        <a href="https://wa.me/201097331582" target="_blank" class="btn btn-success ms-2">
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <h1>Welcome To Our clinic</h1>
  <h2> Please Register to acsess and see the patients and see their treatments </h2>
</section>

<footer>
   <a href="https://www.facebook.com/share/1BAucZ1Z37/" target="_blank">Facebook</a> ///
   <a href="https://wa.me/201097331582" target="_blank">WhatsApp</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>
