@extends('layouts.app')

@section('content')
<h2>➕ Создать задание на инвентаризацию</h2>

<form method="POST" action="{{ route('admin.tasks.store') }}" id="taskForm">
    @csrf
    
    <div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px;">
        <h3>📋 Основное</h3>
        
        <div style="margin-bottom: 15px;">
            <label>🧑‍💼 Работник:</label>
            <select name="assigned_to" required>
                <option value="">Выберите работника</option>
                @foreach($workers as $worker)
                    <option value="{{ $worker->id }}">{{ $worker->name }} ({{ $worker->email }})</option>
                @endforeach
            </select>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>📅 Дедлайн:</label>
            <input type="date" name="deadline" required>
        </div>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px;">
        <h3>🖥️ Выбор оборудования</h3>
        
        <div style="margin-bottom: 15px;">
            <button type="button" onclick="selectAll()">✅ Выбрать всё</button>
            <button type="button" onclick="deselectAll()">❌ Снять всё</button>
        </div>
        
        @foreach($groupedByFloor as $floor => $equipments)
            <div style="margin-bottom: 20px; border: 1px solid #ddd; padding: 10px;">
                <h4>🏢 Этаж {{ $floor ?: 'Не указан' }} ({{ $equipments->count() }} шт.)</h4>
                
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px;">
                    @foreach($equipments as $eq)
                        <label>
                            <input type="checkbox" name="equipment_ids[]" value="{{ $eq->id_equipment }}" class="equipment-checkbox">
                            {{ $eq->inventory_number }} - {{ $eq->type->naming ?? '-' }} ({{ $eq->cabinet ?? '?' }})
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    
    <button type="submit" class="btn btn-primary">📨 Отправить задание</button>
</form>

<script>
function selectAll() {
    document.querySelectorAll('.equipment-checkbox').forEach(cb => cb.checked = true);
}
function deselectAll() {
    document.querySelectorAll('.equipment-checkbox').forEach(cb => cb.checked = false);
}
</script>
@endsection