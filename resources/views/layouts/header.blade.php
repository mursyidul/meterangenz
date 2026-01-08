<!DOCTYPE html>
<html lang="en" data-menu-color="dark">

<script>
    console.log("Cek token dashboard =", localStorage.getItem("token"));

    if (!localStorage.getItem("token")) {
        console.log("Token kosong, redirect ke login...");
        window.location.href = "/login";
    }
</script>
<head>
    <?php
    $title = "Dashboard";?>
    <meta charset="utf-8" />
    <title><?php isset($title) ? print $title : ''; ?> | Velonic - Bootstrap 5 Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully responsive admin theme which can be used to build CRM, CMS,ERP etc." name="description" />
    <meta content="Techzaa" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('template')}}/src/assets/images/favicon.ico">

    <!-- Daterangepicker css -->
    <link rel="stylesheet" href="{{asset('template')}}/src/assets/css/vendor/daterangepicker.css">

    <!-- Vector Map css -->
    <link rel="stylesheet" href="{{asset('template')}}/src/assets/css/vendor/jquery-jvectormap-1.2.2.css">

    <!-- Theme Config Js -->
    <script src="{{asset('template')}}/src/assets/js/config.js"></script>

    <!-- Icons css -->
    <link href="{{asset('template')}}/src/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{asset('template')}}/src/assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />
</head>