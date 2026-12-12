@extends('layout')
@section('content')
<div class="mx-auto" style="max-width:620px">
<a href="/dashboard">← Мои заявки</a>
<form method="post" class="panel mt-3">
    @csrf
    <h1>Новая заявка</h1>
    <label>Курс
        <select required name="course" class="form-select">
            <option value="">Выберите курс</option>
            @foreach(App\Models\Enrollment::COURSES as $course)
                <option @selected(old('course')===$course)>{{ $course }}</option>
            @endforeach
        </select>
    </label>
    <label>Желаемая дата начала
        <input required type="date" name="starts_on" class="form-control" min="{{ today()->toDateString() }}" value="{{ old('starts_on') }}">
    </label>
    <label>Способ оплаты
        <select required class="form-select" name="payment">
            @foreach(App\Models\Enrollment::PAYMENTS as $payment)
                <option @selected(old('payment')===$payment)>{{ $payment }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary mt-4 w-100">Отправить заявку</button>
</form>
</div>
@endsection
