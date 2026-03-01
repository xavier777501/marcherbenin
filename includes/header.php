<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Promotion des Marchés du Bénin'; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Style personnalisé -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<header class="main-header text-center py-4 bg-dark text-white mb-5">
    <div class="container">
        <h1><?php echo isset($headerTitle) ? $headerTitle : 'Marchés du Bénin'; ?></h1>
        <p class="lead mb-0"><?php echo isset($headerSubtitle) ? $headerSubtitle : 'Infrastructures Modernes et Développement Durable'; ?></p>
    </div>
</header>

<main class="flex-shrink-0">
