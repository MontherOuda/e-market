<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showlogin()
    {
        return response()->view('Admin.auth.login');
    }

    public function login(Request $request)
    {

        
    
        $validator = Validator($request->all(),[
            'email' => 'required|string|email|exists:users,email',
            'password' => 'required|string|max:100',
        ]);


        if (!$validator->fails()) {

            $credentials =['email'=> $request->input('email'),'password'=> $request->input('password')];
            if (Auth::guard('user')->attempt($credentials, $request->input('remember'))) {
                // Check if the user is a seller
                $user = Auth::guard('user')->user();
                if ($user->type !== 'seller') {
                    Auth::guard('user')->logout();
                    throw ValidationException::withMessages([
                        'email' => 'You are not authorized to access this application.',
                    ])->status(Response::HTTP_FORBIDDEN);
                }
                return redirect('dashboards');
            } else {
                return response()->json(
                    ['message' => 'Incorrectdd email or password. Please try again.'],
                    Response::HTTP_BAD_REQUEST
                );
            }
            } else {
            return response()->json(
                ['message'=> $validator->getMessageBag()->first()],
                Response::HTTP_BAD_REQUEST
            );
        }

    }

    







    public function showRegister()
    {
        return response()->view('Admin.auth.register');
    }

    public function register(Request $request)
    {
         $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:10','min:10'],
            'email' => ['required', 'string','email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::min(3)->letters()->symbols()->mixedCase()->uncompromised()],
            'password_confirmation'=>'required',

        ]);

        // dd($request->all());


        $user = User::create([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'name' => $request->fname .' '. $request->lname,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'type' => 'seller'
        ]);

        // event(new Registered($user));

        Auth::login($user);

        return redirect('dashboards');
    }

    public function logout(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        return redirect('admin/login');
    }
}
