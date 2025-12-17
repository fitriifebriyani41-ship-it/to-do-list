<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Task</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8d7da, #cfe9dc);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        background: #ffffff;
        padding: 40px 32px;
        border-radius: 18px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }

    h2 {
        text-align: center;
        margin-bottom: 10px;
        color: #6fa8a1;
        font-weight: 600;
    }

    .subtitle {
        text-align: center;
        font-size: 14px;
        color: #999;
        margin-bottom: 25px;
    }

    .alert-error {
        background: #f8d7da;
        color: #842029;
        padding: 14px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .alert-error ul { padding-left: 18px; }

    form input[type="text"] {
        width: 100%;
        padding: 13px 14px;
        margin-bottom: 18px;
        border: 1px solid #e6e6e6;
        border-radius: 10px;
        font-size: 15px;
        background: #fdfefe;
        transition: all 0.3s ease;
    }

    form input:focus {
        outline: none;
        border-color: #6fa8a1;
        box-shadow: 0 0 0 3px rgba(111,168,161,0.15);
    }

    label {
        display: flex;
        align-items: center;
        font-size: 14px;
        margin-bottom: 20px;
        cursor: pointer;
    }

    input[type="checkbox"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        accent-color: #6fa8a1;
        cursor: pointer;
    }

    button {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #e89cae, #6fa8a1);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .bottom-link {
        margin-top: 24px;
        text-align: center;
        font-size: 14px;
        color: #666;
    }

    .bottom-link a {
        color: #6fa8a1;
        text-decoration: none;
        font-weight: 600;
    }

    .bottom-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Task ✏️</h2>
    <div class="subtitle">Perbarui task Anda dengan mudah</div>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $task->title }}" placeholder="Judul Task" required>

        <label>
            <input type="checkbox" name="is_done" {{ $task->is_done ? 'checked' : '' }}> Done
        </label>

        <button type="submit">Update Task</button>
    </form>

    <div class="bottom-link">
        <a href="/todolists/{{ $task->todolist_id }}">← Kembali ke list</a>
    </div>
</div>

</body>
</html>
