<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
            $table->index('created_at');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
            $table->index('created_at');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->index(['is_active', 'published_at', 'sort_order']);
            $table->index('created_at');
        });

        Schema::table('education', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('certifications', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('awards', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->index(['gallery_folder_id', 'is_active', 'sort_order']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index(['folder', 'created_at']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'published_at', 'sort_order']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('education', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
        });

        Schema::table('certifications', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
        });

        Schema::table('awards', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropIndex(['gallery_folder_id', 'is_active', 'sort_order']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['folder', 'created_at']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
