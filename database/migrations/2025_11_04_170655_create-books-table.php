<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("books", function (Blueprint $table) {
            $table->id();
            $table->string("designation")->unique();
            $table->text("description");
            $table->string("type")->default("Texte");
            $table->string("langue")->default("Francais");
            $table->string("editeur")->default("Anonyme");
            $table->double("prix")->default("0");
            $table->string("auteur")->default("Anonyme");
            $table->string("cover")->default("no_cover.jpg");
            $table->foreignId("category_id")->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("books");
    }
};
