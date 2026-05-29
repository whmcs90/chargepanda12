<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RenameCodemarketToHexathemeSetting extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->where('value', 'like', '%CodeMarket%')
            ->update([
                'value' => DB::raw("REPLACE(value, 'CodeMarket', 'HexaTheme')"),
            ]);
    }

    public function down()
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->where('value', 'like', '%HexaTheme%')
            ->update([
                'value' => DB::raw("REPLACE(value, 'HexaTheme', 'CodeMarket')"),
            ]);
    }
}
