<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        echo "Starting database fixes...\n\n";
        
        // 1. Fix reports table - check image column
        if (Schema::hasTable('reports')) {
            echo "Checking reports table...\n";
            if (!Schema::hasColumn('reports', 'image')) {
                echo "Adding image column to reports table...\n";
                Schema::table('reports', function (Blueprint $table) {
                    $table->string('image')->nullable()->after('location');
                });
                echo "✓ Image column added\n";
            } else {
                echo "✓ Image column already exists\n";
            }
        }
        
        // 2. Fix users table - fix roles
        if (Schema::hasTable('users')) {
            echo "\nChecking users table...\n";
            
            // Check if role column exists
            if (!Schema::hasColumn('users', 'role')) {
                echo "Adding role column to users table...\n";
                Schema::table('users', function (Blueprint $table) {
                    $table->string('role')->default('user')->after('password');
                });
                echo "✓ Role column added\n";
            } else {
                echo "✓ Role column exists\n";
            }
            
            // Fix NULL or empty roles
            echo "Fixing NULL/empty roles...\n";
            $affected = DB::table('users')
                ->whereNull('role')
                ->orWhere('role', '')
                ->update(['role' => 'user']);
            echo "✓ Fixed $affected user(s)\n";
            
            // Set a specific user as admin (optional - uncomment if needed)
            // echo "Setting admin user...\n";
            // DB::table('users')
            //     ->where('email', 'admin@example.com')
            //     ->update(['role' => 'admin']);
            // echo "✓ Admin user set\n";
        }
        
        // 3. Check last_login_at column
        if (Schema::hasTable('users')) {
            echo "\nChecking last_login_at column...\n";
            if (!Schema::hasColumn('users', 'last_login_at')) {
                echo "Adding last_login_at column...\n";
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('last_login_at')->nullable()->after('remember_token');
                });
                echo "✓ last_login_at column added\n";
            } else {
                echo "✓ last_login_at column exists\n";
            }
        }
        
        echo "\n✅ All database fixes completed!\n";
    }

    public function down()
    {
        // We're making safe changes, so down() can be empty
        // Or you can add specific rollback logic if needed
    }
};