<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStep1Request;
use App\Http\Requests\RegisterStep2Request;
use Illuminate\Http\Request;
use App\Models\User2;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{




    /**
     * ステップ1：新規登録フォーム表示
     */
    public function index()
    {

        return view('auth.register_step1');
    }

    public function step1Post(Registerstep1Request $request)
    {


        session(['register' => $request->only('name', 'email', 'password')]);

        return redirect()->route('register.step2');
    }

    public function step2()
    {

        return view('auth.register_step2');
    }

    public function step2Post(RegisterStep2Request $request)
    {
        $validatedStep1 = session('register');
        $validatedStep2 = $request->validated();

        // ユーザー登録
        $user = User2::create([
            'name' => $validatedStep1['name'],
            'email' => $validatedStep1['email'],
            'password' => Hash::make($validatedStep1['password']),
        ]);

        // 初期体重を weight_logs に登録
        WeightLog::create([
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'weight' => $validatedStep2['current_weight'],
        ]);

        // 目標体重を weight_targets に登録
        WeightTarget::create([
            'user_id' => $user->id,
            'target_weight' => $validatedStep2['target_weight'],
        ]);

        // 登録完了後に自動ログイン
        Auth::login($user);
        // 登録完了後のリダイレクト先
        return redirect()->route('weight_logs.index');
    }

    }





