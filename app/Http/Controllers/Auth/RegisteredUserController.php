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
        $isAdmin = $request->boolean('is_admin') || User::determineRoleFromEmail($request->email ?? '') === 'admin';
        
        // Base validation rules
        $rules = [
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
        ];

        // Add student-specific validation rules only if not admin
        if (!$isAdmin) {
            $rules = array_merge($rules, [
                'student_id' => ['required', 'string', 'max:50', 'unique:users,student_id'],
                'hostel_room_no' => ['required', 'string', 'max:50'],
                'course' => ['nullable', 'string', 'max:100'],
                'year' => ['nullable', 'in:1st Year,2nd Year,3rd Year,4th Year'],
                'department' => ['nullable', 'string', 'max:100'],
                'guardian_name' => ['nullable', 'string', 'max:255'],
                'guardian_contact_no' => ['nullable', 'string', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
                'guardian_relation' => ['nullable', 'in:father,mother,guardian,other'],
            ]);
        }

        $request->validate($rules);

        // Base user data
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::determineRoleFromEmail($request->email),
        ];

        // Add student-specific data only if not admin and fields are provided
        if (!$isAdmin) {
            $userData = array_merge($userData, [
                'student_id' => $request->student_id,
                'hostel_room_no' => $request->hostel_room_no,
                'course' => $request->course,
                'year' => $request->year,
                'department' => $request->department,
                'guardian_name' => $request->guardian_name,
                'guardian_contact_no' => $request->guardian_contact_no,
                'guardian_relation' => $request->guardian_relation,
            ]);
        }

        $user = User::create($userData);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
