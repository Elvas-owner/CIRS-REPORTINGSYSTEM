<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if the column exists before adding it
        if (!Schema::hasColumn('reports', 'image')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('image')->nullable()->after('location');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('reports', 'image')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};