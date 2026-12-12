<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 32)->default('note');
            $table->string('summary');
            $table->text('details')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('lead_email_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->longText('body');
            $table->string('status', 32)->default('pending_approval')->index();
            $table->string('ai_model', 80)->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('readiness_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('company')->nullable();
            $table->json('answers');
            $table->json('category_scores');
            $table->unsignedTinyInteger('total_score');
            $table->string('maturity_level', 40);
            $table->json('recommendations');
            $table->string('report_token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('roi_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('calculator_type', 32);
            $table->string('email')->nullable();
            $table->string('company')->nullable();
            $table->json('inputs');
            $table->json('results');
            $table->timestamps();
        });

        Schema::create('consultation_slots', function (Blueprint $table) {
            $table->id();
            $table->date('slot_date')->index();
            $table->string('start_time', 16);
            $table->string('end_time', 16);
            $table->string('timezone', 64)->default('Asia/Dhaka');
            $table->boolean('is_booked')->default(false)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_slot_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 40)->nullable();
            $table->string('company')->nullable();
            $table->text('topic');
            $table->string('meeting_url')->nullable();
            $table->string('status', 32)->default('confirmed')->index();
            $table->string('confirmation_token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 40)->unique();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 40)->nullable();
            $table->string('company')->nullable();
            $table->json('service_ids')->nullable();
            $table->text('project_scope');
            $table->string('budget_range', 80)->nullable();
            $table->string('timeline', 80)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->decimal('estimated_amount', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_number', 40)->unique();
            $table->foreignId('quote_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->longText('executive_summary');
            $table->json('scope_items');
            $table->json('deliverables')->nullable();
            $table->string('timeline_summary')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('currency', 8)->default('USD');
            $table->date('valid_until')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 40)->unique();
            $table->foreignId('proposal_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->longText('body_html');
            $table->decimal('value_amount', 12, 2)->default(0);
            $table->string('currency', 8)->default('USD');
            $table->string('status', 32)->default('draft')->index();
            $table->string('signed_by_name')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->string('signed_ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('name');
            $table->json('subject');
            $table->json('body_html');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sms_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('name');
            $table->json('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_templates');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('proposals');
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('consultation_slots');
        Schema::dropIfExists('roi_calculations');
        Schema::dropIfExists('readiness_assessments');
        Schema::dropIfExists('lead_email_drafts');
        Schema::dropIfExists('lead_activities');
    }
};
