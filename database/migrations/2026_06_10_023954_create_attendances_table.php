<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\BlueprintState;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->enum('status',['present','absent','sick','permit']);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->string('status');
            $table->timestamps();
            });
    }

    public function more(): void
{
    Schema::create('attendances', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->date('date');
        $table->time('check_in')->nullable();
        $table->time('check_out')->nullable();

        $table->enum('status', ['hadir', 'terlambat', 'tidak_hadir'])->default('hadir');

        $table->text('note')->nullable();

        $table->timestamps();
    });
}
};
