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
    Schema::create(
        'basketball_matches',

        function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->text(
                'description'
            )->nullable();

            $table->string(
                'location_name'
            );

            $table->decimal(
                'latitude',
                10,
                7
            );

            $table->decimal(
                'longitude',
                10,
                7
            );

            $table->string(
                'image'
            )->nullable();

            $table->date(
                'match_date'
            );

            $table->time(
                'match_time'
            );

            $table->integer(
                'max_players'
            );

            $table->integer(
                'current_players'
            )->default(1);

            $table->string(
                'level'
            )->default(
                'Intermedio'
            );

            $table->string(
                'status'
            )->default(
                'Abierto'
            );

            $table->foreignId(
                'creator_id'
            );

            $table->timestamps();

        }

    );
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basketball_matches');
    }
};
