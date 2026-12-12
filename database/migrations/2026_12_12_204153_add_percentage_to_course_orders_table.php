
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_orders', function (Blueprint $table) {
            $table->unsignedTinyInteger('percentage')
                ->default(0)
                ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('course_orders', function (Blueprint $table) {
            $table->dropColumn('percentage');
        });
    }
};
