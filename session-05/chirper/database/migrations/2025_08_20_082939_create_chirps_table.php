<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Create/Update/Remove the tables in the chosen database
     * - One migration file PER table
     * - ONE migration file PER Update/Create/Delete etc
     */
    public function up(): void
    {
        Schema::create('chirps', function (Blueprint $table) {
            // unsigned long integer, autoincrement, primary key
            $table->id();
            $table->foreignIdFor(User::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('message');
            // created_at & updated_at (datetime)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chirps');
    }
};

