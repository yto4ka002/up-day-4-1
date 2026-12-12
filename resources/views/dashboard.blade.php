@extends('layout')
@section('content')
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <h1>{{ $admin ? 'Все заявки' : 'Мои заявки' }}</h1>
    @unless($admin)<a href="/apply" class="btn btn-primary">Оформить заявку</a>@endunless
</div>
@forelse($items as $item)
<article class="panel mb-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start">
        <h2>{{ $item->course }}</h2>
        <span class="badge rounded-pill p-2 {{ $item->status==='Обучение завершено' ? 'text-bg-success' : 'text-bg-primary' }}">{{ $item->status }}</span>
    </div>
    <small>Заявка №{{ $item->id }} от {{ $item->created_at->format('d.m.Y') }}</small>
    <p class="mt-3 mb-0">Начало {{ $item->starts_on->format('d.m.Y') }} · {{ $item->payment }}</p>
    @if($admin)
        <p>{{ $item->user->name }} ({{ $item->user->login }}) · {{ $item->user->phone }} · {{ $item->user->email }}</p>
        <form action="/status/{{ $item->id }}" method="post" class="d-flex flex-wrap align-items-end gap-2">
            @csrf
            <label>Статус
                <select class="form-select" name="status">
                    @foreach(App\Models\Enrollment::STATUSES as $status)
                        <option @selected($item->status===$status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-primary">Сохранить</button>
        </form>
    @endif
    @if($item->review !== null)<p class="mt-3 mb-0">Отзыв — {{ $item->review }}</p>
    @elseif(!$admin && $item->status==='Обучение завершено')
        <form method="post" action="/review/{{ $item->id }}">
            @csrf
            <label>Как прошло обучение?
                <textarea class="form-control" name="review" required maxlength="2000"></textarea>
            </label>
            <button class="btn btn-outline-primary mt-2">Оставить отзыв</button>
        </form>
    @endif
</article>
@empty
<div class="panel">Заявок пока нет. @unless($admin)Выберите курс и удобную дату начала обучения.@endunless</div>
@endforelse
{{ $items->links('pagination::simple-bootstrap-5') }}
@endsection
