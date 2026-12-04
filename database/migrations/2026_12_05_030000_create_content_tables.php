<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->json('title');                 // {ar,en} used in nav/breadcrumb/admin
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('in_sitemap')->default(true);
            $table->boolean('noindex')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->json('data')->nullable();
            $table->timestamps();
            $table->unique(['page_id', 'key']);
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->json('name');
            $table->json('subtitle')->nullable();
            $table->string('image')->nullable();
            $table->string('display', 10)->default('list'); // cards | list
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('service_categories')->restrictOnDelete();
            $table->string('slug', 120)->unique();
            $table->json('name');
            $table->json('short')->nullable();
            $table->json('description')->nullable();
            $table->json('tags')->nullable();       // [{ar,en}, …]
            $table->json('includes')->nullable();   // [{ar,en}, …]
            $table->json('badge')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_home')->default(false);
            $table->boolean('in_booking_form')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->json('seo')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'is_active', 'sort']);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->json('question');
            $table->json('answer');
            $table->string('placement', 20)->default('services'); // services | bride
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->json('alt')->nullable();
            $table->boolean('on_home')->default(true);
            $table->boolean('on_about')->default(true);
            $table->boolean('on_bride')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('location', 10); // header | footer
            $table->json('label');
            $table->string('link');         // "route:site.about", "/path", "https://…", "#anchor"
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from')->unique();
            $table->string('to');
            $table->unsignedSmallInteger('code')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['redirects', 'menu_items', 'gallery_images', 'faqs', 'services', 'service_categories', 'page_sections', 'pages'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
