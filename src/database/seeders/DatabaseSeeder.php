<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User2;
use App\Models\WeightLog;
use App\Models\WeightTarget;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1人のユーザーを作成
        $user = User2::factory()->create();

        // そのユーザーに紐づく WeightLog を35件作成
        WeightLog::factory(35)->create([
            'user_id' => $user->id,
        ]);

        // そのユーザーに紐づく WeightTarget を1件作成
        WeightTarget::factory()->create([
            'user_id' => $user->id,
        ]);
    }


}
