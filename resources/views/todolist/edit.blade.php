@extends('layout')

@section('content')
<div style="max-width: 600px; margin:40px auto; padding:30px; background:#ffffff; border-radius:18px; box-shadow:0 20px 40px rgba(0,0,0,0.08); animation:fadeIn 0.5s ease;">
    <h3 style="color:#6fa8a1; margin-bottom:10px;">Edit Todolist ✏️</h3>
    <div style="font-size:14px; color:#999; margin-bottom:25px;">Perbarui judul todolist Anda dengan mudah</div>

    @if($errors->any())
        <div style="background:#f8d7da; color:#842029; padding:14px; border-radius:12px; margin-bottom:18px; font-size:14px;">
            <ul style="padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/todolists/{{ $todolist->id }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $todolist->title }}" 
            style="width:100%; padding:13px 14px; border-radius:10px; border:1px solid #e6e6e6; margin-bottom:18px; font-size:15px; transition:all 0.3s ease;" 
            required>
        <button type="submit" 
            style="width:100%; padding:13px; background:linear-gradient(135deg, #e89cae, #6fa8a1); color:white; border:none; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:transform 0.2s ease, box-shadow 0.2s ease;">
            Simpan
        </button>
    </form>

    <div style="margin-top:24px; text-align:center; font-size:14px; color:#666;">
        <a href="/todolists" style="color:#6fa8a1; font-weight:600;">← Kembali ke list</a>
    </div>
</div>

<style>
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
}
input:focus {
    outline: none;
    border-color: #6fa8a1;
    box-shadow: 0 0 0 3px rgba(111,168,161,0.15);
}
button:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>
@endsection
