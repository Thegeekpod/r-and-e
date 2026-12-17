<?php

use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\AskQuestionController as AdminAskQuestionController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\ContactContentController as AdminContactContentController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EdgeNetworkSubmissionController as AdminEdgeNetworkSubmissionController;
use App\Http\Controllers\Admin\EducationController as AdminEducationController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\JobApplicationController as AdminJobApplicationController;
use App\Http\Controllers\Admin\JobCategoryController as AdminJobCategoryController;
use App\Http\Controllers\Admin\JobPostingController as AdminJobPostingController;
use App\Http\Controllers\Admin\LegalContentController as AdminLegalContentController;
use App\Http\Controllers\Admin\PageStatusController as AdminPageStatusController;
use App\Http\Controllers\Admin\PlacementController as AdminPlacementController;
use App\Http\Controllers\Admin\QuickLeadController as AdminQuickLeadController;
use App\Http\Controllers\Admin\SeoSettingController as AdminSeoSettingController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SitemapController as AdminSitemapController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public Sitemap XML
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');

// Public Front-End Page Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/finance', [PageController::class, 'finance'])->name('finance');
Route::get('/education', [PageController::class, 'education'])->name('education');
Route::get('/placement', [PageController::class, 'placement'])->name('placement');
Route::get('/jobs', [PageController::class, 'allJobs'])->name('jobs.index');
Route::get('/jobs/{slug}', [PageController::class, 'showJob'])->name('jobs.show');

Route::post('/jobs/{job}/apply', [PageController::class, 'applyJob'])->name('jobs.apply');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Blog & Articles Front-End Routes
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/category/{slug}', [PageController::class, 'blogCategory'])->name('blog.category');
Route::get('/blog/{slug}', [PageController::class, 'showBlogPost'])->name('blog.show');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');

// Legal / Licence Pages
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/copyright', [PageController::class, 'copyright'])->name('copyright');

// EDGE Accounts Network Form Submissions
Route::post('/edge-network/submit', [PageController::class, 'submitEdgeNetwork'])->name('edge-network.submit');

// Global Popup Quick Lead Submission
Route::post('/quick-lead/submit', [PageController::class, 'submitQuickLead'])->name('quick-lead.submit');

// Ask Question Widget Tracking & Unanswered Query Submission
Route::post('/ask-questions/{askQuestion}/view', [PageController::class, 'trackAskQuestionView'])->name('ask-questions.view');
Route::post('/ask-questions/submit-query', [PageController::class, 'submitAskQuestionQuery'])->name('ask-questions.submitQuery');


// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Page Status & Visibility Controller
        Route::get('/pages', [AdminPageStatusController::class, 'index'])->name('pages.index');
        Route::post('/pages', [AdminPageStatusController::class, 'update'])->name('pages.update');

        // Contact Messages & Inquiries
        Route::get('/contacts', [AdminContactMessageController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [AdminContactMessageController::class, 'show'])->name('contacts.show');
        Route::post('/contacts/{contact}/toggle-read', [AdminContactMessageController::class, 'toggleRead'])->name('contacts.toggleRead');
        Route::delete('/contacts/{contact}', [AdminContactMessageController::class, 'destroy'])->name('contacts.destroy');

        // Home Page Content Editor
        Route::get('/home-content', [AdminHomeController::class, 'index'])->name('home.index');
        Route::post('/home-content', [AdminHomeController::class, 'update'])->name('home.update');

        // Finance Page Content Editor
        Route::get('/finance-content', [AdminFinanceController::class, 'index'])->name('finance.index');
        Route::post('/finance-content', [AdminFinanceController::class, 'update'])->name('finance.update');

        // Education Page Content Editor
        Route::get('/education-content', [AdminEducationController::class, 'index'])->name('education.index');
        Route::post('/education-content', [AdminEducationController::class, 'update'])->name('education.update');

        // Placement Page Content Editor
        Route::get('/placement-content', [AdminPlacementController::class, 'index'])->name('placement.index');
        Route::post('/placement-content', [AdminPlacementController::class, 'update'])->name('placement.update');

        // About Us Page Content Editor
        Route::get('/about-content', [AdminAboutController::class, 'index'])->name('about.index');
        Route::post('/about-content', [AdminAboutController::class, 'update'])->name('about.update');

        // Contact Us Page Content Editor
        Route::get('/contact-content', [AdminContactContentController::class, 'index'])->name('contact-content.index');
        Route::post('/contact-content', [AdminContactContentController::class, 'update'])->name('contact-content.update');

        // Privacy Policy & Copyright Pages Content Editor
        Route::get('/legal-content', [AdminLegalContentController::class, 'index'])->name('legal-content.index');
        Route::post('/legal-content', [AdminLegalContentController::class, 'update'])->name('legal-content.update');


        // Job Postings Management
        Route::resource('jobs', AdminJobPostingController::class)->except(['show']);

        // Job Categories Management (CRUD)
        Route::resource('job-categories', AdminJobCategoryController::class)->except(['create', 'show', 'edit']);


        // Job Applications Management
        Route::get('/applications', [AdminJobApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [AdminJobApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{application}/status', [AdminJobApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
        Route::get('/applications/{application}/download-resume', [AdminJobApplicationController::class, 'downloadResume'])->name('applications.downloadResume');
        Route::delete('/applications/{application}', [AdminJobApplicationController::class, 'destroy'])->name('applications.destroy');

        // EDGE Accounts Network Management
        Route::get('/edge-network', [AdminEdgeNetworkSubmissionController::class, 'index'])->name('edge-network.index');
        Route::get('/edge-network/{submission}', [AdminEdgeNetworkSubmissionController::class, 'show'])->name('edge-network.show');
        Route::post('/edge-network/{submission}/status', [AdminEdgeNetworkSubmissionController::class, 'updateStatus'])->name('edge-network.updateStatus');
        Route::post('/edge-network/{submission}/toggle-read', [AdminEdgeNetworkSubmissionController::class, 'toggleRead'])->name('edge-network.toggleRead');
        Route::get('/edge-network/{submission}/download/{fileType}', [AdminEdgeNetworkSubmissionController::class, 'downloadFile'])->name('edge-network.downloadFile');
        Route::delete('/edge-network/{submission}', [AdminEdgeNetworkSubmissionController::class, 'destroy'])->name('edge-network.destroy');


        // Testimonials Management
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

        // Clients Management
        Route::resource('clients', AdminClientController::class)->except(['show', 'create', 'edit']);

        // Blog & Editorial Management
        Route::resource('blog-categories', AdminBlogCategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('blog-posts', AdminBlogPostController::class)->except(['show']);

        // Site SEO Management
        Route::resource('seo', AdminSeoSettingController::class)->except(['show']);

        // Sitemap Management
        Route::post('/sitemap/sync', [AdminSitemapController::class, 'sync'])->name('sitemap.sync');
        Route::post('/sitemap/xml', [AdminSitemapController::class, 'updateXml'])->name('sitemap.updateXml');
        Route::post('/sitemap/{sitemap}/toggle', [AdminSitemapController::class, 'toggle'])->name('sitemap.toggle');
        Route::resource('sitemap', AdminSitemapController::class)->except(['show']);

        // Ask Question (Q&A / FAQ) Management
        Route::get('/ask-questions/template', [AdminAskQuestionController::class, 'downloadTemplate'])->name('ask-questions.template');
        Route::post('/ask-questions/import', [AdminAskQuestionController::class, 'importCsv'])->name('ask-questions.import');
        Route::post('/ask-questions/{askQuestion}/toggle', [AdminAskQuestionController::class, 'toggle'])->name('ask-questions.toggle');
        Route::resource('ask-questions', AdminAskQuestionController::class)->except(['show']);

        // Footer FAQs Management
        Route::post('/brochures/chunk-upload', [App\Http\Controllers\Admin\BrochureChunkController::class, 'store'])->name('brochures.chunk');
        Route::post('/faqs/settings', [AdminFaqController::class, 'updateSettings'])->name('faqs.settings');
        Route::get('/faqs/bulk-edit', [AdminFaqController::class, 'bulkEdit'])->name('faqs.bulk-edit');
        Route::post('/faqs/bulk-update', [AdminFaqController::class, 'bulkUpdate'])->name('faqs.bulk-update');
        Route::post('/faqs/{faq}/toggle', [AdminFaqController::class, 'toggle'])->name('faqs.toggle');
        Route::resource('faqs', AdminFaqController::class)->except(['show']);

        // Quick Leads & Global Popup Leads Management
        Route::get('/quick-leads', [AdminQuickLeadController::class, 'index'])->name('quick-leads.index');
        Route::get('/quick-leads/{quickLead}', [AdminQuickLeadController::class, 'show'])->name('quick-leads.show');
        Route::post('/quick-leads/{quickLead}/toggle-read', [AdminQuickLeadController::class, 'toggleRead'])->name('quick-leads.toggleRead');
        Route::delete('/quick-leads/{quickLead}', [AdminQuickLeadController::class, 'destroy'])->name('quick-leads.destroy');
        Route::post('/quick-leads/settings', [AdminQuickLeadController::class, 'updateSettings'])->name('quick-leads.settings');

        // General Site Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
