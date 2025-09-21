<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"rel="stylesheet"integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"crossorigin="anonymous">

<style>
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); /* أزرق بنفسجي */
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.wrapper {
    width: 850px;
    max-width: 95%;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    display: flex;
    flex-wrap: wrap;
}

.image-side {
    flex: 1;
    min-width: 300px;
    background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=60')
                center/cover no-repeat;
    position: relative;
}
.image-side::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.3);
}

.form-side {
    flex: 1;
    min-width: 300px;
    padding: 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.form-side h2 {
    font-weight: 700;
    color: #667eea; 
    margin-bottom: 1.5rem;
    text-align: center;
}
.form-control, .form-select {
    border-radius: 12px;
    padding: 0.7rem 1rem;
    border: 1px solid #ddd;
    margin-bottom: 1rem;
}
.form-control:focus, .form-select:focus {
    box-shadow: none;
    border-color: #667eea;
}
.btn-register {
    background: #667eea;
    border: none;
    border-radius: 12px;
    padding: 0.7rem;
    font-weight: 600;
    color: #fff;
    transition: 0.3s;
    width: 100%;
}
.btn-register:hover {
    background: #5a67d8;
    transform: translateY(-2px);
}
.text-danger {
    font-size: 0.9rem;
    color: #d9534f !important;
}
@media (max-width: 768px){
    .wrapper {flex-direction: column;}
    .image-side {height: 200px;}
}
</style>
</head>
<body>

<div class="wrapper">
    <div class="image-side"></div>

    <div class="form-side">
        <h2>Create Your Account</h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <input type="text" name="name" class="form-control" placeholder="Full Name">
            @error('name') <div class="text-danger">{{ $message }}</div>@enderror

            <input type="email" name="email" class="form-control" placeholder="Email Address">
            @error('email') <div class="text-danger">{{ $message }}</div>@enderror

            <input type="password" name="password" class="form-control" placeholder="Password">
            @error('password') <div class="text-danger">{{ $message }}</div>@enderror

            <select name="role" class="form-select">
                <option value="">-- Select Role --</option>
                <option value="student">Student</option>
                <option value="instructor">Instructor</option>
            </select>
            @error('role') <div class="text-danger">{{ $message }}</div>@enderror

            <button type="submit" class="btn-register mt-2">Register</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"crossorigin="anonymous"></script>
</body>
</html>