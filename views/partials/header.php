<?php
$pageTitle = $pageTitle ?? APP_NAME;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle) ?></title>

    <link rel="stylesheet"
          href="public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet"
          href="public/assets/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">