<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('films', function (Blueprint $table) {
                $table->unsignedSmallInteger('year_of_issue')->change();
            });
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            if (DB::table('films')->whereNotIn('year_of_issue', [0])->whereNotBetween('year_of_issue', [1901, 2155])->exists()) {
                throw new RuntimeException('MySQL YEAR cannot represent one or more saved film release years.');
            }

            Schema::table('films', function (Blueprint $table) {
                $table->year('year_of_issue')->change();
            });
        }
    }
};
