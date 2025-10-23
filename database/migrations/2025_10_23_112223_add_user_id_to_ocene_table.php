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
        Schema::table('ocene', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');//Kreira kolonu naziva user_id tipa UNSIGNED BIGINT u SQL bazi.
                                                                            //after('id')Opcionalno — govori migraciji da fizički postavi novu kolonu odmah posle kolone id u tabeli (redosled kolona).
            $table->foreign('user_id')//strani ključ na koloni user_id.
                  ->references('id')//ovaj strani ključ će referencirati kolonu id u ciljanoj (referenciranoj) tabeli.
                  ->on('users')//Određuje ciljnu tabelu
                  ->onDelete('cascade');//Pravilo ponašanja pri brisanju reda u users: kaskadno briši sve povezane redove u ocene kada se obriše odgovarajući korisnik.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ocene', function (Blueprint $table) {
            $table->dropForeign(['user_id']);// prvo uklanjamo vezu
            $table->dropColumn('user_id');// tek onda brišemo kolonu
        });
    }
};
