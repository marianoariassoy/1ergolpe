<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IML Tenis</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@2.51.2/dist/full.css" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2/dist/tailwind.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="./css/style.css">

  <link rel="icon" type="image/x-icon" href="./assets/favicon.png">

</head>

<body class="web-grid">

  <?php require_once './includes/header.php'; ?>

  <main class="flex items-center">
    <div class="container mx-auto px-5 mb-12 mt-6">
      <div class="flex justify-center">
        <div class="max-w-4xl text-center">
          <?php
          echo '<h1 class="text-8xl font-bold mb-6">Error 🥲</h1>';
          echo '<p class="text-3xl mb-6">La página que estas buscando no se econtró.</p>';
          ?>
          </p>
        </div>
      </div>
    </div>
  </main>

  <?php require_once './includes/footer.php'; ?>

</body>

</html>