<!DOCTYPE html>
<html>
<head>
    <title>Test Animations.js</title>
</head>
<body>
    <h1>Test d'accès à animations.js</h1>
    
    <h2>Test du chemin relatif:</h2>
    <script src="assets/js/animations.js"></script>
    <p id="test1">Chargement en cours...</p>
    
    <h2>Test du chemin absolu:</h2>
    <script src="/nectar-inspired/public/assets/js/animations.js"></script>
    <p id="test2">Chargement en cours...</p>
    
    <h2>Test BASE_URL:</h2>
    <script>
        // Simuler BASE_URL
        var BASE_URL = '/nectar-inspired/public/';
        document.write('<script src="' + BASE_URL + 'assets/js/animations.js"><\/script>');
    </script>
    <p id="test3">Chargement en cours...</p>
    
    <script>
        // Vérifier si animations.js est chargé
        setTimeout(function() {
            if (typeof AnimationUtils !== 'undefined') {
                document.getElementById('test1').innerHTML = '✅ animations.js chargé avec succès!';
                document.getElementById('test1').style.color = 'green';
                document.getElementById('test2').innerHTML = '✅ animations.js chargé avec succès!';
                document.getElementById('test2').style.color = 'green';
                document.getElementById('test3').innerHTML = '✅ animations.js chargé avec succès!';
                document.getElementById('test3').style.color = 'green';
                
                // Tester une animation
                AnimationUtils.fadeIn(document.body, 1);
            } else {
                document.getElementById('test1').innerHTML = '❌ Erreur de chargement';
                document.getElementById('test1').style.color = 'red';
                document.getElementById('test2').innerHTML = '❌ Erreur de chargement';
                document.getElementById('test2').style.color = 'red';
                document.getElementById('test3').innerHTML = '❌ Erreur de chargement';
                document.getElementById('test3').style.color = 'red';
            }
        }, 1000);
    </script>
    
    <h2>Structure des fichiers:</h2>
    <pre>
    nectar-inspired/
    ├── public/
    │   ├── assets/
    │   │   └── js/
    │   │       └── animations.js (18,391 bytes)
    │   └── includes/
    │       └── footer.php
    </pre>
    
    <h2>URLs testées:</h2>
    <ul>
        <li><a href="assets/js/animations.js" target="_blank">assets/js/animations.js</a></li>
        <li><a href="/nectar-inspired/public/assets/js/animations.js" target="_blank">/nectar-inspired/public/assets/js/animations.js</a></li>
    </ul>
</body>
</html>
