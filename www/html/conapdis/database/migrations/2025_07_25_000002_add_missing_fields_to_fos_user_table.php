<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
            // Campos presentes en el modelo pero NO en la tabla actual
            if (!Schema::hasColumn('fos_user', 'role_id')) {
                $table->unsignedBigInteger('role_id')->nullable()->after('roles');
            }
            if (!Schema::hasColumn('fos_user', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email_canonical');
            }
            if (!Schema::hasColumn('fos_user', 'type_document')) {
                $table->string('type_document', 20)->nullable()->after('persona_discapacidad_id');
            }
            if (!Schema::hasColumn('fos_user', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->after('cedula');
            }
            if (!Schema::hasColumn('fos_user', 'municipality_id')) {
                $table->unsignedInteger('municipality_id')->nullable()->after('country_id');
            }
            if (!Schema::hasColumn('fos_user', 'position_id')) {
                $table->unsignedInteger('position_id')->nullable()->after('municipality_id');
            }
            if (!Schema::hasColumn('fos_user', 'parishe_id')) {
                $table->unsignedInteger('parishe_id')->nullable()->after('position_id');
            }
            if (!Schema::hasColumn('fos_user', 'providence_administrative')) {
                $table->string('providence_administrative', 50)->nullable()->after('parishe_id');
            }
            if (!Schema::hasColumn('fos_user', 'providence_date')) {
                $table->date('providence_date')->nullable()->after('providence_administrative');
            }
            if (!Schema::hasColumn('fos_user', 'inspection_unit_id')) {
                $table->unsignedInteger('inspection_unit_id')->nullable()->after('providence_date');
            }
            if (!Schema::hasColumn('fos_user', 'colour')) {
                $table->string('colour', 50)->nullable()->after('inspection_unit_id');
            }
            if (!Schema::hasColumn('fos_user', 'birthdate')) {
                $table->date('birthdate')->nullable()->after('colour');
            }
            if (!Schema::hasColumn('fos_user', 'remember_token')) {
                $table->string('remember_token', 100)->nullable()->after('birthdate');
            }
            if (!Schema::hasColumn('fos_user', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('fos_user', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
            if (!Schema::hasColumn('fos_user', 'deleted_at')) {
                $table->timestamp('deleted_at')->nullable();
            }
            if (!Schema::hasColumn('fos_user', 'signature_path')) {
                $table->string('signature_path', 255)->nullable()->after('colour');
            }
            if (!Schema::hasColumn('fos_user', 'modulo_id')) {
                $table->unsignedBigInteger('modulo_id')->nullable()->after('signature_path');
            }
            if (!Schema::hasColumn('fos_user', 'ong_id')) {
                $table->unsignedBigInteger('ong_id')->nullable()->after('modulo_id');
            }
            if (!Schema::hasColumn('fos_user', 'persona_discapacidad_id')) {
                $table->unsignedInteger('persona_discapacidad_id')->nullable()->after('ong_id');
            }

            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
            $drop = function($col) use ($table) {
                if (Schema::hasColumn('fos_user', $col)) {
                    $table->dropColumn($col);
                }
            };
            $drop('role_id');
            $drop('email_verified_at');
            $drop('type_document');
            $drop('country_id');
            $drop('municipality_id');
            $drop('position_id');
            $drop('parishe_id');
            $drop('providence_administrative');
            $drop('providence_date');
            $drop('inspection_unit_id');
            $drop('colour');
            $drop('birthdate');
            $drop('remember_token');
            $drop('updated_at');
            $drop('created_at');
            $drop('deleted_at');
            $drop('signature_path');
            $drop('modulo_id');
            $drop('ong_id');
            $drop('persona_discapacidad_id');
            });
        }
    }
};
