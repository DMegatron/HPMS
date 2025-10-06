<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'lowercase', 
                'email', 
                'max:255', 
                'unique:'.User::class,
                function ($attribute, $value, $fail) {
                    if (!User::isAllowedDomain($value)) {
                        $fail('Only email addresses from @adamasuniversity.ac.in or @riceindia.org are allowed to register.');
                    }
                },
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'student_id' => ['required', 'string', 'max:50', 'unique:users,student_id'],
            'hostel_room_no' => ['required', 'string', 'max:50'],
            'course' => ['required', 'string', 'max:100'],
            'year' => ['required', 'in:1st Year,2nd Year,3rd Year,4th Year'],
            'department' => ['required', 'string', 'max:100'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_contact_no' => ['required', 'string', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            'guardian_relation' => ['required', 'in:father,mother,guardian,other'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::determineRoleFromEmail($request->email),
            'student_id' => $request->student_id,
            'hostel_room_no' => $request->hostel_room_no,
            'course' => $request->course,
            'year' => $request->year,
            'department' => $request->department,
            'guardian_name' => $request->guardian_name,
            'guardian_contact_no' => $request->guardian_contact_no,
            'guardian_relation' => $request->guardian_relation,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
