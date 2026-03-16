<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Refusé - Flora</title>
    <link rel="stylesheet" href="../../style.css">
    <style>
        body {
            background: #fcf8f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            text-align: center;
        }
        .error-container {
            background: #fff;
            padding: 60px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.05);
            max-width: 500px;
        }
        .error-code {
            font-family: 'Cormorant Garamond', serif;
            font-size: 8rem;
            color: #d4a373;
            line-height: 1;
            margin-bottom: 20px;
        }
        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: #1a1a1a;
            color: #fff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">403</div>
        <h1>Accès Refusé</h1>
        <p>Désolé, vous n'avez pas les autorisations nécessaires pour accéder à cette ressource. Cette action est réservée au propriétaire ou à l'administrateur.</p>
        <a href="../index.php" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html>
