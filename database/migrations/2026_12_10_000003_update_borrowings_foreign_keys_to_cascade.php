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
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['book_id']);
            $table->dropForeign(['member_id']);

            $table->foreign('book_id')
                ->references('book_id')
                ->on('books')
                ->onDelete('cascade');

            $table->foreign('member_id')
                ->references('member_id')
                ->on('members')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['book_id']);
            $table->dropForeign(['member_id']);

            $table->foreign('book_id')
                ->references('book_id')
                ->on('books')
                ->onDelete('restrict');

            $table->foreign('member_id')
                ->references('member_id')
                ->on('members')
                ->onDelete('restrict');
        });
    }
};
