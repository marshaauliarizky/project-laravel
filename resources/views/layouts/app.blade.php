<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Tax App')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #caf0f8;
            font-family: Arial, sans-serif;
            color: #03045e;
        }

        /* NAVBAR */
        nav {
            background-color: #0077b6;
            padding: 15px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        nav .brand {
            color: white;
            font-size: 1.3em;
            font-weight: bold;
            text-decoration: none;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 10px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 5px;
            transition: background 0.2s;
        }
        nav ul li a:hover,
        nav ul li a.active {
            background-color: #00b4d8;
        }

        /* CONTENT */
        .content {
            padding: 40px;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/dashboard') }}" class="brand">Tax App</a>
    <ul>
        <li>
            <a href="{{ url('/dashboard') }}" 
               class="{{ request()->is('dashboard') ? 'active' : '' }}">
               Dashboard
            </a>
        </li>
        <li>
            <a href="{{ url('/calculate') }}" 
               class="{{ request()->is('calculate') ? 'active' : '' }}">
               Calculator
            </a>
        </li>
        <li>
            <a href="{{ url('/history') }}" 
            class="{{ request()->is('history') ? 'active' : '' }}">
            History
            </a>
        </li>
    </ul>
</nav>

<div class="content">
    @yield('content')
</div>

</body>
</html>