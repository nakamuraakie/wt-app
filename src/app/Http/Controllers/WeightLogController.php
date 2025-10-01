<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeightLog;
use App\Http\Requests\WeightLogRequest;
use App\Models\User2;
use Illuminate\Support\Facades\Auth;

class WeightLogController extends Controller
{

    public function index()
    {
        $user = Auth::user();


        // 最新の体重ログを取得（最新のものを一件だけ）
        $latestLog = $user->weightLogs()->orderBy('date', 'desc')->first();

        // すべての体重ログを取得し、ページネーションを適用
        $weight_logs = $user->weightLogs()->orderBy('date', 'desc')->paginate(8);

        // 目標体重を取得（もし設定されていない場合は null）
        $target_weight = $user->weightTarget->target_weight ?? null;

        // 最新の体重を取得
        $current_weight = $latestLog ? $latestLog->weight : null;

        // 目標体重との差を計算
        $diff_weight = ($current_weight && $target_weight) ? $current_weight - $target_weight : null;

        // Blade に変数を渡してビューを表示
        return view('weight.index', compact('weight_logs', 'target_weight', 'current_weight', 'diff_weight'));
    }


    public function create()
    {
        return view('weight.create');
    }

    public function store(WeightLogRequest $request)
    {
        $data = $request->validated();

        
        WeightLog::create([
            'user_id' => auth()->id(),
            'date' => $data['date'],
            'weight' => $data['weight'],
            'calories' => $data['calories'],
            'exercise_time' => $data['exercise_time'],
            'exercise_content' => $data['exercise_detail'],
        ]);

        return redirect()->route('weight_logs.index');
    }

    public function goal()
    {
        $user = Auth::user();
        $target_weight = $user->weightTarget->target_weight ?? null;
        return view('weight.goal', compact('target_weight'));
    }

    public function updateGoal(Request $request)
    {
        $request->validate([
            'target_weight' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();

        $user->weightTarget()->updateOrCreate(
            ['user_id' => $user->id],
            ['target_weight' => $request->target_weight]
        );

        return redirect()->route('weight_logs.index');
    }
}
