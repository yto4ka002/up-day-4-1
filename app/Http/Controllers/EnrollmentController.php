<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function dashboard(Request $request)
    {
        $admin = $request->user()->is_admin;
        $query = Enrollment::latest('id');
        if ($admin) {
            $query->with('user');
        } else {
            $query->where('user_id', $request->user()->id);
        }
        return view('dashboard', ['admin'=>$admin, 'items'=>$query->paginate(10)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course' => ['required', Rule::in(Enrollment::COURSES)],
            'starts_on' => 'required|date_format:Y-m-d|after_or_equal:today',
            'payment' => ['required', Rule::in(Enrollment::PAYMENTS)],
        ], [
            'required'=>'Заполните все поля.',
            'in'=>'Выберите значение из списка.',
            'starts_on.*'=>'Выберите сегодняшнюю или будущую дату.',
        ]);
        Enrollment::create($data + ['user_id'=>$request->user()->id]);
        return redirect('/dashboard')->with('success','Заявка отправлена на согласование.');
    }

    public function status(Request $request, Enrollment $item)
    {
        abort_unless($request->user()->is_admin, 403);
        $data = $request->validate(['status'=>['required',Rule::in(Enrollment::STATUSES)]],
            ['status.*'=>'Выберите допустимый статус.']);
        $item->status = $data['status'];
        $item->save();
        return back()->with('success','Статус обновлён.');
    }

    public function review(Request $request, Enrollment $item)
    {
        abort_unless($request->user()->id === $item->user_id && $item->status === 'Обучение завершено', 403);
        $data = $request->validate(['review'=>'required|string|max:2000'],
            ['review.*'=>'Введите отзыв до 2000 символов.']);
        $item->review = $data['review'];
        $item->save();
        return back()->with('success','Спасибо за отзыв!');
    }
}
