
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleAndAnggotaIdToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('anggota_id')
                  ->nullable()
                  ->after('id');

            $table->enum('role', ['admin', 'anggota'])
                  ->default('anggota')
                  ->after('password');

            $table->foreign('anggota_id')
                  ->references('id')
                  ->on('anggotas')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['anggota_id']);
            $table->dropColumn(['anggota_id', 'role']);
        });
    }
}
