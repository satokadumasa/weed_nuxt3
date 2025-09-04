<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->after('id')->nullable();
            $table->string('familyname')->after('password')->nullable();
            $table->string('firstname')->after('familyname')->nullable();
            $table->integer('group_id')->after('email')->nullable();
            $table->tinyInteger('attendance_managed')->after('group_id')->nullable();
            $table->string('chatwork_id')->after('attendance_managed')->nullable();
            $table->string('loginext')->after('chatwork_id')->nullable();
            $table->string('NewPassword')->after('loginext')->nullable();
            $table->tinyInteger('is_displayed_achievement')->after('NewPassword')->nullable();
            $table->dropColumn('name');
            
            $table->index(['email']);
			$table->index(['username']);
			$table->index(['familyname']);
			$table->index(['firstname']);
			$table->index(['group_id']);
			$table->index(['attendance_managed']);
			$table->index(['chatwork_id']);
			$table->index(['loginext']);
			$table->index(['NewPassword']);
			$table->index(['is_displayed_achievement']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id')->nullable();
            $table->dropColumn('username');
            $table->dropColumn('familyname');
            $table->dropColumn('firstname');
            $table->dropColumn('group_id');
            $table->dropColumn('attendance_managed');
            $table->dropColumn('chatwork_id');
            $table->dropColumn('loginext');
            $table->dropColumn('NewPassword');
            $table->dropColumn('is_displayed_achievement');
        });
    }
};
