<?php
session_start();

// 1. Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "mabibliotheque");
if ($conn->connect_error) die("Erreur de connexion à la base : " . $conn->connect_error);

// 3. Déconnexion si le bouton est cliqué
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// 4. Récupération des infos de l'utilisateur
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// 5. Récupération des inscriptions avec la JOINTURE (JOIN)
// On récupère le titre, la date et le lieu depuis 'events' en passant par 'registrations'
/*$sql_inscriptions = "SELECT e.title, e.date, e.location 
                     FROM events e
                     JOIN registrations r ON e.id = r.event_id 
                     WHERE r.user_id = ?";

$stmt_ins = $conn->prepare($sql_inscriptions);
$stmt_ins->bind_param("i", $user_id);
$stmt_ins->execute();
$inscriptions = $stmt_ins->get_result();*/
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Bibliothèque | Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root { 
            --primary-color: #5377dc; 
        }

        .bg-custom { 
            background-color: var(--primary-color) ; 
        }

        .hero-section { 
            padding: 60px 0; 
            background: #f8f9fa; 
        }

        .img-zoom img { 
            transition: transform .3s; 
            border-radius: 8px; 
        }

        .img-zoom:hover img { 
            transform: scale(1.05); 
        }

        .mini-card { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
            text-align: center;
            transition: 0.3s; 
            height: 100%; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }

        .mini-card:hover { 
            transform: translateY(-5px); 
        }

        .mini-card a { 
            text-decoration: none; 
            font-weight: bold; 
            color: var(--primary-color); 
        }

        .stat-box { 
            text-align: center; 
            padding: 20px; 
        }

        .service-card {
            background: #ffffff;
            border-radius: 15px;
            border: none;
            transition: all 0.4s ease; 
            cursor: default;
        }

        .service-card:hover {
            transform: translateY(-10px); 
            box-shadow: 0 15px 30px rgba(83, 119, 220, 0.2) !important; 
        }

        .icon-box {
            font-size: 3rem;
            background: #f0f3ff;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto;
        }

        .profile-circle {
            background: linear-gradient(135deg, #5377dc, #425ab3);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-transform: uppercase;
        }

        .rounded-pill {
            transition: all 0.3s ease;
        }

        .rounded-pill:hover {
            background-color: #f0f3ff ;
        }

    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Ma Bibliothèque</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="profile.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="book.php">Livres</a></li>
                    
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="register.html">Inscription</a></li>
                        <li class="nav-item"><a class="nav-link fw-bold border border-light rounded px-2" href="login.html">Connexion</a></li>
                    <?php endif; ?>
                </ul>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-1 shadow-sm ms-lg-3">
                        <div class="profile-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-2" 
                            style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.9rem;">
                            <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                        </div>
                        <span class="text-dark fw-semibold" style="font-size: 0.9rem;">
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>
                        <a href="logout.php" class="ms-3 text-danger text-decoration-none fw-bold" title="Déconnexion">✕</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <h1 class="display-5 fw-bold mb-4">Bienvenue sur le site de la Bibliothèque</h1>
                        <p class="lead">Entrez dans un espace dédié au savoir, à la découverte et à l’imagination. Que vous soyez passionné de lecture, étudiant ou chercheur, notre bibliothèque vous accompagne.</p>
                        <a href="#catalogue" class="btn btn-primary btn-lg mt-3 bg-custom border-0">Explorer le catalogue</a>
                    </div>
                    <div class="col-md-6 mt-4 mt-md-0">
                        <div class="img-zoom shadow-lg">
                            <img src="images/fond_entête_index.jpg" class="img-fluid w-100" alt="Intérieur de la bibliothèque">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="container my-5">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3"><div class="mini-card"><a href="#a-propos">En savoir plus</a></div></div>
                <div class="col-6 col-md-3"><div class="mini-card"><a href="#catalogue">Catalogue</a></div></div>
                <div class="col-6 col-md-3"><div class="mini-card"><a href="#chiffre">Statistiques</a></div></div>
                <div class="col-6 col-md-3"><div class="mini-card"><a href="#services">Évènements</a></div></div>
            </div>
        </div>

        <section class="py-5 bg-white" id="a-propos">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="text-center mb-4 border-bottom pb-2">Notre Histoire</h2>
                        <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                            La bibliothèque vit le jour grâce à <strong>Jonathan Bruce</strong>... <br>
                            <em>La bibliothèque vit le jour à une époque où l'accès au savoir était encore perçu comme un privilège réservé à quelques-uns. Jonathan Bruce, passionné de lecture depuis son plus jeune âge, avait grandi entouré de livres utilisés, transmis de génération en génération. Pour lui, chaque ouvrage était une porte ouverte vers un autre monde, une autre manière de penser, de comprendre et d'imaginer. Très tôt, il se fit la promesse de créer un lieu où le savoir serait accessible à tous, sans distinction d'âge, d'origine ou de condition sociale. Après de longues années d'études, de recherches et d'échanges avec des enseignants, des écrivains et des étudiants, Jonathan Bruce constate un manque de criant d'espaces dédiés à la lecture et à la réflexion collective. Les bibliothèques existaient, certes, mais elles étaient souvent perçues comme froides, silencieuses à l'excès, voire intimidantes. Il rêvait d'un lieu différent : une bibliothèque vivante, accueillante, où l'on serait autant pour apprendre que pour partager. C'est ainsi que germe l'idée de fonder une bibliothèque moderne, ouverte sur le monde et tournée vers l'avenir. La création de la bibliothèque ne fut pas sans obstacles. Les débuts furent modestes : quelques étagères, une collection limitée de livres, et beaucoup de détermination. Jonathan Bruce consacre une grande partie de son temps à rassembler des ouvrages, parfois offerts par des particuliers, parfois sauvés de l'oubli. Chaque livre avait son histoire, et il tenait à ce que chacun trouve sa place. Peu à peu, la bibliothèque s'enrichit de romans, d'essais, de manuels scientifiques et de ressources éducatives, reflétant la diversité des savoirs humains. Avec le temps, la bibliothèque est devenue un véritable lieu de rencontre. Étudiants, chercheurs, enfants et simples curieux s'y retrouvaient pour lire, échanger et apprendre. Des activités culturelles, des ateliers de lecture et des conférences y furent organisés, donnant vie à l'espace imaginé par Jonathan Bruce. Fidèle à sa vision, il intégra également des ressources numériques afin de permettre à chacun d'accéder au savoir, même à distance. Aujourd'hui, la bibliothèque fondée par Jonathan Bruce incarne bien plus qu'un simple lieu de lecture. Elle est le symbole d'un engagement profond en faveur de l'éducation, du partage et de la transmission des connaissances. Elle rappelle que le savoir n'est pas destiné à rester enfermé, mais à circuler, à inspirer et à éclairer les générations présentes et futures.</em>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="catalogue" class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-5">Catalogue par Catégories</h2>
                <div class="row g-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0 img-zoom">
                            <img src="images/science_fiction.jpg" class="card-img-top" alt="SF">
                            <div class="card-body text-center">
                                <h5 class="card-title">Science-Fiction</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0 img-zoom">
                            <img src="images/encyclopedie.jpg" class="card-img-top" alt="Encyclopédie">
                            <div class="card-body text-center">
                                <h5 class="card-title">Encyclopédie</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0 img-zoom">
                            <img src="images/romance.jpg" class="card-img-top" alt="Romance">
                            <div class="card-body text-center">
                                <h5 class="card-title">Romance</h5>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </section>

        <section id="chiffre" class="py-5 bg-custom text-white">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3 stat-box">
                        <h3 class="display-4 fw-bold counter" data-target="500">0</h3>
                        <p class="text-uppercase">Membres (k)</p>
                    </div>
                    <div class="col-md-3 stat-box">
                        <h3 class="display-4 fw-bold counter" data-target="10000">0</h3>
                        <p class="text-uppercase">Livres (k)</p>
                    </div>
                    <div class="col-md-3 stat-box">
                        <h3 class="display-4 fw-bold counter" data-target="100">0</h3>
                        <p class="text-uppercase">Évènements / an</p>
                    </div>
                    <div class="col-md-3 stat-box">
                        <h3 class="display-4 fw-bold counter" data-target="30">0</h3>
                        <p class="text-uppercase">Animateurs</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-5 fw-bold">Nos Services Exclusivement pour Vous</h2>
                <div class="row g-4"> 
                    <div class="col-md-4">
                        <div class="service-card shadow-sm p-4 h-100 text-center">
                            <div class="icon-box mb-3">📚</div>
                            <h5 class="fw-bold">Documentation Riche</h5>
                            <p class="text-muted">Accédez à des milliers d'ouvrages, des archives rares et une base de données numérique illimitée.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card shadow-sm p-4 h-100 text-center">
                            <div class="icon-box mb-3">📅</div>
                            <h5 class="fw-bold">Évènements Mensuels</h5>
                            <p class="text-muted">Conférences, ateliers d'écriture et rencontres avec des auteurs célèbres chaque mois.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card shadow-sm p-4 h-100 text-center">
                            <div class="icon-box mb-3">☕</div>
                            <h5 class="fw-bold">Restaurant & Café</h5>
                            <p class="text-muted">Un espace gastronomique pour savourer un café ou un repas chaud sans quitter vos lectures.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card shadow-sm p-4 h-100 text-center border-primary border-top">
                            <div class="icon-box mb-3">🧸</div>
                            <h5 class="fw-bold">Coin Enfant avec Surveillant</h5>
                            <p class="text-muted">Confiez vos enfants à nos animateurs certifiés dans un espace ludique et sécurisé pendant que vous étudiez.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card shadow-sm p-4 h-100 text-center border-primary border-top">
                            <div class="icon-box mb-3">🎮</div>
                            <h5 class="fw-bold">Espace Jeux & Détente</h5>
                            <p class="text-muted">Des jeux de société aux consoles de dernière génération pour une pause bien méritée.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 text-center bg-dark text-light mt-5">
        <p>&copy; 2024 Ma Bibliothèque - Jonathan Bruce</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>