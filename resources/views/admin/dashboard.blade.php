<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #ecf0f1;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .sidebar .active {
            background: #1abc9c;
        }

        .header {
            margin-left: 220px;
            padding: 15px;
            background: #fff;
            border-bottom: 1px solid #ddd;
            font-size: 18px;
            font-weight: bold;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card h3 {
            margin: 0 0 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        /* Dropdown container */
.dropdown {
    position: relative;
}

/* Hidden dropdown box */
.dropdown-content {
    display: none;
    background: #34495e;
    padding-left: 15px;
}

.dropdown-content a {
    font-size: 14px;
    padding: 10px 20px;
    color: #ecf0f1;
}

.dropdown-content a:hover {
    background: #3d566e;
}

    </style>

</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">

    <a href="#" class="active">Dashboard</a>

    <div class="dropdown">
        <a href="#" onclick="toggleMenu('servicesMenu')">Services ▾</a>
        <div id="servicesMenu" class="dropdown-content">
            <a href="{{ route('services.create') }}">Add Service</a>
           
            <a href="{{ url('/services') }}">View Service</a>
        </div>
    </div>

    <div class="dropdown">
        <a href="#" onclick="toggleMenu('blogsMenu')">Blogs ▾</a>
        <div id="blogsMenu" class="dropdown-content">
            <a href="{{ route('blog.create') }}">Add Blog</a>
            <a href="{{ url('/blog') }}">View Blog</a>
     
        </div>
    </div>

    <div class="dropdown">
        <a href="#" onclick="toggleMenu('clientsMenu')">Clients ▾</a>
        <div id="clientsMenu" class="dropdown-content">
            <a href="{{ route('client.create') }}">Add Client</a>
            <a href="{{ url('/client') }}">Edit Client</a>
          
        </div>
    </div>

   
</div>


    {{-- Header --}}
    <div class="header">
        Admin Dashboard
    </div>

   <div class="content">
    @yield('content')
</div>

</body>
</html>
<script>
function toggleMenu(menuId) {
    var menu = document.getElementById(menuId);

    // Hide all dropdowns first
    document.querySelectorAll(".dropdown-content").forEach(function(el) {
        if (el !== menu) el.style.display = "none";
    });

    // Toggle selected dropdown
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
</script>
