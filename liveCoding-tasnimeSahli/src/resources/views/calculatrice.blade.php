<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex-item-center justify-center">
   <div class="bg-white p-8 rounded-xl shadow-lg" >
    <h1 class="text-2xl font-bold text-center mb-6">Calculatrice</h1>
    <p>X= {{$x}}</p>
    <p>Y= {{$y}}</p>
   </div>
   <p>Resultat : {{$resultat}}</p>
</body>
</html>