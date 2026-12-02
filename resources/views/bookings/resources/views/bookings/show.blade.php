<!doctype html> 
<html lang="ru"> 
<head> 
    <meta charset="utf-8"> 
    <title>Бронирование #{{ $booking->id }}</title> 
    <style> 
        body { font-family: Arial, sans-serif; padding: 24px; } 
        .card { border: 1px solid #ddd; padding: 16px; border-radius: 12px; 
margin-bottom: 16px; } 
        table { border-collapse: collapse; width: 100%; } 
        th, td { border: 1px solid #ddd; padding: 10px; } 
        th { background: #f5f5f5; text-align: left; } 
        a { text-decoration: none; } 
    </style> 
</head> 
<body> 
 
<p><a href="{{ route('bookings.index') }}">← назад к списку</a></p> 
 
<h1>Бронирование #{{ $booking->id }}</h1> 
 
<div class="card"> 
    <b>Гость:</b> {{ $booking->guest->full_name }} ({{ $booking->guest->phone 
}})<br> 
    <b>Номер:</b> {{ $booking->room->number }} ({{ $booking->room->type 
}})<br> 
    <b>Даты:</b> {{ $booking->check_in }} → {{ $booking->check_out }}<br> 
    <b>Статус:</b> {{ $booking->status }}<br> 
    @if($booking->comment) 
        <b>Комментарий:</b> {{ $booking->comment }} 
    @endif 
</div> 
 
<h2>Услуги</h2> 
 
@if($booking->services->isEmpty()) 
    <p>Услуги не выбраны.</p> 
@else 
    <table> 
        <thead> 
        <tr> 
            <th>Услуга</th> 
            <th>Кол-во</th> 
            <th>Цена</th> 
            <th>Сумма</th> 
        </tr> 
        </thead> 
        <tbody> 
        @foreach($booking->services as $s) 
            <tr> 
                <td>{{ $s->title }}</td> 
                <td>{{ $s->pivot->qty }}</td> 
                <td>{{ $s->pivot->price_at_time }} ₽</td> 
                <td>{{ $s->pivot->qty * $s->pivot->price_at_time }} ₽</td> 
            </tr> 
        @endforeach 
        </tbody> 
    </table> 
 
    <p style="margin-top:12px;"> 
        <b>Итого по услугам:</b> {{ $servicesTotal }} ₽ 
    </p> 
@endif 
 
</body> 
</html> 