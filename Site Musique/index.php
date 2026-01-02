<?php
require_once 'config.php';

// Récupérer les articles récents
try {
    $stmt = $pdo->query("SELECT a.*, u.nom as auteur_nom, u.prenom as auteur_prenom 
                         FROM articles a 
                         JOIN utilisateurs u ON a.auteur_id = u.id 
                         ORDER BY a.date_creation DESC 
                         LIMIT 5");
    $articles = $stmt->fetchAll();
    
    // Récupérer les catégories
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération des données";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Accueil</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        header { background: #2c3e50; color: white; padding: 1rem 0; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 2rem; }
        nav a { color: white; text-decoration: none; transition: color 0.3s; }
        nav a:hover { color: #3498db; }
        
        .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 0; text-align: center; }
        .hero h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.2rem; opacity: 0.9; }
        
        .content { padding: 3rem 0; }
        .articles-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .article-card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .article-card:hover { transform: translateY(-5px); }
        .article-title { color: #2c3e50; margin-bottom: 0.5rem; text-decoration: none; display: block; font-size: 1.2rem; }
        .article-meta { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 1rem; }
        .article-excerpt { color: #555; line-height: 1.5; }
        
        .categories { background: #f8f9fa; padding: 2rem 0; margin-top: 3rem; }
        .categories-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .category-card { background: white; padding: 1rem; border-radius: 5px; text-align: center; text-decoration: none; color: #2c3e50; transition: background 0.3s; }
        .category-card:hover { background: #3498db; color: white; }
        
        footer { background: #2c3e50; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem; }
        
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #3498db; color: white; text-decoration: none; border-radius: 5px; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        
        .alert { padding: 1rem; margin: 1rem 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo"><?= SITE_NAME ?></div>
                <nav>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="articles.php">Articles</a></li>
                        <li><a href="categories.php">Catégories</a></li>
                        <?php if(estConnecte()): ?>
                            <li><a href="profil.php">Mon Profil</a></li>
                            <?php if(estAdmin()): ?>
                                <li><a href="admin/">Admin</a></li>
                            <?php endif; ?>
                            <li><a href="deconnexion.php">Déconnexion</a></li>
                        <?php else: ?>
                            <li><a href="connexion.php">Connexion</a></li>
                            <li><a href="inscription.php">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Bienvenue sur <?= SITE_NAME ?></h1>
            <p>Découvrez nos derniers articles et actualités</p>
        </div>
    </section>

    <main class="content">
        <div class="container">
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['message'] ?>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($erreur)): ?>
                <div class="alert alert-error">
                    <?= $erreur ?>
                </div>
            <?php endif; ?>

            <h2>Derniers Articles</h2>
            <?php if(!empty($articles)): ?>
                <div class="articles-grid">
                    <?php foreach($articles as $article): ?>
                        <article class="article-card">
                            <a href="article.php?id=<?= $article['id'] ?>" class="article-title">
                                <?= clean($article['titre']) ?>
                            </a>
                            <div class="article-meta">
                                Par <?= clean($article['auteur_prenom']) ?> <?= clean($article['auteur_nom']) ?> 
                                le <?= date('d/m/Y', strtotime($article['date_creation'])) ?>
                            </div>
                            <div class="article-excerpt">
                                <?= substr(strip_tags($article['contenu']), 0, 150) ?>...
                            </div>
                            <a href="article.php?id=<?= $article['id'] ?>" class="btn">Lire la suite</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucun article publié pour le moment.</p>
            <?php endif; ?>
        </div>
    </main>

    <section class="categories">
        <div class="container">
            <h2>Catégories</h2>
            <?php if(!empty($categories)): ?>
                <div class="categories-grid">
                    <?php foreach($categories as $categorie): ?>
                        <a href="categorie.php?id=<?= $categorie['id'] ?>" class="category-card">
                            <?= clean($categorie['nom']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
