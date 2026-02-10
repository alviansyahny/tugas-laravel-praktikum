<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Alvin App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        .hero-section { padding: 100px 0; background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%); color: white; border-radius: 0 0 50px 50px; }
        .card-custom { border: none; border-radius: 20px; transition: 0.3s; }
        .card-custom:hover { transform: translateY(-10px); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">ALVIN-APP</a>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Mastering Laravel 12</h1>
            <p class="lead mb-5">Mulai perjalanan coding kamu dari marketing admin hingga menjadi Fullstack Developer Pro.</p>
            <a href="/belajar" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold shadow">
                <i class="fas fa-rocket me-2"></i> Mulai Belajar Sekarang
            </a>
        </div>
    </div>

    <div class="container mt-n5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card card-custom shadow-sm p-4">
                    <i class="fas fa-code fa-3x text-primary mb-3"></i>
                    <h4>Clean Code</h4>
                    <p class="text-muted">Belajar struktur folder Laravel 12 yang rapi.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom shadow-sm p-4">
                    <i class="fas fa-database fa-3x text-success mb-3"></i>
                    <h4>Modern Database</h4>
                    <p class="text-muted">Integrasi SQLite dan MySQL dengan mudah.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom shadow-sm p-4">
                    <i class="fas fa-mobile-alt fa-3x text-warning mb-3"></i>
                    <h4>API Ready</h4>
                    <p class="text-muted">Siap dihubungkan dengan project Flutter kamu.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>