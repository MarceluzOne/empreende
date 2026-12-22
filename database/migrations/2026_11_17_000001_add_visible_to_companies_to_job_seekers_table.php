<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Consentimento do candidato para aparecer no banco de talentos do Portal da
 * Empresa. Nasce desligado: ninguem fica exposto sem ter escolhido.
 *
 * Em producao: database/2026_11_17_curriculo_visivel_empresas.sql
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('job_seekers', function (Blueprint $table) {
            $table->boolean('visible_to_companies')->default(false)->after('status');
        });
    }

    public function down()
    {
        Schema::table('job_seekers', function (Blueprint $table) {
            $table->dropColumn('visible_to_companies');
        });
    }
};
