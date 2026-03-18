<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Create a New Post</h1>
    <p>Welcome, {{ auth()->user()->name }} (Role: {{ auth()->user()->role->name }})</p>

    <form action="/post/store" method="POST">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Content:</label><br>
        <textarea name="body" rows="5"></textarea><br><br>

        <button type="submit">Publish Post</button>
    </form>
</body>
</html>
