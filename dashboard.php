<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 p-6">
    <div class="bg-white p-6 rounded shadow-lg">
        <h2 class="text-2xl font-bold">Bem-vindo, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p class="mt-4">Você está logado no sistema da Biblioteca.</p>
        <a href="logout.php" class="mt-6 inline-block bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>
</body>
</html>
