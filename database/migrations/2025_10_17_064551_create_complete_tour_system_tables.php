<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SUPER ADMINS
        Schema::create('super_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name', 200);
            $table->string('phone', 50)->nullable();
            $table->timestamps();
        });

        // ADMINS
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('department', 200)->nullable();
            $table->string('phone', 50)->nullable();
            $table->timestamps();
        });

        // LOCATIONS
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->unique();
            $table->enum('type', ['mountain', 'diving', 'general'])->default('general');
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // GUIDES
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->enum('license_type', ['climbing', 'diving', 'general']);
            $table->string('license_file')->nullable();
            $table->decimal('price_per_group', 12, 2);
            $table->integer('max_guests')->default(4);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        // GUIDE SERVICES
        Schema::create('guide_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->string('service_name', 200);
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['guide_id', 'service_name'], 'guide_services_unique');
        });

        // HOTELS
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->text('address')->nullable();
            $table->boolean('partner_external')->default(false);
            $table->string('contact_phone', 50)->nullable();
            $table->string('email', 200)->nullable();
            $table->foreignId('admin_user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        // HOTEL ADMINS
        Schema::create('hotel_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->nullOnDelete();
            $table->string('phone', 50)->nullable();
            $table->timestamps();
        });

        // HOTEL ROOM TYPES
        Schema::create('hotel_room_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->string('name', 200);
            $table->decimal('base_price', 12, 2);
            $table->integer('capacity')->default(2);
            $table->timestamps();
            $table->unique(['hotel_id', 'name']);
        });

        // HOTEL RATES
        Schema::create('hotel_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained('hotel_room_types')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('price', 12, 2);
            $table->timestamps();
        });

        // HOTEL AVAILABILITY
        Schema::create('hotel_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained('hotel_room_types')->cascadeOnDelete();
            $table->date('date');
            $table->integer('available_rooms');
            $table->timestamps();
            $table->unique(['room_type_id', 'date']);
        });

        // GUEST PROFILES
        Schema::create('guest_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name', 200);
            $table->string('ktp_number', 100);
            $table->date('date_of_birth')->nullable();
            $table->text('medical_history')->nullable();
            $table->string('health_certificate_file')->nullable();
            $table->string('emergency_contact', 200)->nullable();
            $table->timestamps();
        });

        // RESERVATIONS
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->integer('guest_count')->default(1);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'partial_paid', 'paid'])->default('pending');
            $table->timestamps();
            $table->index(['start_date', 'end_date']);
        });

        // RESERVATION GUIDES
        Schema::create('reservation_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['reservation_id', 'guide_id']);
        });

        // RESERVATION GUIDE SERVICES
        Schema::create('reservation_guide_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_guide_id')->constrained('reservation_guides')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('guide_services')->cascadeOnDelete();
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['reservation_guide_id', 'service_id'], 'resv_guide_services_unique');
        });

        // HOTEL BOOKINGS
        Schema::create('hotel_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('room_type_id')->constrained('hotel_room_types')->cascadeOnDelete();
            $table->date('check_in');
            $table->date('check_out');
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->index(['room_type_id', 'check_in', 'check_out']);
        });

        // PORTERS
        Schema::create('porters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->decimal('daily_rate', 12, 2);
            $table->timestamps();
        });

        // RESERVATION PORTERS
        Schema::create('reservation_porters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('porter_id')->constrained('porters')->cascadeOnDelete();
            $table->integer('days');
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['reservation_id', 'porter_id']);
        });

        // BOATS
        Schema::create('boats', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name', 200);
            $table->string('boat_name', 200)->nullable();
            $table->integer('capacity');
            $table->decimal('price_per_day', 12, 2);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        // RESERVATION BOATS
        Schema::create('reservation_boats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->integer('days');
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['reservation_id', 'boat_id']);
        });

        // PAYMENTS
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['bank_transfer', 'credit_card', 'cash']);
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('external_ref', 191)->nullable()->unique();
            $table->timestamps();
            $table->index(['reservation_id', 'status']);
        });

        // PAYMENT ALLOCATIONS
        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('reservation_guide_id')->nullable()->constrained('reservation_guides')->nullOnDelete();
            $table->foreignId('hotel_booking_id')->nullable()->constrained('hotel_bookings')->nullOnDelete();
            $table->foreignId('reservation_boat_id')->nullable()->constrained('reservation_boats')->nullOnDelete();
            $table->foreignId('reservation_porter_id')->nullable()->constrained('reservation_porters')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->timestamps();
        });

        // INSTITUTIONS
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('email', 200);
            $table->timestamps();
        });

        // EMERGENCY NOTIFICATIONS
        Schema::create('emergency_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->boolean('sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        // MEDIA GALLERY
        Schema::create('media_gallery', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('type', ['photo', 'video']);
            $table->string('file_url', 255);
            $table->text('description')->nullable();
            $table->string('social_facebook', 200)->nullable();
            $table->string('social_instagram', 200)->nullable();
            $table->string('social_xtwitter', 200)->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->index(['published', 'created_at']);
        });

        // CHECK CONSTRAINTS
        DB::statement("ALTER TABLE guides ADD CONSTRAINT chk_guides_price_nonneg CHECK (price_per_group >= 0)");
        DB::statement("ALTER TABLE guides ADD CONSTRAINT chk_guides_max_guests CHECK (max_guests >= 1)");
        DB::statement("ALTER TABLE hotel_room_types ADD CONSTRAINT chk_room_base_price_nonneg CHECK (base_price >= 0)");
        DB::statement("ALTER TABLE hotel_rates ADD CONSTRAINT chk_rates_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE hotel_rates ADD CONSTRAINT chk_rates_dates CHECK (start_date <= end_date)");
        DB::statement("ALTER TABLE hotel_availability ADD CONSTRAINT chk_avail_nonneg CHECK (available_rooms >= 0)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT chk_resv_guest_count CHECK (guest_count >= 1)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT chk_resv_dates CHECK (start_date <= end_date)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT chk_resv_total_nonneg CHECK (total_amount >= 0)");
        DB::statement("ALTER TABLE hotel_bookings ADD CONSTRAINT chk_hb_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE hotel_bookings ADD CONSTRAINT chk_hb_dates CHECK (check_in < check_out)");
        DB::statement("ALTER TABLE porters ADD CONSTRAINT chk_porter_rate_nonneg CHECK (daily_rate >= 0)");
        DB::statement("ALTER TABLE reservation_porters ADD CONSTRAINT chk_rp_days_pos CHECK (days > 0)");
        DB::statement("ALTER TABLE reservation_porters ADD CONSTRAINT chk_rp_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE boats ADD CONSTRAINT chk_boat_capacity_pos CHECK (capacity > 0)");
        DB::statement("ALTER TABLE boats ADD CONSTRAINT chk_boat_rate_nonneg CHECK (price_per_day >= 0)");
        DB::statement("ALTER TABLE reservation_boats ADD CONSTRAINT chk_rb_days_pos CHECK (days > 0)");
        DB::statement("ALTER TABLE reservation_boats ADD CONSTRAINT chk_rb_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE reservation_guides ADD CONSTRAINT chk_rg_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE reservation_guide_services ADD CONSTRAINT chk_rgs_price_nonneg CHECK (price >= 0)");
        DB::statement("ALTER TABLE payments ADD CONSTRAINT chk_pay_amount_pos CHECK (amount > 0)");
        DB::statement("ALTER TABLE payment_allocations ADD CONSTRAINT chk_pa_amount_pos CHECK (amount > 0)");
        DB::statement("
            ALTER TABLE payment_allocations ADD CONSTRAINT chk_pa_one_target CHECK (
                ((reservation_guide_id IS NOT NULL) + (hotel_booking_id IS NOT NULL) + 
                 (reservation_boat_id IS NOT NULL) + (reservation_porter_id IS NOT NULL)) = 1
            )
        ");

        // STORED PROCEDURE
        DB::unprepared("DROP PROCEDURE IF EXISTS calculate_reservation_total_v3");
        DB::unprepared("
            CREATE PROCEDURE calculate_reservation_total_v3(IN p_reservation_id BIGINT)
            BEGIN
                DECLARE v_total DECIMAL(14,2) DEFAULT 0;
                DECLARE v_guides DECIMAL(14,2) DEFAULT 0;
                DECLARE v_guide_services DECIMAL(14,2) DEFAULT 0;
                DECLARE v_porters DECIMAL(14,2) DEFAULT 0;
                DECLARE v_boats DECIMAL(14,2) DEFAULT 0;
                DECLARE v_hotels DECIMAL(14,2) DEFAULT 0;

                SELECT COALESCE(SUM(price),0) INTO v_guides 
                FROM reservation_guides WHERE reservation_id = p_reservation_id;

                SELECT COALESCE(SUM(rgs.price),0) INTO v_guide_services 
                FROM reservation_guide_services rgs 
                JOIN reservation_guides rg ON rgs.reservation_guide_id = rg.id 
                WHERE rg.reservation_id = p_reservation_id;

                SELECT COALESCE(SUM(price),0) INTO v_porters 
                FROM reservation_porters WHERE reservation_id = p_reservation_id;

                SELECT COALESCE(SUM(price),0) INTO v_boats 
                FROM reservation_boats WHERE reservation_id = p_reservation_id;

                SELECT COALESCE(SUM(price),0) INTO v_hotels 
                FROM hotel_bookings WHERE reservation_id = p_reservation_id;

                SET v_total = v_guides + v_guide_services + v_porters + v_boats + v_hotels;

                UPDATE reservations SET total_amount = v_total WHERE id = p_reservation_id;
            END
        ");

        // TRIGGERS: AUTO-RECALC TOTAL
        DB::unprepared("CREATE TRIGGER trg_rg_ai AFTER INSERT ON reservation_guides FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rg_au AFTER UPDATE ON reservation_guides FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rg_ad AFTER DELETE ON reservation_guides FOR EACH ROW CALL calculate_reservation_total_v3(OLD.reservation_id)");
        
        DB::unprepared("CREATE TRIGGER trg_rgs_ai AFTER INSERT ON reservation_guide_services FOR EACH ROW BEGIN DECLARE v_resv_id BIGINT; SELECT reservation_id INTO v_resv_id FROM reservation_guides WHERE id = NEW.reservation_guide_id; CALL calculate_reservation_total_v3(v_resv_id); END");
        DB::unprepared("CREATE TRIGGER trg_rgs_au AFTER UPDATE ON reservation_guide_services FOR EACH ROW BEGIN DECLARE v_resv_id BIGINT; SELECT reservation_id INTO v_resv_id FROM reservation_guides WHERE id = NEW.reservation_guide_id; CALL calculate_reservation_total_v3(v_resv_id); END");
        DB::unprepared("CREATE TRIGGER trg_rgs_ad AFTER DELETE ON reservation_guide_services FOR EACH ROW BEGIN DECLARE v_resv_id BIGINT; SELECT reservation_id INTO v_resv_id FROM reservation_guides WHERE id = OLD.reservation_guide_id; CALL calculate_reservation_total_v3(v_resv_id); END");
        
        DB::unprepared("CREATE TRIGGER trg_rp_ai AFTER INSERT ON reservation_porters FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rp_au AFTER UPDATE ON reservation_porters FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rp_ad AFTER DELETE ON reservation_porters FOR EACH ROW CALL calculate_reservation_total_v3(OLD.reservation_id)");
        
        DB::unprepared("CREATE TRIGGER trg_rb_ai AFTER INSERT ON reservation_boats FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rb_au AFTER UPDATE ON reservation_boats FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_rb_ad AFTER DELETE ON reservation_boats FOR EACH ROW CALL calculate_reservation_total_v3(OLD.reservation_id)");
        
        DB::unprepared("CREATE TRIGGER trg_hb_ai AFTER INSERT ON hotel_bookings FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_hb_au AFTER UPDATE ON hotel_bookings FOR EACH ROW CALL calculate_reservation_total_v3(NEW.reservation_id)");
        DB::unprepared("CREATE TRIGGER trg_hb_ad AFTER DELETE ON hotel_bookings FOR EACH ROW CALL calculate_reservation_total_v3(OLD.reservation_id)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers first
        DB::unprepared("DROP TRIGGER IF EXISTS trg_hb_ad");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_hb_au");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_hb_ai");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rb_ad");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rb_au");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rb_ai");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rp_ad");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rp_au");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rp_ai");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rgs_ad");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rgs_au");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rgs_ai");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rg_ad");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rg_au");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_rg_ai");
        
        // Drop stored procedure
        DB::unprepared("DROP PROCEDURE IF EXISTS calculate_reservation_total_v3");
        
        // Drop tables in reverse order
        Schema::dropIfExists('media_gallery');
        Schema::dropIfExists('emergency_notifications');
        Schema::dropIfExists('institutions');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('reservation_boats');
        Schema::dropIfExists('boats');
        Schema::dropIfExists('reservation_porters');
        Schema::dropIfExists('porters');
        Schema::dropIfExists('hotel_bookings');
        Schema::dropIfExists('reservation_guide_services');
        Schema::dropIfExists('reservation_guides');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('guest_profiles');
        Schema::dropIfExists('hotel_availability');
        Schema::dropIfExists('hotel_rates');
        Schema::dropIfExists('hotel_room_types');
        Schema::dropIfExists('hotel_admins');
        Schema::dropIfExists('hotels');
        Schema::dropIfExists('guide_services');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('super_admins');
    }
};