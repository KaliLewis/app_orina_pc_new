<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')
    ->name('home');

/*
|--------------------------------------------------------------------------
| Temporary sitemap routes
|--------------------------------------------------------------------------
|
| These routes provide the approved website structure while their final
| pages are being developed. Replace the closures with controllers later.
|
*/

Route::prefix('immigration')
    ->name('immigration.')
    ->group(function (): void {
        Route::view('/', 'pages.immigration')->name('index');

        Route::view('/family-immigration', 'pages.service-detail', [
            'title' => 'Family Immigration',
            'practice' => 'Immigration Law',
            'description' => 'Family-based immigration representation for clients seeking reunification and related United States immigration benefits.',
            'items' => [
                'Family-based petitions',
                'Reunification strategy',
                'Spouse, parent, child, and qualifying-relative matters',
                'Document and evidence planning',
                'Eligibility review',
                'Filing preparation and follow-up',
                'Requests for evidence and notices',
                'Consultation on timing and practical next steps',
            ],
        ])->name('family');

        Route::view('/adjustment-of-status', 'pages.service-detail', [
            'title' => 'Adjustment of Status',
            'practice' => 'Immigration Law',
            'description' => 'Guidance for eligible applicants seeking permanent residence from inside the United States.',
            'items' => [
                'Eligibility and admissibility review',
                'Application and supporting-document planning',
                'Family and employment-related coordination where applicable',
                'Interview preparation',
                'Requests for evidence and agency notices',
                'Status, timing, and travel-related issue spotting',
                'Permanent residence documentation review',
                'Practical next-step guidance after filing',
            ],
        ])->name('adjustment');

        Route::view('/naturalization', 'pages.service-detail', [
            'title' => 'Naturalization',
            'practice' => 'Immigration Law',
            'description' => 'Preparation and representation through the citizenship process, including eligibility review and interview preparation.',
            'items' => [
                'Citizenship eligibility review',
                'Residence and physical-presence analysis',
                'Good moral character issue spotting',
                'Application preparation',
                'Supporting records review',
                'Interview preparation',
                'Oath and post-approval next steps',
                'Follow-up on agency notices',
            ],
        ])->name('naturalization');

        Route::view('/humanitarian-immigration', 'pages.service-detail', [
            'title' => 'Humanitarian Immigration',
            'practice' => 'Immigration Law',
            'description' => 'Legal assistance for humanitarian and protection-based matters requiring careful fact development.',
            'items' => [
                'Humanitarian case assessment',
                'Protection-based legal strategy',
                'Fact development and supporting evidence',
                'Declaration and document planning',
                'Agency correspondence and follow-up',
                'Requests for evidence and notices',
                'Consultation on deadlines and urgent issues',
                'Referral coordination where a matter is outside scope',
            ],
        ])->name('humanitarian');

        Route::view('/consultation', 'pages.coming-soon', [
            'title' => 'Immigration Consultation',
            'practice' => 'immigration',
            'description' => 'Start here for family immigration, adjustment of status, naturalization, humanitarian immigration, and related immigration questions.',
        ])->name('consultation');
    });

