<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groups', fn (Blueprint $t) => $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete());
        Schema::table('contacts', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('company')->nullable();
            $t->boolean('favorite')->default(false);
            $t->dropUnique(['email']);
            $t->unique(['user_id', 'email']);
        });
        Schema::create('interactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $t->string('kind');
            $t->text('body');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('contacts', fn (Blueprint $t) => $t->unique(['email']));
        Schema::dropIfExists('interactions');
        Schema::table('contacts', function (Blueprint $t) {
            $t->dropUnique(['user_id', 'email']);
            $t->dropConstrainedForeignId('user_id');
            $t->dropColumn(['company', 'favorite']);
        });
        Schema::table('groups', fn (Blueprint $t) => $t->dropConstrainedForeignId('user_id'));
    }
};
