@extends('layouts.app')

@section('content')
<h2>Результаты инвентаризации</h2>

<!-- Статистика -->
@php
    $total = count($inventarizations);
    $mismatch = 0;
    foreach($inventarizations as $inv) {
        if ($inv->getStatusColor() === 'red') $mismatch++;
    }
    $match = $total - $mismatch;
@endphp
<div style="margin-bottom: 20px;">
    <a href="/ocr/upload" class="btn btn-success">Распознать оборудование</a>
</div>

<div style="display: flex; gap: 20px; margin-bottom: 20px;">
    <div style="background: #d4edda; padding: 15px; border-radius: 5px; flex: 1; text-align: center;">
        <div style="font-size: 24px; font-weight: bold;">{{ $match }}</div>
        <div>Совпадает</div>
    </div>
    <div style="background: #f8d7da; padding: 15px; border-radius: 5px; flex: 1; text-align: center;">
        <div style="font-size: 24px; font-weight: bold;">{{ $mismatch }}</div>
        <div>Требует внимания</div>
    </div>
    <div style="background: #e2e3e5; padding: 15px; border-radius: 5px; flex: 1; text-align: center;">
        <div style="font-size: 24px; font-weight: bold;">{{ $total }}</div>
        <div>Всего проверено</div>
    </div>
</div>

@if(count($inventarizations) > 0)
<div style="overflow-x: auto;">
    <table style="font-size: 13px;">
        <thead>
            <tr>
                <th>Дата</th>
                <th>Тип</th>
                <th>Модель</th>
                <th>Инв. номер</th>
                <th>Пломба</th>
                <th>Серийный номер</th>
                <th>Кабинет</th>
                <th>Статус</th>
                <th>Комментарий</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventarizations as $inv)
            <tr class="{{ $inv->getStatusColor() === 'red' ? 'status-red' : 'status-green' }}">
                <td>{{ $inv->time ? $inv->time->format('d.m.Y H:i') : '-' }}</td>
                <td>{{ $inv->listEquipment->type->type_name ?? '-' }}</td>
                <td>{{ $inv->listEquipment->type->naming ?? '-' }}</td>
                <td>
                    {{ $inv->listEquipment->inventory_number ?? '-' }}
                    @if($inv->match_inventory_number !== 'match')
                        <br><span style="color: red; font-size: 11px;">✗ не совпадает</span>
                    @endif
                </td>
                <td>
                    {{ $inv->listEquipment->plomb_number ?? '-' }}
                    @if($inv->match_plomb_number !== 'match')
                        <br><span style="color: red; font-size: 11px;">✗ не совпадает</span>
                    @endif
                </td>
                <td>
                    {{ $inv->listEquipment->serial_number ?? '-' }}
                    @if($inv->match_serial_number !== 'match')
                        <br><span style="color: red; font-size: 11px;">✗ не совпадает</span>
                    @endif
                </td>
                <td>
                    {{ $inv->listEquipment->cabinet ?? '-' }}
                    @if($inv->match_cabinet !== 'match')
                        <br><span style="color: red; font-size: 11px;">✗ не совпадает</span>
                    @endif
                </td>
                <td>
                    @if($inv->getStatusColor() === 'red')
                        <span style="color: red;"> Требует внимания</span>
                    @else
                        <span style="color: green;">✓ Совпадает</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="/worker/comment/{{ $inv->id }}" style="display: flex; gap: 5px;">
                        @csrf
                        <input type="text" name="comment" value="{{ $inv->comment }}" style="flex: 1; padding: 5px; font-size: 12px;" placeholder="Комментарий">
                        <button type="submit" class="btn" style="padding: 5px 10px;">Сохранить</button>
                    </form>
                </td>
                <td style="white-space: nowrap;">
                    <button class="btn btn-danger" style="margin: 2px; padding: 3px 6px; font-size: 11px;" onclick="markMismatch({{ $inv->id }}, 'inventory_number')">Инв</button>
                    <button class="btn btn-danger" style="margin: 2px; padding: 3px 6px; font-size: 11px;" onclick="markMismatch({{ $inv->id }}, 'plomb_number')">Пломба</button>
                    <button class="btn btn-danger" style="margin: 2px; padding: 3px 6px; font-size: 11px;" onclick="markMismatch({{ $inv->id }}, 'serial_number')">Серийн</button>
                    <button class="btn btn-danger" style="margin: 2px; padding: 3px 6px; font-size: 11px;" onclick="markMismatch({{ $inv->id }}, 'cabinet')">Каб</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p style="text-align: center; padding: 40px;">Нет данных для отображения. Проведите инвентаризацию.</p>
@endif
@endsection

@section('scripts')
<script>
function markMismatch(inventarizationId, field) {
    fetch(`/worker/mismatch/${inventarizationId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ field: field })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
