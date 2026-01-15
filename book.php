<?php
session_start();

// 1. Vérification de la session (Sécurité 3iL)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// 2. Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "mabibliotheque");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// 3. Récupération des livres (Tous les livres par défaut)
$sql = "SELECT * FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - Ma Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { 
            --primary-color: #5377dc; 
        }

        .bg-custom { 
            background-color: var(--primary-color);
         }

        .search-hero 
        {
            background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)), url('images/fond_entête_index.jpg');
            background-size: cover; 
            background-position: center;
            padding: 60px 0; color: white; 
            border-radius: 15px; 
            margin-bottom: 40px;
        }

        .book-card {
            transition: transform .3s, box-shadow .3s;
            border-radius: 15px; 
            overflow: hidden; 
            height: 100%; 
            background: white;
        }

        .book-card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 10px 20px rgba(0,0,0,.15); 
        }

        .book-card img { 
            height: 300px; 
            object-fit: cover; 
        }

        .profile-circle { 
            background: linear-gradient(135deg, #5377dc, #425ab3); 
            text-transform: uppercase; 
        }


    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Ma Bibliothèque</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="profile.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link active" href="book.php">Livres</a></li>
                </ul>
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-1 shadow-sm ms-lg-3">
                    <div class="profile-circle text-white d-flex align-items-center justify-content-center fw-bold me-2" 
                         style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.9rem;">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <span class="text-dark fw-semibold" style="font-size: 0.9rem;">
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a href="logout.php" class="ms-3 text-danger text-decoration-none fw-bold">Deconnecter</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="search-hero text-center shadow">
            <h1 class="fw-bold mb-4">Trouvez votre prochaine lecture</h1>
            <div class="mx-auto" style="max-width: 600px;">
                <input type="text" id="search" class="form-control form-control-lg rounded-pill" placeholder="Rechercher un titre, un auteur...">
            </div>
        </div>

        <h2 class="text-center fw-bold mb-5">NOTRE CATALOGUE</h2>

        <div class="row g-4" id="bookList">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col-md-3 book-item">
                        <div class="book-card shadow-sm border-0">
                            <?php if(isset($row['category'])): ?>
                                <div class="badge bg-danger position-absolute m-2">
                                    <?php echo htmlspecialchars($row['category']); ?>
                                </div>
                            <?php endif; ?>

                            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" class="w-100" alt="Livre">
                            
                            <div class="p-3">
                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars($row['author']); ?></p>
                                
                                <?php 
                                $is_available = isset($row['available']) ? $row['available'] : true; 
                                
                                if($is_available): ?>
                                    <span class="badge bg-success-subtle text-success border border-success mb-3">Disponible</span>
                                    <button class="btn btn-warning w-100 fw-bold rounded-pill">Emprunter</button>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary mb-3">Indisponible</span>
                                    <button class="btn btn-light w-100 fw-bold rounded-pill" disabled>Indisponible</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
            <div class="col-12 text-center">Aucun livre trouvé dans la base de données.</div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="py-4 text-center bg-dark text-light mt-5">
        <p>&copy; 2024 Ma Bibliothèque - Jonathan Bruce</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#search").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".book-item").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>
</html>