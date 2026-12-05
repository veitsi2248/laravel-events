<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Афиша мероприятий</title>
</head>
<body>
    <h1>Афиша мероприятий</h1>
    @if (session('success'))
    <p style="color:green;">{{session('success')}}</p>
    @endif
    <p><a href="{{route('events.create')}}">Добавить мероприятие</a></p>
    @if($events->empty())
    <p>Мероприятий пока нет</p>
    @else
    <ul>
        @foreach($events as $event)
        <li>
            {{$event->title}}-{{$event->place}}
            <a href="{{route('events.show',$event)}}">Подробнее</a>
        </li>
        @endforeach
    </ul>
    @endif
</body>
</html>