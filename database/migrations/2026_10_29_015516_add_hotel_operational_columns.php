<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('guest');
            }
        });

        Schema::table('room_types', function (Blueprint $table): void {
            if (! Schema::hasColumn('room_types', 'name')) {
                $table->string('name')->nullable();
                $table->string('slug')->nullable()->unique();
                $table->string('type')->default('Kamar Hotel');
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->decimal('original_price', 12, 2)->nullable();
                $table->string('image')->nullable();
                $table->string('bed')->nullable();
                $table->unsignedTinyInteger('capacity')->default(2);
                $table->unsignedSmallInteger('size')->default(0);
                $table->decimal('rating_score', 2, 1)->default(0);
                $table->string('rating_word')->nullable();
                $table->unsignedInteger('reviews')->default(0);
                $table->string('distance')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
            }
        });

        Schema::table('rooms', function (Blueprint $table): void {
            if (! Schema::hasColumn('rooms', 'room_type_id')) {
                $table->foreignId('room_type_id')->nullable()->constrained()->nullOnDelete();
                $table->string('room_number')->nullable()->unique();
                $table->string('status')->default('available');
            }
        });

        Schema::table('room_images', function (Blueprint $table): void {
            if (! Schema::hasColumn('room_images', 'room_type_id')) {
                $table->foreignId('room_type_id')->nullable()->constrained()->nullOnDelete();
                $table->string('path')->nullable();
                $table->string('alt')->nullable();
                $table->unsignedSmallInteger('sort_order')->default(0);
            }
        });

        Schema::table('amenities', function (Blueprint $table): void {
            if (! Schema::hasColumn('amenities', 'name')) {
                $table->string('name')->nullable()->unique();
                $table->string('icon')->nullable();
                $table->string('category')->nullable();
            }
        });

        Schema::table('room_type_amenity', function (Blueprint $table): void {
            if (! Schema::hasColumn('room_type_amenity', 'room_type_id')) {
                $table->foreignId('room_type_id')->nullable()->constrained()->cascadeOnDelete();
                $table->foreignId('amenity_id')->nullable()->constrained()->cascadeOnDelete();
                $table->unique(['room_type_id', 'amenity_id']);
            }
        });

        Schema::table('guests', function (Blueprint $table): void {
            if (! Schema::hasColumn('guests', 'name')) {
                $table->string('name')->nullable();
                $table->string('email')->nullable()->index();
                $table->string('phone')->nullable();
            }
        });

        Schema::table('reservations', function (Blueprint $table): void {
            if (! Schema::hasColumn('reservations', 'guest_id')) {
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->string('booking_code')->nullable()->unique();
                $table->date('check_in')->nullable();
                $table->date('check_out')->nullable();
                $table->unsignedTinyInteger('guest_count')->default(1);
                $table->string('status')->default('pending');
                $table->time('checkin_time')->nullable();
                $table->time('checkout_time')->nullable();
                $table->text('notes')->nullable();
                $table->index(['status', 'check_in', 'check_out']);
            }
        });

        Schema::table('reservation_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('reservation_items', 'reservation_id')) {
                $table->foreignId('reservation_id')->nullable()->constrained()->cascadeOnDelete();
                $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('room_type_id')->nullable()->constrained()->nullOnDelete();
                $table->string('room_name')->nullable();
                $table->decimal('price_per_night', 12, 2)->default(0);
                $table->unsignedSmallInteger('nights')->default(1);
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->index('room_id');
            }
        });

        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'reservation_id')) {
                $table->foreignId('reservation_id')->nullable()->constrained()->nullOnDelete();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('method')->nullable();
                $table->string('status')->default('pending');
                $table->string('reference')->nullable();
                $table->timestamp('verified_at')->nullable();
            }
        });

        Schema::table('reviews', function (Blueprint $table): void {
            if (! Schema::hasColumn('reviews', 'room_type_id')) {
                $table->foreignId('room_type_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('comment')->nullable();
                $table->boolean('is_approved')->default(false);
            }
        });

        Schema::table('menu_categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('menu_categories', 'name')) {
                $table->string('name')->nullable();
                $table->string('slug')->nullable()->unique();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
            }
        });

        Schema::table('menu_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('menu_items', 'menu_category_id')) {
                $table->foreignId('menu_category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name')->nullable();
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->string('image')->nullable();
                $table->boolean('is_available')->default(true);
            }
        });

        Schema::table('cafe_orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('cafe_orders', 'guest_name')) {
                $table->string('guest_name')->nullable();
                $table->string('room_number')->nullable();
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->string('payment_method')->nullable();
                $table->string('payment_status')->default('pending');
                $table->string('status')->default('pending');
            }
        });

        Schema::table('cafe_order_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('cafe_order_items', 'cafe_order_id')) {
                $table->foreignId('cafe_order_id')->nullable()->constrained()->cascadeOnDelete();
                $table->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
                $table->string('item_name')->nullable();
                $table->decimal('unit_price', 12, 2)->default(0);
                $table->unsignedSmallInteger('quantity')->default(1);
                $table->decimal('subtotal', 12, 2)->default(0);
            }
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            if (! Schema::hasColumn('contact_messages', 'name')) {
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->text('message')->nullable();
                $table->timestamp('read_at')->nullable();
            }
        });

        Schema::table('hotel_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('hotel_settings', 'key')) {
                $table->string('key')->nullable()->unique();
                $table->text('value')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table): void {
            $table->dropUnique(['key']);
            $table->dropColumn(['key', 'value']);
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropColumn(['name', 'email', 'message', 'read_at']);
        });

        Schema::table('cafe_order_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('cafe_order_id');
            $table->dropConstrainedForeignId('menu_item_id');
            $table->dropColumn(['item_name', 'unit_price', 'quantity', 'subtotal']);
        });

        Schema::table('cafe_orders', function (Blueprint $table): void {
            $table->dropColumn(['guest_name', 'room_number', 'total_amount', 'payment_method', 'payment_status', 'status']);
        });

        Schema::table('menu_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('menu_category_id');
            $table->dropColumn(['name', 'description', 'price', 'image', 'is_available']);
        });

        Schema::table('menu_categories', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn(['name', 'slug', 'sort_order', 'is_active']);
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('room_type_id');
            $table->dropConstrainedForeignId('guest_id');
            $table->dropColumn(['rating', 'comment', 'is_approved']);
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reservation_id');
            $table->dropColumn(['amount', 'method', 'status', 'reference', 'verified_at']);
        });

        Schema::table('reservation_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reservation_id');
            $table->dropConstrainedForeignId('room_id');
            $table->dropConstrainedForeignId('room_type_id');
            $table->dropIndex(['room_id']);
            $table->dropColumn(['room_name', 'price_per_night', 'nights', 'subtotal']);
        });

        Schema::table('reservations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('guest_id');
            $table->dropUnique(['booking_code']);
            $table->dropIndex(['status', 'check_in', 'check_out']);
            $table->dropColumn(['booking_code', 'check_in', 'check_out', 'guest_count', 'status', 'checkin_time', 'checkout_time', 'notes']);
        });

        Schema::table('guests', function (Blueprint $table): void {
            $table->dropIndex(['email']);
            $table->dropColumn(['name', 'email', 'phone']);
        });

        Schema::table('room_type_amenity', function (Blueprint $table): void {
            $table->dropUnique(['room_type_id', 'amenity_id']);
            $table->dropConstrainedForeignId('room_type_id');
            $table->dropConstrainedForeignId('amenity_id');
        });

        Schema::table('amenities', function (Blueprint $table): void {
            $table->dropUnique(['name']);
            $table->dropColumn(['name', 'icon', 'category']);
        });

        Schema::table('room_images', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('room_type_id');
            $table->dropColumn(['path', 'alt', 'sort_order']);
        });

        Schema::table('rooms', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('room_type_id');
            $table->dropUnique(['room_number']);
            $table->dropColumn(['room_number', 'status']);
        });

        Schema::table('room_types', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'name', 'slug', 'type', 'description', 'price', 'original_price', 'image', 'bed',
                'capacity', 'size', 'rating_score', 'rating_word', 'reviews', 'distance',
                'is_featured', 'is_active', 'sort_order',
            ]);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('role');
        });
    }
};
