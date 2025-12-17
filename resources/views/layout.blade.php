<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Todolist App</title>
<style>
    * {
        margin:0; padding:0; box-sizing:border-box; 
        font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background:#fce4ec;
        min-height:100vh;
        display:flex;
        flex-direction:column;
    }

    header {
        background:linear-gradient(135deg, #a8d5ba, #f8c5c1); /* Soft Green and Soft Pink gradient */
        color:white;
        padding:20px 30px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
        position:sticky;
        top:0;
        z-index:100;
    }

    header h2 {
        font-size:22px;
    }

    header form button {
        background:white;
        color:#e89cae;
        border:none;
        padding:8px 15px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
        transition:0.3s;
        background:linear-gradient(135deg, #a8d5ba, #f8c5c1); /* Soft Green and Soft Pink gradient */
    }

    header form button:hover {
        background:linear-gradient(135deg, #f8c5c1, #a8d5ba); /* Reversed gradient for hover effect */
    }

    main {
        flex:1;
        width:100%;
        max-width:1200px;
        margin:20px auto;
        padding:20px;
        min-height: calc(100vh - 80px);
    }

    a {
        color:#8e44ad; 
        text-decoration:none; 
        transition:0.3s;
    }

    a:hover {
        text-decoration:underline;
    }

    .card {
        background:#fff;
        border-radius:15px;
        padding:20px;
        margin-bottom:20px;
        box-shadow:0 6px 20px rgba(0,0,0,0.06);
        transition:all 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow:0 12px 25px rgba(0,0,0,0.08);
    }

    button {
        cursor:pointer;
        transition:0.2s;
    }

    button:hover {
        opacity:0.9;
    }

    /* Grid responsive untuk todolist atau tasks */
    .grid {
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
        gap:15px;
    }

    /* Form input & button */
    input[type="text"], input[type="email"], input[type="password"] {
        width:100%;
        padding:12px;
        margin-bottom:15px;
        border:1px solid #dcd3e1;
        border-radius:12px;
        font-size:16px;
        transition:0.3s;
    }

    input:focus {
        border-color:#6fa8a1;
        box-shadow:0 0 0 3px rgba(111,168,161,0.15);
        outline:none;
    }

    .btn {
        background:linear-gradient(135deg, #e89cae, #6fa8a1);
        color:white;
        border:none;
        padding:12px 20px;
        border-radius:12px;
        font-weight:600;
        cursor:pointer;
        transition:all 0.2s;
    }

    .btn:hover {
        transform:translateY(-2px);
    }

    .alert {
        padding:12px 15px;
        border-radius:10px;
        margin-bottom:15px;
    }

    .alert-error { background:#f5b7b1; color:#641e16; }
    .alert-success { background:#d7f0d1; color:#196f3d; }

    /* Bottom text link */
    .bottom-text {
        text-align:center;
        margin-top:20px;
        font-size:14px;
    }

    .bottom-text a {
        font-weight:bold;
    }

</style>
</head>
<body>

<header>
    <h2>TODOLIST APP</h2>
    @auth
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
    @endauth
</header>

<main>
    @yield('content')
</main>

</body>
</html>
