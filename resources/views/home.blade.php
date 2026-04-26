<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UREK - Étudiants Kaolackois</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f7fa;
            color: #333;
        }
        
        /* Header comme clubtdsi.sn */
        .header {
            background: #2c5aa0;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }
        
        .nav a:hover {
            text-decoration: underline;
        }
        
        /* Hero section comme clubtdsi.sn */
        .hero {
            background: linear-gradient(rgba(44,90,160,0.9), rgba(44,90,160,0.8));
            color: white;
            text-align: center;
            padding: 4rem 1rem;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        /* Contenu */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .section {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .btn {
            display: inline-block;
            background: #e63946;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 1rem;
        }
        
        .btn:hover {
            background: #c1121f;
        }
        
        /* Footer */
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <!-- Header comme TDSI -->
    <header class="header">
        <div class="logo">UREK</div>
        <nav class="nav">
            <a href="/">Accueil</a>
            <a href="/bureau">Bureau</a>
            <a href="/bibliotheque">Bibliothèque</a>
            <a href="/contact">Contact</a>
        </nav>
    </header>
    
    <!-- Hero Section comme TDSI -->
    <section class="hero">
        <h1>Amicale Régionale des Étudiants Kaolackois</h1>
        <p>Solidarité • Entraide • Réussite</p>
        <a href="{{ route('login') }}" class="btn">S'inscrire comme étudiant</a>
    </section>
    
    <!-- Contenu principal -->
    <div class="container">
        <section class="section">
            <h2>À propos de l'UREK</h2>
            <p>L'Union Régionale des Étudiants Kaolackois (UREK) est une communauté dynamique fondée par et pour les étudiants originaires de la région de Kaolack.</p>
        </section>
        
        <section class="section">
            <h2>Nos Objectifs</h2>
            <ul>
                <li>Faciliter l'intégration des nouveaux étudiants</li>
                <li>Partager des ressources académiques</li>
                <li>Aider à la recherche de logement</li>
                <li>Créer un réseau solidaire</li>
            </ul>
        </section>
        
        <section class="section">
            <h2>Nos Activités</h2>
            <p>Journées d'intégration, collecte de documents, forum logement, iftars solidaires...</p>
            <a href="/activites" class="btn">Voir toutes nos activités</a>
        </section>
    </div>
    
    <!-- Footer comme TDSI -->
    <footer>
        <p>&copy; 2024 UREK - Amicale Régionale des Étudiants Kaolackois</p>
        <p>Contact : contact@urek.sn | Tél: +221 77 123 45 67</p>
    </footer>
</body>
</html>