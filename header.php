<?php
if (!isset($_SESSION)) session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookingLab</title>

    <!-- Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;              /* <--- WAJIB AGAR TIDAK TERPOTONG */
            font-family: 'Inter', sans-serif;
            background: #f4f6fc;
        }

        h2 {
            margin-top: 0;
            font-size: 26px;
            font-weight: 700;
        }
    </style>
</head>
<body>
