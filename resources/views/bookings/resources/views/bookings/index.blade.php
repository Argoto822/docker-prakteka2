<!doctype html> 
<html lang="ru"> 
<head> 
    <meta charset="utf-8"> 
    <title>Бронирования</title> 
    <style> 
        body { font-family: Arial, sans-serif; padding: 24px; } 
        table { border-collapse: collapse; width: 100%; } 
        th, td { border: 1px solid #ddd; padding: 10px; } 
        th { background: #f5f5f5; text-align: left; } 
        .badge { padding: 4px 8px; border-radius: 8px; background: #eee; } 
        a { text-decoration: none; } 
    </style> 
</head> 
<body> 
 
<h1>Список бронирований</h1> 
 
<table> 
    <thead> 
    <tr> 
        <th>ID</th> 
        <th>Гость</th> 
        <th>Номер</th> 
        <th>Даты</th> 
        <th>Статус</th> 
        <th></th> 
    </tr> 
    </thead> 
    <tbody> 
    @foreach($bookings as $b) 
        <tr> 
            <td>{{ $b->id }}</td> 
            <td> 
                {{ $b->guest->full_name }}<br> 
                <small>{{ $b->guest->phone }}</small> 
            </td> 
            <td>{{ $b->room->number }} ({{ $b->room->type }})</td> 
            <td>{{ $b->check_in }} → {{ $b->check_out }}</td> 
            <td><span class="badge">{{ $b->status }}</span></td> 
            <td> 
                <a href="{{ route('bookings.show', $b) }}">Открыть</a> 
            </td> 
        </tr> 
    @endforeach 
    </tbody> 
</table> 
 
<div style="margin-top:16px;"> 
    {{ $bookings->links() }} 
</div> 
 
</body> 
</html> 