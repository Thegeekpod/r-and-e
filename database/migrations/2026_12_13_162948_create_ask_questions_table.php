<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ask_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->text('answer');
            $table->string('page_scope', 50)->default('all');
            $table->string('keywords', 500)->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'page_scope']);
        });

        $now = now();
        DB::table('ask_questions')->insert([
            [
                'question'    => 'What do we do?',
                'answer'      => 'Roy Infinity Edge Consulting provides end-to-end expertise across three core pillars: Finance & Taxation (GST, ITR, Audit, Business Compliance & EDGE Accounts Network), Education Consultancy (career counseling, college selection & admission guidance), and Job Placement Services (connecting skilled professionals with top healthcare and corporate employers).',
                'page_scope'  => 'all',
                'keywords'    => 'what we do, services, consulting, roy infinity, finance, education, placement',
                'order'       => 1,
                'is_active'   => true,
                'views_count' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'question'    => 'What financial and taxation services do you offer?',
                'answer'      => 'We handle GST registration and monthly/annual filings, Income Tax Return (ITR) filing for individuals and businesses, TDS compliance, statutory & internal audits, company incorporation, accounting/bookkeeping, and business advisory.',
                'page_scope'  => 'all',
                'keywords'    => 'gst, itr, tax, finance, audit, accounting, registration, compliance',
                'order'       => 2,
                'is_active'   => true,
                'views_count' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'question'    => 'How does your college admission and education consultancy work?',
                'answer'      => 'Our education counselors evaluate your academic background, career goals, and budget to shortlist the right universities and courses. We guide you through applications, documentation, entrance counseling, and end-to-end admission support.',
                'page_scope'  => 'education',
                'keywords'    => 'college, admission, course, university, study, student, counseling, degree',
                'order'       => 3,
                'is_active'   => true,
                'views_count' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'question'    => 'How can I apply for jobs or placement assistance?',
                'answer'      => 'Visit our Jobs portal or Placement page to browse active openings in Healthcare, Corporate, Finance, and Operations. You can apply directly online by submitting your resume and contact details, and our recruitment team will connect with you.',
                'page_scope'  => 'all',
                'keywords'    => 'job, placement, career, resume, apply, hiring, vacancy, recruitment',
                'order'       => 4,
                'is_active'   => true,
                'views_count' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'question'    => 'How can I contact your team for a consultation?',
                'answer'      => 'You can reach us via our Contact Us page, submit a quick callback request from the popup form, or call/email our office directly during business hours for personalized consultation.',
                'page_scope'  => 'contact',
                'keywords'    => 'contact, phone, email, office, address, callback, consultation',
                'order'       => 5,
                'is_active'   => true,
                'views_count' => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ask_questions');
    }
};
