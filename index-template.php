<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> marketPlace --  Solde </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- header -->
     <header>
        <h1> Solde</h1>
    
        <nav>
            <a href="#Accueil">Accueil</a>
            <a href="#Articles">Articles</a>
            <a href="#Vendre">Vendre</a>
            <a href="#Panier">Panier 🛒</a>
        </nav>
    </header>

<!-- acceuil -->
 <section id="Accueil"class="hero">
<div class="hero-content">
    <h2>Bienvenue sur <span class="span">SOLDE</span> </h2>
    <p>Achetez ou vendez vos articles à petit prix. 
        Donnez une deuxième chance aux produits qui restent en stock.</p>
       <a href="#Articles">🛍️ Je veux acheter</a>
        <a href="#Vendre"> 💰 Je veux vendre </a>
</div>
 </section>

 <!-- article -->
 
<section id="Articles">
    <h3>Les Articles</h3>

    <div class="produits">

        <?php foreach ($project as $pro): ?>

            <div class="produit">

                <img src="<?= htmlspecialchars($pro['image']) ?>" alt="Produit">

                <h4><?= htmlspecialchars($pro["titre"]) ?></h4>

                <p><?= htmlspecialchars($pro["Description"]) ?></p>

                <p><?= htmlspecialchars($pro["prix"]) ?></p>

                <label>Quantité</label>
                <input type="number" min="1" value="1">

                <a href="#">Ajouter au panier</a>

            </div>

        <?php endforeach; ?>

    </div>
</section>


</body>
</html>
