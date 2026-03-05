<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredStudentController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

  public function store(Request $request): RedirectResponse
{
    $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Student::class],
        'phone' => ['required', 'string', 'max:20', 'unique:'.Student::class],
        'codeNumber' => ['nullable', 'integer', 'unique:'.Student::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'terms' => ['required', 'accepted'],
    ], [
        'codeNumber.unique' => 'رقم الطالب مسجل مسبقاً',
        'phone.unique' => 'رقم الهاتف مسجل مسبقاً',
        'email.unique' => 'البريد الإلكتروني مسجل مسبقاً',
        'terms.required' => 'يجب الموافقة على الشروط والأحكام',
    ]);
    // $count=Course->query()->where('codeNumber',$codeNumber)->count()/exists();
    // if($count==0) $stu=Course->query()->insert([]);
    //$stu=

    $student = Student::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'codeNumber' => $request->codeNumber,
        'password' => Hash::make($request->password),
        'statues' => 'false',
    ]);

    event(new Registered($student));
    Auth::login($student);

    return redirect(route('welcome'));
}

}
