<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name', 20)->unique();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('email', 100)->unique();
            $t->string('password');
            $t->foreignId('role_id')->constrained();
            $t->rememberToken();
            $t->timestamps();
        });

        // Bawaan Laravel, dipakai untuk login
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });

        Schema::create('disasters', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('type', 60);
            $t->string('location', 150);
            $t->date('event_date');
            $t->integer('victim_count')->default(0);
            $t->enum('damage_level', ['Ringan', 'Sedang', 'Berat'])->default('Sedang');
            $t->string('photo')->nullable();
            $t->text('description')->nullable();
            $t->enum('status', ['Menunggu', 'Aktif', 'Siaga', 'Selesai'])->default('Menunggu');
            $t->boolean('is_verified')->default(false);
            $t->string('reporter_name', 100)->nullable();
            $t->string('reporter_phone', 20)->nullable();
            $t->timestamps();
        });

        Schema::create('victims', function (Blueprint $t) {
            $t->id();
            $t->foreignId('disaster_id')->constrained()->cascadeOnDelete();
            $t->string('name', 100);
            $t->string('shelter_location', 150)->nullable();
            $t->enum('health_condition', ['Ringan', 'Sedang', 'Berat'])->default('Ringan');
            $t->timestamps();
        });

        Schema::create('donation_campaigns', function (Blueprint $t) {
            $t->id();
            $t->foreignId('disaster_id')->constrained()->cascadeOnDelete();
            $t->decimal('target_amount', 15, 0);
            $t->boolean('is_open')->default(true);
            $t->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60);
            $t->string('account_info', 150)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('donations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('donation_campaigns');
            $t->foreignId('user_id')->nullable()->constrained();
            $t->string('donor_name', 100)->default('Hamba Allah');
            $t->decimal('amount', 15, 0);
            $t->foreignId('payment_method_id')->constrained();
            $t->enum('status', ['Menunggu', 'Berhasil', 'Gagal'])->default('Menunggu');
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->timestamps();
        });

        Schema::create('volunteers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained();
            $t->string('name', 100);
            $t->string('phone', 20);
            $t->string('domicile', 100)->nullable();
            $t->string('aid_type', 60)->nullable();
            $t->string('skill', 100)->nullable();
            $t->enum('status', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $t->timestamps();
        });

        Schema::create('volunteer_tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('volunteer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('disaster_id')->constrained()->cascadeOnDelete();
            $t->string('task', 150)->nullable();
            $t->foreignId('assigned_by')->constrained('users');
            $t->timestamps();
        });

        Schema::create('aid_inventory', function (Blueprint $t) {
            $t->id();
            $t->string('item_name', 100);
            $t->string('unit', 20)->nullable();
            $t->integer('quantity_in');
            $t->string('source', 100)->nullable();
            $t->date('received_at')->nullable();
            $t->timestamps();
        });

        Schema::create('aid_distributions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('disaster_id')->constrained();
            $t->foreignId('inventory_id')->constrained('aid_inventory');
            $t->foreignId('victim_id')->nullable()->constrained();
            $t->integer('quantity');
            $t->decimal('fund_used', 15, 0)->default(0);
            $t->foreignId('officer_id')->constrained('users');
            $t->string('evidence')->nullable();
            $t->enum('status', ['Dikirim', 'Diterima'])->default('Dikirim');
            $t->date('distributed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->string('title', 150);
            $t->enum('type', ['Dana', 'Penyaluran', 'Kegiatan'])->nullable();
            $t->foreignId('disaster_id')->nullable()->constrained();
            $t->text('content')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users');
            $t->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable();
            $t->string('action', 200)->nullable();
            $t->timestamps();
        });

        DB::statement("CREATE OR REPLACE VIEW v_fund_summary AS
            SELECT d.id disaster_id,
              (SELECT COALESCE(SUM(o.amount),0) FROM donations o
                 JOIN donation_campaigns c ON c.id = o.campaign_id
                 WHERE c.disaster_id = d.id AND o.status = 'Berhasil') collected,
              (SELECT COALESCE(SUM(x.fund_used),0) FROM aid_distributions x
                 WHERE x.disaster_id = d.id) distributed
            FROM disasters d");

        DB::statement("CREATE OR REPLACE VIEW v_stock AS
            SELECT i.id, i.item_name, i.quantity_in - COALESCE(SUM(x.quantity),0) stock
            FROM aid_inventory i
            LEFT JOIN aid_distributions x ON x.inventory_id = i.id
            GROUP BY i.id, i.item_name, i.quantity_in");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_fund_summary');
        DB::statement('DROP VIEW IF EXISTS v_stock');

        foreach ([
            'activity_logs', 'reports', 'aid_distributions', 'aid_inventory',
            'volunteer_tasks', 'volunteers', 'donations', 'payment_methods',
            'donation_campaigns', 'victims', 'disasters', 'sessions',
            'password_reset_tokens', 'users', 'roles',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};