@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 50px auto;">
    <h2>📷 Распознавание этикетки оборудования</h2>
    
    <form method="POST" action="/ocr/recognize" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Загрузите фото задней панели устройства:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">🔍 Распознать</button>
    </form>
</div>
@endsection