Route::prefix('privacy-compliance')
    ->name('privacy-compliance.')
    ->group(function (): void {
        Route::view('/', 'pages.privacy-compliance')->name('index');

        Route::view('/data-privacy', 'pages.service-detail', [
            'title' => 'Data Privacy',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Privacy counsel for organizations handling personal information, regulated data, tracking technologies, and cross-border data issues.',
            'items' => [
                'United States state privacy laws',
                'Privacy program development',
                'Privacy policies and notices',
                'Consumer and data-subject request procedures',
                'Data mapping and data inventories',
                'Data retention and deletion',
                'Privacy impact assessments',
                'Data protection impact assessments',
                'Consent and tracking technologies',
                'Cross-border data transfers',
                'Privacy-by-design guidance',
            ],
            'note' => 'Orina Law P.C. provides legal and compliance guidance. Legal services are subject to conflict review, attorney licensing requirements, applicable professional-responsibility rules, and a signed engagement agreement.',
        ])->name('data-privacy');

        Route::view('/regulatory-compliance', 'pages.service-detail', [
            'title' => 'Regulatory Compliance',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Attorney-led compliance support for businesses building policies, procedures, monitoring, training, and reporting.',
            'items' => [
                'Compliance program development',
                'Risk assessments',
                'Policy and procedure development',
                'Audit readiness',
                'Compliance monitoring',
                'Regulatory updates',
                'Corrective-action planning',
                'Internal compliance reviews',
                'Executive and board reporting',
                'Employee compliance training',
            ],
        ])->name('regulatory');

        Route::view('/healthcare-compliance', 'pages.service-detail', [
            'title' => 'Healthcare Privacy and Compliance',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Healthcare privacy and compliance counsel for organizations working with health information, vendors, workforce training, and incident preparedness.',
            'items' => [
                'HIPAA Privacy Rule guidance',
                'HIPAA Security Rule coordination',
                'Business associate agreements',
                'Healthcare privacy policies',
                'Workforce training',
                'Incident and breach preparedness',
                'Vendor compliance',
                'Healthcare compliance assessments',
            ],
        ])->name('healthcare');

        Route::view('/ai-governance', 'pages.service-detail', [
            'title' => 'Artificial Intelligence Governance',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Legal and compliance guidance for organizations adopting, procuring, or governing artificial intelligence systems.',
            'items' => [
                'AI acceptable-use policies',
                'AI governance frameworks',
                'AI risk assessments',
                'Vendor and software review',
                'Privacy considerations for AI systems',
                'Responsible AI guidance',
                'Employee AI training',
                'AI-related contract provisions',
                'Human oversight and accountability procedures',
            ],
        ])->name('ai-governance');

        Route::view('/cybersecurity-legal-preparedness', 'pages.service-detail', [
            'title' => 'Cybersecurity Legal Preparedness',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Legal preparedness for cybersecurity, privacy incidents, breach response, and post-incident remediation.',
            'items' => [
                'Incident-response planning',
                'Data-breach legal analysis',
                'Breach-notification guidance',
                'Tabletop exercises',
                'Cybersecurity contract provisions',
                'Third-party security risk',
                'Coordination with technical cybersecurity professionals',
                'Post-incident legal and compliance remediation',
            ],
            'note' => 'The firm is not a cybersecurity engineering, penetration-testing, digital-forensics, or managed-security company.',
        ])->name('cybersecurity');

        Route::view('/technology-data-contracts', 'pages.service-detail', [
            'title' => 'Technology and Data Contracts',
            'practice' => 'Privacy & Compliance Law',
            'description' => 'Contract counsel for technology, data, privacy, security, vendor, SaaS, licensing, and cross-border data terms.',
            'items' => [
                'Data processing agreements',
                'Business associate agreements',
                'SaaS agreements',
                'Vendor agreements',
                'Privacy and security addenda',
                'Data licensing agreements',
                'Technology contracts',
                'Cross-border data provisions',
                'Confidentiality and information-security clauses',
            ],
        ])->name('contracts');

        Route::view('/consultation', 'pages.coming-soon', [
            'title' => 'Privacy & Compliance Consultation',
            'practice' => 'privacy',
            'description' => 'Start here for privacy programs, compliance support, healthcare privacy, AI governance, cybersecurity legal preparedness, technology contracts, and subscription-plan review.',
        ])->name('consultation');
    });

Route::view('/subscription-plans', 'pages.subscriptions')
    ->name('subscriptions');

Route::view('/about', 'pages.about')
    ->name('about');

Route::view('/resources', 'pages.resources')
    ->name('resources');

/*
|--------------------------------------------------------------------------
| Authentication compatibility
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})
    ->middleware([
        'auth',
        'verified',
        'permission:dashboard.view',
    ])
    ->name('dashboard');

Route::middleware([
    'auth',
    'verified',
])->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
