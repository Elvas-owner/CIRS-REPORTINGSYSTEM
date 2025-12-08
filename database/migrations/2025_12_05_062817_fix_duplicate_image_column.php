<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // First, let's check the current state
        $columns = Schema::getColumnListing('reports');
        echo "Current columns in reports table: " . implode(', ', $columns) . "\n";
        
        // If image column doesn't exist, add it
        if (!Schema::hasColumn('reports', 'image')) {
            echo "Adding image column to reports table...\n";
            Schema::table('reports', function (Blueprint $table) {
                $table->string('image')->nullable()->after('location');
            });
            echo "Image column added successfully.\n";
        } else {
            echo "Image column already exists. Skipping...\n";
        }
    }

    public function down()
    {
        // We'll leave the column if it exists
        // To rollback, you'd need to manually remove it
    }
};