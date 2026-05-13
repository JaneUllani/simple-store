<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1f2937;
            color: white;
            position: fixed;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #374151;
        }

        .main {
            margin-left: 240px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: inline-block;
            margin: 10px;
            width: 200px;
        }

        .card h3 {
            margin: 0;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="/admin/dashboard">🏠 Dashboard</a>
    <a href="/admin/categories">📦 Categories</a>
    <a href="/admin/products">🛍 Products</a>
    <a href="/admin/orders">📑 Orders</a>
</div>

<div class="main">
    <h1>Dashboard</h1>

    <div class="card">
        <h3>Categories</h3>
        <p>Manage product categories</p>
        <a href="/admin/categories">Go →</a>
    </div>

    <div class="card">
        <h3>Products</h3>
        <p>Manage products</p>
        <a href="/admin/products">Go →</a>
    </div>

    <div class="card">
        <h3>Orders</h3>
        <p>View customer orders</p>
        <a href="/admin/orders">Go →</a>
    </div>

</div>

</body>
</html>