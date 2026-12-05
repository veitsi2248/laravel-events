<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить мероприятие</title>
</head>
<body>
    <h1>Добавить мероприятие</h1>
    <p>
        <a href="{{route('events.index')}}">К списку</a>
    </p>
    <form method='POST' action="{{route('events.store')}}">
        @csrf
        <div>
            <label for="title">Название</label>
            <input type="text" id='title' name='title' value= "{{old('title')}}" maxlength="120">
            @error('title')
            <div style="color:red">{{message}}</div>
            @enderror
        </div>
        <br>
        <div><label for="place">Место проведения</label><br>
        <input type="text" id='place' name='place' value= "{{old('place')}}" maxlength="120">
        @error('title')
        <div style="color:red">{{message}}</div>
        @enderror
    </div>
    <br>
    <button type="submit">Сохранить</button>
    </form>
</body>
</html>