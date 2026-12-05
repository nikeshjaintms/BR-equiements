<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mail_templates', function (Blueprint $table) {
            if (!Schema::hasColumn('mail_templates', 'content_order')) {
                $table->string('content_order', 32)->default('details_first')->after('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mail_templates', function (Blueprint $table) {
            if (Schema::hasColumn('mail_templates', 'content_order')) {
                $table->dropColumn('content_order');
            }
        });
    }
};
