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
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->text('answer');
            $table->string('page_scope', 50)->default('all');
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'page_scope']);
        });

        $now = now();
        DB::table('faqs')->insert([
            [
                'question'   => 'What services does Roy Infinity Edge Consulting provide?',
                'answer'     => 'Roy Infinity Edge Consulting operates across three integrated divisions: Vriddhi Edge (Finance, GST, Income Tax, Audits & Business Compliance), Siksha Pathik (Education Consultancy, Career Guidance & College Admissions), and Edge Hire (Healthcare & Corporate Recruitment and Job Placement).',
                'page_scope' => 'all',
                'order'      => 1,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'How can businesses and individuals get started with Finance & Taxation services?',
                'answer'     => 'You can book a consultation through our Contact Us page or request a callback via the consultation form. Our finance specialists assist with GST registration and monthly filings, ITR filing, TDS compliance, bookkeeping, company registration, and statutory audits.',
                'page_scope' => 'all',
                'order'      => 2,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'Do you offer end-to-end college admission and nursing counseling?',
                'answer'     => 'Yes. Through Siksha Pathik, we guide students from course and college shortlisting to INC/WBNC recognition checks, documentation, application support, and admission completion across partner institutions.',
                'page_scope' => 'all',
                'order'      => 3,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'How do job seekers apply for open positions through Edge Hire?',
                'answer'     => 'Browse active openings on our Placement or All Jobs pages, open any job listing to view requirements, and submit your resume directly online. Our recruitment team reviews applications and connects shortlisted candidates with employers.',
                'page_scope' => 'all',
                'order'      => 4,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question'   => 'What is the EDGE Accounts Network and who can join?',
                'answer'     => 'The EDGE Accounts Network connects verified accounting and taxation professionals with businesses seeking reliable on-demand financial expertise. Both accounting professionals and businesses can submit their profiles or requirements from our Finance page.',
                'page_scope' => 'all',
                'order'      => 5,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
