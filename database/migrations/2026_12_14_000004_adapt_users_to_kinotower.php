<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $length = DB::getDriverName() === 'sqlite' ? 'length' : 'char_length';

        if (DB::table('users')->whereRaw("$length(email) > ? OR $length(name) > ?", [50, 150])->exists()) {
            throw new RuntimeException('The users migration requires email addresses up to 50 characters and names up to 150 characters.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'fio');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('fio', 150)->change();
            $table->string('email', 50)->change();
            $table->date('birthday')->nullable();
            $table->foreignId('gender_id')->nullable()->constrained();
            $table->dateTime('created_at')->nullable()->change();
            $table->dateTime('updated_at')->nullable()->change();
            $table->softDeletesDatetime();
        });

        if (DB::table('users')->exists()) {
            $gender = DB::table('genders')->where('name', 'Не указан')->value('id')
                ?? DB::table('genders')->insertGetId(['name' => 'Не указан']);

            DB::table('users')->whereNull('gender_id')->update(['gender_id' => $gender]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('gender_id')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gender_id');
            $table->dropColumn(['birthday', 'deleted_at']);
            $table->string('fio')->change();
            $table->string('email')->change();
            $table->timestamp('created_at')->nullable()->change();
            $table->timestamp('updated_at')->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('fio', 'name');
        });
    }
};
