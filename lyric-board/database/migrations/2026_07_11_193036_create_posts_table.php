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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // 1. 投稿したユーザーのID（usersテーブルのidと自動で紐付き、ユーザーが消えたら投稿も消える設定）
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // 2. タイトル（曲名など）
            $table->string('title');
            // 3. 本文（歌詞やポエムは長文になるので、stringではなくtextを使います）
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
