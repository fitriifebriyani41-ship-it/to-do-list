@extends('layout')

@section('content')
<div style="max-width: 800px; margin: 40px auto; padding: 0 15px;">

    <h3 style="color:#6fa8a1; margin-bottom:25px; text-align:center; font-size:24px;">
        {{ $todolist->title }} 📋
    </h3>

    {{-- Form tambah task --}}
    <form method="POST" action="/todolists/{{ $todolist->id }}/tasks" 
          style="display:flex; margin-bottom:25px; gap:5px; flex-wrap:wrap;">
        @csrf
        <input name="title" placeholder="Task baru" 
               style="flex:1; padding:12px; border:1px solid #e0e0e0; border-radius:12px; font-size:16px; transition: all 0.3s;">
        <button type="submit" 
                style="background:linear-gradient(135deg, #e89cae, #6fa8a1); color:white; border:none; padding:12px 20px; border-radius:12px; font-weight:600; cursor:pointer; transition: all 0.2s;">
            Tambah
        </button>
    </form>

    {{-- List tasks --}}
    <ul style="list-style:none; padding:0; display:grid; gap:15px;">
        @foreach($todolist->tasks as $task)
        <li style="background:#ffffff; padding:14px 18px; border-radius:15px; box-shadow:0 10px 20px rgba(0,0,0,0.06); display:flex; justify-content:space-between; align-items:center; transition: transform 0.2s, box-shadow 0.2s;">
            
            <div style="display:flex; align-items:center; gap:12px;">
                {{-- Toggle is_done --}}
                <form method="POST" action="/tasks/{{ $task->id }}/toggle" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" 
                            style="border:none; background:none; font-size:20px; cursor:pointer;">
                        {{ $task->is_done ? '✔' : '○' }}
                    </button>
                </form>

                <span style="text-decoration: {{ $task->is_done ? 'line-through' : 'none' }}; 
                             color: {{ $task->is_done ? '#7d6b7d' : '#6fa8a1' }};
                             font-size:16px;">
                    {{ $task->title }}
                </span>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="/tasks/{{ $task->id }}/edit" style="color:#6fa8a1; font-weight:600; text-decoration:none;">Edit</a>

                <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            style="background:#f8b7b5; color:white; border:none; padding:6px 12px; border-radius:10px; cursor:pointer; font-weight:600;">
                        Hapus
                    </button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>

    {{-- Kembali --}}
    <div style="margin-top:30px; text-align:center;">
        <a href="/todolists" style="color:#6fa8a1; text-decoration:none; font-weight:600;">← Kembali</a>
    </div>
</div>

<style>
li:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}
button:hover, a:hover {
    transform: translateY(-2px);
}
input:focus {
    outline:none;
    border-color:#6fa8a1;
    box-shadow: 0 0 0 3px rgba(111,168,161,0.15);
}
</style>
@endsection
