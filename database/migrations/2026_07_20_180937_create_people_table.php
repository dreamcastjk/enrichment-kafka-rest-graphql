<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(table: 'people', callback: static function (Blueprint $table): void {
            $table->id();
            $table->string(column: 'name');
            $table->string(column: 'surname');
            $table->string(column: 'patronymic')->nullable();
            $table->integer(column: 'age')->nullable();
            $table->string(column: 'gender');
            $table->string(column: 'nationality');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(table: 'people');
    }
};
