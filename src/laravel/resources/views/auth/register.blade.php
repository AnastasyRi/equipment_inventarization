@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 50px auto;">
    <h2>Регистрация</h2>
    <form method="POST" action="/register">
        @csrf
        <div class="form-group">
            <label>Имя:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Пароль:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Подтверждение пароля:</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div class="form-group">
            <label>Роль:</label>
            <select name="role">
                <option value="worker">Сотрудник (проверка оборудования)</option>
                <option value="admin">Администратор (заполнение списков)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">Зарегистрироваться</button>
    </form>
    <div style="margin-top: 15px; text-align: center;">
        <a href="/login">Уже есть аккаунт? Войти</a>
    </div>
</div>
@endsection
