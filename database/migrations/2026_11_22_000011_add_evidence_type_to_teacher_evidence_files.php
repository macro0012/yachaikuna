<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_evidence_files', function (Blueprint $table) {
            $table->string('evidence_type', 40)->default('otro')->after('teacher_application_id');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_evidence_files', function (Blueprint $table) {
            $table->dropColumn('evidence_type');
        });
    }
};
