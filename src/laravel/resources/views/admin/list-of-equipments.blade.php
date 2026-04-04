@extends('layouts.app')

@section('content')
<h2>Список оборудования</h2>

<!-- Форма добавления -->
<div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
    <h3>Добавить оборудование</h3>
    <form method="POST" action="/admin/list-of-equipments">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
            <div>
                <label>Тип оборудования:</label>
                <select name="type_id" required>
                    <option value="">Выберите тип</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}">{{ $type->naming }} ({{ $type->type_name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Инвентарный номер:</label>
                <input type="text" name="inventory_number" required placeholder="INV-XXX">
            </div>
            <div>
                <label>Номер пломбы:</label>
                <input type="text" name="plomb_number" placeholder="PL-XXX">
            </div>
            <div>
                <label>Серийный номер:</label>
                <input type="text" name="serial_number" placeholder="SN-XXX">
            </div>
            <div>
                <label>Кабинет:</label>
                <input type="text" name="cabinet" placeholder="Номер кабинета">
            </div>
            <div>
                <label>Комментарий:</label>
                <input type="text" name="comment" placeholder="Примечание">
            </div>
        </div>
        <div style="margin-top: 15px;">
            <button type="submit" class="btn btn-primary">Добавить оборудование</button>
        </div>
    </form>
</div>

<!-- Таблица оборудования -->
@if(count($equipments) > 0)
<table style="font-size: 14px;">
    <thead>
        <tr>
            <th>Инв. номер</th>
            <th>Тип</th>
            <th>Модель</th>
            <th>Пломба</th>
            <th>Серийный номер</th>
            <th>Кабинет</th>
            <th>Ответственный</th>
            <th>Комментарий</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($equipments as $eq)
        <tr>
            <td><strong>{{ $eq->inventory_number }}</strong></td>
            <td>{{ $eq->type_name ?? '-' }}</td>
            <td>{{ $eq->type_naming ?? '-' }}</td>
            <td>{{ $eq->plomb_number ?? '-' }}</td>
            <td>{{ $eq->serial_number ?? '-' }}</td>
            <td>{{ $eq->cabinet ?? '-' }}</td>
            <td>{{ $eq->user_name ?? '-' }}</td>
            <td>{{ $eq->comment ?? '-' }}</td>
            <td>
                <form method="POST" action="/admin/list-of-equipments/{{ $eq->id_equipment }}" onsubmit="return confirm('Удалить оборудование?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p>Нет оборудования. Добавьте первое!</p>
@endif

<p style="margin-top: 20px;">
    <a href="/admin/equipment-types" class="btn">← К типам оборудования</a>
</p>
@endsection
