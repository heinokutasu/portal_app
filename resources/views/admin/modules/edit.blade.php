<!DOCTYPE html>
<html>
<head>
    <title>Edit Module</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        .form-container { max-width: 400px; border: 1px solid #ddd; padding: 20px; }
        input { display: block; width: 100%; margin-bottom: 10px; padding: 8px; }
        button { background: #4CAF50; color: white; border: none; padding: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>Edit Module: {{ $module->name }}</h3>
        
        <form action="/admin/modules/{{ $module->id }}" method="POST">
            @csrf
            @method('PUT') <label>Module Name</label>
            <input type="text" name="name" value="{{ $module->name }}">
            
            <label>Route</label>
            <input type="text" name="route" value="{{ $module->route }}">
            
            <button type="submit">Update Module</button>
            <a href="/admin/permissions" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>