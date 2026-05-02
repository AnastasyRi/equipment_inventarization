@extends('layouts.app')

@section('content')
<h2>🔧 Шаблоны распознавания (OCR)</h2>

<!-- Форма добавления шаблона -->
<div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
    <h3>➕ Добавить шаблон распознавания</h3>
    <form method="POST" action="/admin/ocr-templates">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <div>
                <label>Название шаблона:</label>
                <input type="text" name="name" required placeholder="Пломба 8 символов">
            </div>
            <div>
                <label>Тип распознавания:</label>
                <select name="type" required>
                    <option value="seal">🔒 Номер пломбы</option>
                    <option value="inventory">🔢 Инвентарный номер</option>
                    <option value="serial">🔖 Серийный номер</option>
                </select>
            </div>
            <div style="grid-column: span 2;">
                <label>Регулярное выражение (шаблон):</label>
                <input type="text" name="pattern" required placeholder='/([A-Z0-9]{8})/i'>
                <small>Пример: /([A-Z0-9]{8})/i — ищет 8 символов из букв и цифр</small>
            </div>
            <div>
                <label>Приоритет (чем выше, тем важнее):</label>
                <input type="number" name="priority" value="0" placeholder="0">
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top: 15px;">💾 Добавить шаблон</button>
    </form>
</div>

<!-- Список шаблонов -->
<h3>📋 Существующие шаблоны</h3>
@if(isset($templates) && count($templates) > 0)
<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Тип</th>
            <th>Название</th>
            <th>Шаблон</th>
            <th>Приоритет</th>
            <th>Активен</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($templates as $template)
        <tr>
            <td>{{ $template->id }}</td>
            <td>
                @switch($template->type)
                    @case('seal') 🔒 Пломба @break
                    @case('inventory') 🔢 Инвентарный @break
                    @case('serial') 🔖 Серийный @break
                @endswitch
            </td>
            <td>{{ $template->name }}</td>
            <td><code>{{ $template->pattern }}</code></td>
            <td>{{ $template->priority }}</td>
            <td>{{ $template->is_active ? '✅ Да' : '❌ Нет' }}</td>
            <td>
                <form method="POST" action="/admin/ocr-templates/{{ $template->id }}" onsubmit="return confirm('Удалить шаблон?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p>Нет шаблонов. Добавьте первый!</p>
@endif

<p style="margin-top: 20px;">
    <a href="/admin/equipment-types" class="btn">← К типам оборудования</a>
</p>
@endsection