<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

return new class() extends Seeder
{
    public function run()
    {
        DB::table('user_company_responsibility_ref')->insert([
            [
                'user_id' => 2,
                'company_id' => 2,
            ],
        ]);
    }
};
