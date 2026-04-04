@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 50px auto;">
    <h2>Вход в систему</h2>
    <form method="POST" action="/login">
        @csrf
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Пароль:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">Войти</button>
    </form>
    <div style="margin-top: 15px; text-align: center;">
        <a href="/register">Нет аккаунта? Зарегистрироваться</a>
    </div>
</div>
@endsection
