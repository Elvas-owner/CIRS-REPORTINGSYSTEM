<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Fix NULL roles
        DB::table('users')->whereNull('role')->update(['role' => 'user']);
        
        // Make role column not nullable
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->nullable(false)->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable()->change();
        });
    }
};