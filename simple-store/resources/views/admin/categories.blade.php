<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>

    <style>
        body {
            font-family: Arial;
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

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1f2937;
            color: white;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .edit {
            background: #f59e0b;
            color: white;
        }

        .delete {
            background: #ef4444;
            color: white;
        }

        .add {
            background: #10b981;
            color: white;
            display: inline-block;
            margin-bottom: 10px;
            padding: 8px 12px;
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

    <h1>Categories</h1>

    <a href="/admin/categories/create" class="add">+ Add Category</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>

        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <a href="/admin/categories/edit/{{ $category->id }}" class="btn edit">Edit</a>
                <a href="/admin/categories/delete/{{ $category->id }}" class="btn delete">Delete</a>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>