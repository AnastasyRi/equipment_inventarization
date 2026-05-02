@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 50px auto;">
    <h2>Распознавание оборудования</h2>
    
    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <button type="button" class="tab-btn active" data-tab="inventory">Инвентарный номер</button>
        <button type="button" class="tab-btn" data-tab="serial">Серийный номер</button>
        <button type="button" class="tab-btn" data-tab="seal"> Номер пломбы</button>
    </div>
    
    <form method="POST" action="/ocr/recognize" enctype="multipart/form-data" id="ocrForm">
        @csrf
        <input type="hidden" name="type" id="recognitionType" value="inventory">
        
        <div class="form-group">
            <label id="instructionLabel">Загрузите фото с инвентарным номером:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <p class="hint" style="color: #666; font-size: 0.9em;">
            Совет: фото должно быть чётким, текст горизонтальным. Фотографируйте крупным планом.
        </p>
        <button type="submit" class="btn btn-primary"> Распознать</button>
    </form>
</div>

<style>
.tab-btn {
    padding: 10px 20px;
    border: 1px solid #ddd;
    background: #f5f5f5;
    cursor: pointer;
    border-radius: 5px;
    flex: 1;
}
.tab-btn.active {
    background: #4CAF50;
    color: white;
    border-color: #4CAF50;
}
</style>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Убираем активный класс у всех
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        // Добавляем активный класс текущей кнопке
        this.classList.add('active');
        
        // Меняем инструкцию и тип распознавания
        const type = this.dataset.tab;
        document.getElementById('recognitionType').value = type;
        
        const labels = {
            inventory: 'Загрузите фото с инвентарным номером:',
            serial: 'Загрузите фото с серийным номером (S/N, Serial No):',
            seal: 'Загрузите фото с пломбой (ОПЕЧАТАНО):'
        };
        document.getElementById('instructionLabel').textContent = labels[type];
    });
});
</script>
@endsection