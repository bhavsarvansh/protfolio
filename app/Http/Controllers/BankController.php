<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Hash;

class BankController extends Controller
{
    public function loginPage()
    {
        return view('bank.login');
    }

    public function openAccountPage()
    {
        return view('bank.open-account');
    }

    public function storeAccount(Request $request)
    {
         $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:accounts,email',
        'phone' => 'required',
        'address' => 'required',
        'balance' => 'required|numeric',
        'password' => 'required|min:4',
    ]);
     Account::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'balance' => $request->balance,
        'password' => bcrypt($request->password),
    ]);


        return redirect('/login')->with('success', 'Account created successfully!');
    }

    public function login(Request $request)
    {
        $user = Account::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return "✅ Login Successful (Dashboard later)";
        }

        return back()->with('error', 'Invalid Login Details');
    }
}
