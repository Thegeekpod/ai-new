<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [PageController::class, 'home'])->name('home');

// About Us
Route::get('/about', [PageController::class, 'about'])->name('about');

// Services
Route::prefix('services')->group(function () {
    Route::get('/', [PageController::class, 'services'])->name('services');
    Route::get('/ai-strategy-consulting', [PageController::class, 'serviceStrategy'])->name('services.strategy');
});

// Solutions
Route::prefix('solutions')->group(function () {
    Route::get('/', [PageController::class, 'solutions'])->name('solutions');
    Route::get('/ai-customer-support', [PageController::class, 'solutionCustomerSupport'])->name('solutions.customer-support');
    Route::get('/customer-support', [PageController::class, 'solutionCustomerSupport']);
    
    // Sub-solutions aliases to prevent dead links
    Route::get('/ai-document-processing', function () {
        return redirect()->route('solutions', ['#document-processing']);
    })->name('solutions.document-processing');

    Route::get('/business-process-automation', function () {
        return redirect()->route('solutions', ['#process-automation']);
    })->name('solutions.process-automation');

    Route::get('/ai-sales-automation', function () {
        return redirect()->route('solutions', ['#sales-automation']);
    })->name('solutions.sales-automation');

    Route::get('/ai-voice-assistants', function () {
        return redirect()->route('solutions', ['#voice-assistants']);
    })->name('solutions.voice-assistants');
});

// Industries
Route::prefix('industries')->group(function () {
    Route::get('/', [PageController::class, 'industries'])->name('industries');
    Route::get('/healthcare-life-sciences', [PageController::class, 'industryHealthcare'])->name('industries.healthcare');
    Route::get('/ecommerce-retail', [PageController::class, 'industryEcommerce'])->name('industries.ecommerce');
});

// Case Studies
Route::prefix('case-studies')->group(function () {
    Route::get('/', [PageController::class, 'caseStudies'])->name('case-studies');
    Route::get('/autonomous-financial-underwriting', [PageController::class, 'caseStudyUnderwriting'])->name('case-studies.underwriting');
});
Route::get('/work', function () {
    return redirect()->route('case-studies');
})->name('work');

// Technology
Route::prefix('technology')->group(function () {
    Route::get('/', [PageController::class, 'technology'])->name('technology');
    Route::get('/langgraph-architecture', [PageController::class, 'technologyLanggraph'])->name('technology.langgraph');
});
Route::get('/tech-stack', function () {
    return redirect()->route('technology');
})->name('tech-stack');

// Insights & Articles
Route::prefix('insights')->group(function () {
    Route::get('/', [PageController::class, 'insights'])->name('insights');
    Route::get('/why-80-percent-of-enterprise-rag-systems-fail', [PageController::class, 'articleRagFail'])->name('insights.rag-systems-fail');
    Route::get('/why-80-of-enterprise-rag-systems-fail-in-production', [PageController::class, 'articleRagFail']);
});

// Contact & Consultations
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [PageController::class, 'submitContact'])->name('contact.submit');
Route::post('/consultation/book', [PageController::class, 'bookConsultation'])->name('consultation.book');

// Legal & Policies
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/data-security', [PageController::class, 'security'])->name('security');
