@extends('layouts.app')

@section('content')
<h2> Типы оборудования</h2>

<!-- Только форма добавления типа оборудования -->
<div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
    <h3>Добавить тип оборудования</h3>
    <form method="POST" action="/admin/equipment-types">
        @csrf
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <div style="flex: 2;">
                <label>Название модели:</label>
                <input type="text" name="naming" required placeholder="Например: HP ProDesk 400 G6">
            </div>
            <div style="flex: 1;">
                <label>Категория:</label>
                <select name="type_name" required>
                    <option value="computer"> Компьютер</option>
                    <option value="monitor">Монитор</option>
                    <option value="printer">Принтер</option>
                    <option value="scanner">Сканер</option>
                </select>
            </div>
            <div style="flex: 0; align-self: flex-end;">
                <button type="submit" class="btn btn-primary"> Добавить</button>
            </div>
        </div>
    </form>
</div>

<!-- Таблица типов оборудования -->
@if(count($types) > 0)
<h3> Список типов оборудования</h3>
<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название модели</th>
            <th>Категория</th>
            <th>Дата добавления</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($types as $type)
        <tr>
            <td>{{ $type->id }}</td>
            <td>{{ $type->naming }}</td>
            <td>
                @switch($type->type_name)
                    @case('computer') 💻 Компьютер @break
                    @case('monitor') 🖥️ Монитор @break
                    @case('printer') 🖨️ Принтер @break
                    @case('scanner') 📠 Сканер @break
                @endswitch
            </td>
            <td>{{ $type->created_at ? $type->created_at->format('d.m.Y') : '-' }}</td>
            <td>
                <form method="POST" action="/admin/equipment-types/{{ $type->id }}" onsubmit="return confirm('Удалить тип?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"> Удалить</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p>Нет типов оборудования. Добавьте первый!</p>
@endif

<p style="margin-top: 20px;">
    <a href="/admin/list-of-equipments" class="btn">→ Перейти к списку оборудования</a>
</p>
@endsection