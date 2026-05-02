@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 50px auto;">
    <h2> Результаты распознавания</h2>
    
    <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
        <h3> Найденные данные:</h3>
        <p>
            <strong>
                @if($type === 'inventory') Инвентарный номер:
                @elseif($type === 'serial') Серийный номер:
                @else Номер пломбы:
                @endif
            </strong> 
            {{ $result ?? 'Не найден' }}
        </p>
    </div>
    
    <details>
        <summary style="cursor: pointer; color: #2196f3;">Показать весь распознанный текст</summary>
        <pre style="background: #f5f5f5; padding: 15px; overflow-x: auto; border-radius: 5px;">{{ $text ?? '' }}</pre>
    </details>
    
    <div style="margin-top: 20px;">
        <a href="/ocr/upload" class="btn">Загрузить другое фото</a>
        <a href="/worker/inventory" class="btn"> Вернуться к инвентаризации</a>
    </div>
</div>
@endsection