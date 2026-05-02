@extends('layouts.app')

@section('content')
<h2>📋 Задание #{{ $task->id }}</h2>

<div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px;">
    <p><strong>🧑‍💼 Работник:</strong> {{ $task->assignedTo->name }}</p>
    <p><strong>👤 Создал:</strong> {{ $task->assignedBy->name }}</p>
    <p><strong>📅 Дедлайн:</strong> {{ $task->deadline->format('d.m.Y') }}</p>
    <p><strong>📊 Прогресс:</strong> {{ $task->progress }}%</p>
</div>

<h3>🖥️ Оборудование ({{ $task->items->count() }} шт.)</h3>

<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>Инв. номер</th>
            <th>Модель</th>
            <th>Кабинет</th>
            <th>Статус</th>
        </tr>
    </thead>
    <tbody>
        @foreach($task->items as $item)
        <tr>
            <td>{{ $item->equipment->inventory_number ?? '-' }}</td>
            <td>{{ $item->equipment->type->naming ?? '-' }}</td>
            <td>{{ $item->equipment->cabinet ?? '-' }}</td>
            <td>
                @switch($item->status)
                    @case('pending') ⏳ Ожидает @break
                    @case('verified') ✅ Проверено @break
                    @case('mismatch') ⚠️ Несовпадение @break
                    @case('skipped') ⏭️ Пропущено @break
                @endswitch
             </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('admin.tasks.index') }}" class="btn">← Назад</a>
@endsection