
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            // Remove old column
            $table->dropColumn('upload_type');

            // Add summary columns
            $table->enum('summary_status', [
                'processing',
                'completed',
                'failed',
                'pending',
            ])->default('pending');

            $table->integer('summary_progress')->default(0);

            $table->string('summary_error', 225)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn([
                'summary_status',
                'summary_progress',
                'summary_error',
            ]);

            // Restore old column
            $table->string('upload_type')->nullable();
        });
    }
};
