<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $collection) {
            $collection->index('status');
            $collection->index('category');
            $collection->index('ends_at');
            $collection->index(['status', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
