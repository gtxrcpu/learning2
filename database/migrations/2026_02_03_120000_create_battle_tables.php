<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('battle_seasons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('battle_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->foreignId('host_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tugas_id')->nullable()->constrained('tugas')->nullOnDelete();
            $table->enum('status', ['lobby', 'in_progress', 'finished', 'cancelled'])->default('lobby');
            $table->enum('mode', ['duel', 'squad', 'royale', 'co_op'])->default('royale');
            $table->unsignedInteger('max_players')->default(10);
            $table->unsignedInteger('question_count')->default(10);
            $table->unsignedInteger('time_limit_seconds')->default(600);
            $table->string('difficulty_level')->default('mixed');
            $table->string('theme')->nullable();
            $table->unsignedInteger('current_question_index')->default(0);
            $table->json('settings')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('battle_room_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['joined', 'ready', 'playing', 'eliminated', 'left', 'finished'])->default('joined');
            $table->unsignedInteger('score')->default(0);
            $table->decimal('accuracy', 5, 2)->nullable();
            $table->unsignedInteger('streak')->default(0);
            $table->unsignedInteger('max_streak')->default(0);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('total_answered')->default(0);
            $table->unsignedInteger('speed_avg_ms')->nullable();
            $table->integer('elo_delta')->default(0);
            $table->unsignedInteger('energy')->default(100);
            $table->json('effects')->nullable();
            $table->dateTime('last_action_at')->nullable();
            $table->timestamps();
            $table->unique(['battle_room_id', 'user_id']);
        });

        Schema::create('battle_room_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('soal_id')->constrained('soal')->onDelete('cascade');
            $table->unsignedInteger('question_order');
            $table->decimal('difficulty_multiplier', 5, 2)->default(1);
            $table->timestamps();
            $table->index(['battle_room_id', 'question_order']);
        });

        Schema::create('battle_room_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('soal_id')->constrained('soal')->onDelete('cascade');
            $table->foreignId('jawaban_id')->nullable()->constrained('jawaban')->nullOnDelete();
            $table->boolean('is_correct')->default(false);
            $table->dateTime('answered_at');
            $table->unsignedInteger('time_ms')->default(0);
            $table->unsignedInteger('points_awarded')->default(0);
            $table->timestamps();
            $table->unique(['battle_room_id', 'user_id', 'soal_id']);
        });

        Schema::create('battle_spells', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->json('effect');
            $table->unsignedInteger('cooldown_seconds')->default(20);
            $table->unsignedInteger('energy_cost')->default(25);
            $table->string('rarity')->default('common');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('battle_room_spell_casts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('spell_id')->constrained('battle_spells')->onDelete('cascade');
            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('cast_at');
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('battle_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('message', 500);
            $table->string('message_type')->default('chat');
            $table->timestamps();
        });

        Schema::create('battle_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('battle_room_id')->constrained('battle_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('reaction', 50);
            $table->timestamps();
        });

        Schema::create('battle_player_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('battle_season_id')->nullable()->constrained('battle_seasons')->nullOnDelete();
            $table->unsignedInteger('games_played')->default(0);
            $table->unsignedInteger('wins')->default(0);
            $table->unsignedInteger('losses')->default(0);
            $table->decimal('avg_accuracy', 5, 2)->default(0);
            $table->unsignedInteger('avg_speed_ms')->default(0);
            $table->unsignedInteger('best_streak')->default(0);
            $table->unsignedBigInteger('total_points')->default(0);
            $table->integer('elo_rating')->default(1200);
            $table->unsignedBigInteger('rank_points')->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'battle_season_id']);
        });

        Schema::create('battle_friendships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('friend_user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'blocked'])->default('pending');
            $table->timestamps();
            $table->unique(['user_id', 'friend_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('battle_friendships');
        Schema::dropIfExists('battle_player_stats');
        Schema::dropIfExists('battle_reactions');
        Schema::dropIfExists('battle_chat_messages');
        Schema::dropIfExists('battle_room_spell_casts');
        Schema::dropIfExists('battle_spells');
        Schema::dropIfExists('battle_room_answers');
        Schema::dropIfExists('battle_room_questions');
        Schema::dropIfExists('battle_room_players');
        Schema::dropIfExists('battle_rooms');
        Schema::dropIfExists('battle_seasons');
    }
};
