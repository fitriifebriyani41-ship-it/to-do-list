@extends('layout')

@section('content')
<div style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">

    <div style="text-align:right; margin-bottom:20px;">
        <a href="/todolists/create" 
           style="background: linear-gradient(135deg, #e89cae, #6fa8a1); color:white; padding:10px 15px; border-radius:12px; text-decoration:none; font-weight:600; transition: transform 0.2s, box-shadow 0.2s;">
            + List Baru
        </a>
    </div>

    <ul style="list-style:none; padding:0; display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap:15px;">
        @foreach($todolists as $list)
        <li style="background:#fff; padding:20px; border-radius:15px; box-shadow:0 10px 20px rgba(0,0,0,0.08); display:flex; flex-direction:column; justify-content:space-between; transition: transform 0.2s, box-shadow 0.2s;">
            <span style="font-weight:600; color:#6fa8a1; font-size:16px; margin-bottom:15px;">{{ $list->title }}</span>
            
            <div style="display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap;">
                <a href="/todolists/{{ $list->id }}" 
                   style="color:#6fa8a1; text-decoration:none; font-weight:600;">Detail</a>
                <a href="/todolists/{{ $list->id }}/edit" 
                   style="color:#6fa8a1; text-decoration:none; font-weight:600;">Edit</a>

                <form method="POST" action="/todolists/{{ $list->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                        style="background:#f8b7b5; color:white; border:none; padding:6px 12px; border-radius:10px; cursor:pointer; font-weight:600; transition: transform 0.2s, box-shadow 0.2s;">
                        Hapus
                    </button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>

    @if($todolists->isEmpty())
        <p style="text-align:center; color:#6fa8a1; margin-top:30px; font-weight:600;">Belum ada list todolist</p>
    @endif
</div>

<style>
a:hover {
    transform: translateY(-2px);
}
button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.12);
}
li:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}
</style>
@endsection
