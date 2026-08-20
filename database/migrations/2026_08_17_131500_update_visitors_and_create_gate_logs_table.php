<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('visitors', function (Blueprint $table) {
            if (!Schema::hasColumn('visitors', 'flat_id')) {
                $table->unsignedBigInteger('flat_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('visitors', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('flat_id');
            }
            if (!Schema::hasColumn('visitors', 'visitor_name')) {
                $table->string('visitor_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('visitors', 'phone')) {
                $table->string('phone')->nullable()->after('visitor_name');
            }
            if (!Schema::hasColumn('visitors', 'vehicle_number')) {
                $table->string('vehicle_number')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('visitors', 'gate_pass_code')) {
                $table->string('gate_pass_code')->nullable()->unique()->after('vehicle_number');
            }
            if (!Schema::hasColumn('visitors', 'valid_from')) {
                $table->dateTime('valid_from')->nullable()->after('gate_pass_code');
            }
            if (!Schema::hasColumn('visitors', 'valid_until')) {
                $table->dateTime('valid_until')->nullable()->after('valid_from');
            }
            if (!Schema::hasColumn('visitors', 'visit_date')) {
                $table->date('visit_date')->nullable()->after('valid_until');
            }
            if (!Schema::hasColumn('visitors', 'time_range')) {
                $table->string('time_range')->nullable()->after('visit_date');
            }
            if (!Schema::hasColumn('visitors', 'purpose')) {
                $table->string('purpose')->nullable()->after('time_range');
            }
            if (!Schema::hasColumn('visitors', 'entry_type')) {
                $table->string('entry_type')->default('Pre-Pass')->after('purpose');
            }
            if (!Schema::hasColumn('visitors', 'status')) {
                $table->string('status')->default('Approved')->after('entry_type');
            }
        });

        if (!Schema::hasTable('gate_logs')) {
            Schema::create('gate_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('visitor_id');
                $table->unsignedBigInteger('guard_id')->nullable();
                $table->string('gate_name')->default('Main Gate');
                $table->timestamp('entry_time')->nullable();
                $table->timestamp('exit_time')->nullable();
                $table->string('status')->default('Entered');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gate_logs');

        Schema::table('visitors', function (Blueprint $table) {
            $table->dropColumn([
                'flat_id',
                'user_id',
                'visitor_name',
                'phone',
                'vehicle_number',
                'gate_pass_code',
                'valid_from',
                'valid_until',
                'visit_date',
                'time_range',
                'purpose',
                'entry_type',
                'status',
            ]);
        });
    }
};
