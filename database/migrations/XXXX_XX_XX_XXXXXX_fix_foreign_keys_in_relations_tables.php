<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Renommer les colonnes c_v_id en cv_id
        if (Schema::hasColumn('experiences', 'c_v_id')) {
            Schema::table('experiences', function (Blueprint $table) {
                $table->renameColumn('c_v_id', 'cv_id');
            });
        }

        if (Schema::hasColumn('education', 'c_v_id')) {
            Schema::table('education', function (Blueprint $table) {
                $table->renameColumn('c_v_id', 'cv_id');
            });
        }

        if (Schema::hasColumn('skills', 'c_v_id')) {
            Schema::table('skills', function (Blueprint $table) {
                $table->renameColumn('c_v_id', 'cv_id');
            });
        }

        if (Schema::hasColumn('social_links', 'c_v_id')) {
            Schema::table('social_links', function (Blueprint $table) {
                $table->renameColumn('c_v_id', 'cv_id');
            });
        }
    }

    public function down(): void
    {
        // Retour en arrière si nécessaire
        if (Schema::hasColumn('experiences', 'cv_id')) {
            Schema::table('experiences', function (Blueprint $table) {
                $table->renameColumn('cv_id', 'c_v_id');
            });
        }

        if (Schema::hasColumn('education', 'cv_id')) {
            Schema::table('education', function (Blueprint $table) {
                $table->renameColumn('cv_id', 'c_v_id');
            });
        }

        if (Schema::hasColumn('skills', 'cv_id')) {
            Schema::table('skills', function (Blueprint $table) {
                $table->renameColumn('cv_id', 'c_v_id');
            });
        }

        if (Schema::hasColumn('social_links', 'cv_id')) {
            Schema::table('social_links', function (Blueprint $table) {
                $table->renameColumn('cv_id', 'c_v_id');
            });
        }
    }
};
