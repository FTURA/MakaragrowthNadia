<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (! Schema::hasColumn('applications', 'opportunity_id')) {
                $table->foreignId('opportunity_id')->after('id')->constrained()->cascadeOnDelete();
            }
            if (! Schema::hasColumn('applications', 'user_id')) {
                $table->foreignId('user_id')->after('opportunity_id')->constrained()->cascadeOnDelete();
            }
            if (! Schema::hasColumn('applications', 'cover_note')) {
                $table->text('cover_note')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('applications', 'is_priority')) {
                $table->boolean('is_priority')->default(false)->after('cover_note');
            }
            if (! Schema::hasColumn('applications', 'status')) {
                $table->enum('status', ['submitted', 'reviewing', 'accepted', 'rejected'])
                      ->default('submitted')
                      ->after('is_priority');
            }
            if (! Schema::hasColumn('applications', 'reviewer_notes')) {
                $table->text('reviewer_notes')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('opportunity_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['cover_note', 'is_priority', 'status', 'reviewer_notes']);
        });
    }
};