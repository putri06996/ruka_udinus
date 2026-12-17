
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('activity_type')->nullable();
            $table->unsignedInteger('participant_count')->nullable();
            $table->text('description')->nullable();

            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();

            $table->string('academic_year', 20)->nullable();
            $table->string('semester', 20)->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropConstrainedForeignId('user_id');

            $table->dropColumn([
                'activity_type',
                'participant_count',
                'description',
                'contact_name',
                'contact_phone',
                'academic_year',
                'semester',
            ]);

        });
    }
};
