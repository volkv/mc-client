<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // One row: the counter day the last complete push read. It lived in the cache, and
        // a deploy that clears the cache made the next push ship the whole history again.
        Schema::create('mc_push_state', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->date('pushed_through');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mc_push_state');
    }
};
