@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>📋 Задания на инвентаризацию</h2>
    <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary">➕ Создать задание</a>
</div>

@if(session('success'))
    <div style="background: #d4edda; padding: 10px; margin: 15px 0;">{{ session('success') }}</div>
@endif

@if(count($tasks) > 0)
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Работник</th>
                <th>Создал</th>
                <th>Дедлайн</th>
                <th>Статус</th>
                <th>Оборудование</th>
                <th>Прогресс</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr>
                <td>#{{ $task->id }}</td>
                <td>{{ $task->assignedTo->name ?? '-' }}</td>
                <td>{{ $task->assignedBy->name ?? '-' }}</td>
                <td>{{ $task->deadline->format('d.m.Y') }}</td>
                <td>
                    @switch($task->status)
                        @case('pending') ⏳ Ожидает @break
                        @case('in_progress') 🔄 В процессе @break
                        @case('completed') ✅ Завершено @break
                        @case('expired') ⛔ Просрочено @break
                    @endswitch
                </td>
                <td>{{ $task->items->count() }} шт.</td>
                <td>
                    <div style="width: 100px; background: #eee; border-radius: 10px;">
                        <div style="width: {{ $task->progress }}%; background: #4CAF50; border-radius: 10px; padding: 2px; text-align: center; color: white;">
                            {{ $task->progress }}%
                        </div>
                    </div>
                </td>
                <td>
                    <a href="{{ route('admin.tasks.show', $task->id) }}">👁️</a>
                    <form method="POST" action="{{ route('admin.tasks.destroy', $task->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Удалить задание?')">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>Нет заданий. Создайте первое!</p>
@endif
@endsection