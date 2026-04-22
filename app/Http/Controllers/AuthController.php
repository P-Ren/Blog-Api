<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
        'name' => "required",
        'email' => "required|email|unique:users",
        'password' => "required|min:6"
    ]);
    //2.password
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
    ]);
    //3.insert to database then  response  to client
    return response()->json([
        'message' => 'Registered successful',
        'user' => $user
    ], 200);
    }

    public function login(Request $request){
        $request->validate([
        'email' => "required|email",
        'password' => "required"
    ]);
   if (!auth()->attempt($request->only('email', 'password'))) {
    return response()->json(['message' => 'Invalid credentials'], 401);
}
    $token = auth()->user()->createToken('blog-db')->plainTextToken;
    return response()->json([
        'message' => "login successfuly",
        'data' => auth::user(), //user info
        'token' => $token
    ]);
    }
//================================login=====================

    //     public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ]);

    //     // ឆែកមើល Email និង Password
    //     if (!auth()->attempt($request->only('email', 'password'))) {
    //         return response()->json(['message' => 'Invalid credentials'], 401);
    //     }

    //     $user = auth()->user();

    //     // បន្ថែមបន្ទាត់នេះ៖ លុប Token ចាស់ចោលមុននឹងបោះ Token ថ្មីឱ្យ (ដើម្បីកុំឱ្យជាន់គ្នា)
    //     $user->tokens()->delete();

    //     // បង្កើត Token ថ្មី (ត្រួតពិនិត្យអក្ខរាវិរុទ្ធ plainTextToken)
    //     $token = $user->createToken('blog-db')->plainTextToken;

    //     return response()->json([
    //         'message' => 'Login successfully', // កែអក្ខរាវិរុទ្ធ successfully
    //         'data' => $user,
    //         'token' => $token
    //     ]);
    // }

    public function logout(){
        $user = Auth::user();
    $user->tokens()->delete();
    return response()->json([
        'message' => 'logout successful!'
    ], 200);
    }
}
