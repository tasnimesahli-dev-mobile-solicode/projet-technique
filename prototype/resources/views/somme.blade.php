
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul Somme</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg">

        <h1 class="text-2xl font-bold mb-6">
            Calcul de la somme
        </h1>

        <p>Valeur de x : {{ $x }}</p>

        <p>Valeur de y : {{ $y }}</p>

        <p class="text-xl font-bold text-blue-600 mt-4">
            Résultat : {{ $somme }}
        </p>

    </div>

</body>
</html>
