<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('leader_member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->timestamps();
        });

        // Add group_id to members table
        Schema::table('members', function (Blueprint $table) {
            $table->foreignId('group_id')->nullable()->after('unit_id')->constrained('groups')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
            $table->dropColumn('group_id');
        });
        
        Schema::dropIfExists('groups');
    }
};
