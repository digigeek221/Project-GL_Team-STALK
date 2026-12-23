<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_telephone_unique');
            $table->dropUnique('users_email_unique');

            $table->unique(
                ['role', 'telephone'],
                'users_role_telephone_unique'
            );

            $table->unique(
                ['role', 'email'],
                'users_role_email_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_role_telephone_unique');
            $table->dropUnique('users_role_email_unique');

            $table->unique('telephone');
            $table->unique('email');
        });
    }
};
