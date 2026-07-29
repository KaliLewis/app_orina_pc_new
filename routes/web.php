<?php

use App\Http\Controllers\AudienceController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteAccessController;
use App\Models\ContentPage;
use App\Models\Resource;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/

Route::get('/site-access', [SiteAccessController::class, 'show'])->name('site-access.show');
Route::post('/site-access', [SiteAccessController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('site-access.store');

Route::post('/consultation-request', [ConsultationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('consultation.store');

Route::get('/', function () {
    session()->put('visitor_audience', 'business');

    return view('pages.privacy-compliance');
})->name('home');

Route::post('/audience', [AudienceController::class, 'store'])->name('audience.store');
Route::patch('/audience/switch', [AudienceController::class, 'switch'])->name('audience.switch');
Route::delete('/audience', [AudienceController::class, 'destroy'])->name('audience.destroy');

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
    ->middleware('audience:individual')
    ->group(function (): void {
        Route::view('/', 'pages.immigration')->name('index');

        Route::view('/family-immigration', 'pages.service-detail', [
            'title' => 'Family Immigration',
            'practice' => 'Immigration Law',
            'definition' => 'Family immigration is the legal process through which qualifying United States citizens and lawful permanent residents seek immigration benefits for certain family members.',
            'description' => 'Family-based immigration representation for individuals and families pursuing reunification and related United States immigration benefits. The firm helps clients evaluate the appropriate petition strategy, organize relationship and civil records, prepare for agency review, and respond to issues that arise during the process.',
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
            'definition' => 'Adjustment of status is the process some eligible applicants use to seek lawful permanent residence without completing immigrant-visa processing outside the United States.',
            'description' => 'Legal guidance for eligible applicants seeking permanent residence from inside the United States. Representation may include reviewing eligibility and admissibility concerns, coordinating the underlying family- or employment-based process, organizing supporting evidence, preparing for interviews, and addressing agency notices or timing questions.',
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
            'definition' => 'Naturalization is the legal process through which an eligible lawful permanent resident applies to become a United States citizen.',
            'description' => 'Preparation and representation through the United States citizenship process, beginning with a careful review of eligibility, residence, travel, and immigration history. The firm also assists with application records, potential good-moral-character issues, interview preparation, agency follow-up, and practical next steps through the oath stage.',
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
            'definition' => 'Humanitarian immigration includes legal protections or immigration pathways intended for people facing persecution, abuse, trafficking, serious hardship, or other qualifying humanitarian circumstances.',
            'description' => 'Legal assistance for humanitarian and protection-based immigration matters that require careful fact development, supporting evidence, and attention to deadlines. The firm helps clients understand possible relief, prepare declarations and records, respond to agency correspondence, and identify when specialized or urgent coordination may be appropriate.',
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
    ->middleware('audience:business')
    ->group(function (): void {
        Route::view('/', 'pages.privacy-compliance')->name('index');

        Route::view('/data-privacy', 'pages.service-detail', [
            'title' => 'Data Privacy',
            'practice' => 'Privacy & Compliance Law',
            'definition' => 'Data privacy law governs how organizations collect, use, disclose, retain, secure, and respond to individual rights involving personal information.',
            'description' => 'Privacy counsel for organizations collecting, using, sharing, or retaining personal and regulated information. The firm helps translate state privacy requirements, tracking practices, individual rights, vendor relationships, and cross-border data issues into practical notices, inventories, assessments, retention rules, and accountable operating procedures.',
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
            'definition' => 'Regulatory compliance is the process of identifying applicable legal requirements and building policies, controls, training, monitoring, and records that help an organization meet them.',
            'description' => 'Attorney-led compliance support for businesses building or strengthening policies, procedures, monitoring, training, and reporting. The work connects applicable legal and regulatory obligations to day-to-day operations through risk assessments, internal reviews, audit readiness, corrective-action planning, and clear reporting for executives and boards.',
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
            'definition' => 'Healthcare privacy and compliance addresses the legal duties that apply when healthcare organizations and their service providers handle protected health information and regulated operations.',
            'description' => 'Healthcare privacy and compliance counsel for organizations that create, receive, maintain, or share health information. Guidance may include HIPAA requirements, business associate relationships, workforce policies and training, vendor oversight, compliance assessments, and coordinated preparation for privacy incidents or potential breach obligations.',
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
            'definition' => 'AI governance is the framework of responsibility, policies, risk controls, review, and oversight used to manage how an organization develops, buys, and uses artificial intelligence.',
            'description' => 'Legal and compliance guidance for organizations adopting, procuring, developing, or governing artificial intelligence systems. The firm helps establish acceptable-use rules, accountability and human oversight, risk-assessment processes, vendor and contract controls, employee training, and privacy safeguards suited to the organization’s actual AI uses.',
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
            'definition' => 'Cybersecurity legal preparedness is the advance legal planning that helps an organization identify duties, preserve decision pathways, and respond appropriately when a security or privacy incident occurs.',
            'description' => 'Legal preparedness for cybersecurity and privacy incidents before a response becomes urgent. The firm supports incident-response planning, breach-notification analysis, tabletop exercises, contract and third-party risk review, coordination with technical professionals, and documented legal or compliance remediation after an event.',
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
            'definition' => 'Technology and data contracts allocate the parties’ rights and responsibilities for software, services, information use, privacy, security, performance, risk, and termination.',
            'description' => 'Contract counsel for technology services, data use, privacy, security, vendors, SaaS, licensing, and cross-border arrangements. The firm reviews and negotiates operationally important terms involving permitted use, safeguards, incidents, subprocessors, confidentiality, allocation of risk, regulatory cooperation, and the return or deletion of information.',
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
    ->middleware('audience:business')
    ->name('subscriptions');

Route::view('/about', 'pages.about')
    ->name('about');

Route::get('/resources', function () {
    $categories = config('legal-resources.categories', []);
    $selectedCategory = request()->string('category')->toString();
    $selectedCategory = array_key_exists($selectedCategory, $categories) ? $selectedCategory : null;
    $search = mb_substr(trim(request()->string('q')->toString()), 0, 100);

    $managedResources = Schema::hasTable('resources')
        ? Resource::query()
            ->where('is_published', true)
            ->when(
                $selectedCategory,
                fn ($query) => $query->where('category', $categories[$selectedCategory]['label'])
            )
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            }))
            ->orderBy('category')
            ->orderBy('title')
            ->paginate(6)
            ->withQueryString()
        : new LengthAwarePaginator([], 0, 6);

    $viewData = compact('managedResources', 'categories', 'selectedCategory', 'search');

    if (request()->header('X-Resource-Search') === '1') {
        return view('pages.partials.resource-results', $viewData);
    }

    return view('pages.resources', $viewData);
})->name('resources');

Route::get('/resources/{resource:slug}', function (Resource $resource) {
    abort_unless($resource->is_published, 404);

    return view('pages.managed-content', [
        'title' => $resource->title,
        'eyebrow' => $resource->category,
        'summary' => $resource->summary,
        'content' => $resource->content,
        'imagePath' => $resource->image_url,
        'imageIsUrl' => true,
        'attachmentPath' => $resource->attachment_path,
        'attachmentName' => $resource->attachment_name,
        'attachmentSize' => $resource->attachment_size,
        'resource' => $resource,
    ]);
})->name('resources.show');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        ['url' => route('home'), 'updated' => null],
        ['url' => route('immigration.index'), 'updated' => null],
        ['url' => route('immigration.family'), 'updated' => null],
        ['url' => route('immigration.adjustment'), 'updated' => null],
        ['url' => route('immigration.naturalization'), 'updated' => null],
        ['url' => route('immigration.humanitarian'), 'updated' => null],
        ['url' => route('privacy-compliance.index'), 'updated' => null],
        ['url' => route('privacy-compliance.data-privacy'), 'updated' => null],
        ['url' => route('privacy-compliance.regulatory'), 'updated' => null],
        ['url' => route('privacy-compliance.healthcare'), 'updated' => null],
        ['url' => route('privacy-compliance.ai-governance'), 'updated' => null],
        ['url' => route('privacy-compliance.cybersecurity'), 'updated' => null],
        ['url' => route('privacy-compliance.contracts'), 'updated' => null],
        ['url' => route('subscriptions'), 'updated' => null],
        ['url' => route('about'), 'updated' => null],
        ['url' => route('resources'), 'updated' => Schema::hasTable('resources') ? Resource::query()->where('is_published', true)->max('updated_at') : null],
        ['url' => route('privacy-notice'), 'updated' => null],
        ['url' => route('website-disclaimer'), 'updated' => null],
        ['url' => route('accessibility'), 'updated' => null],
    ]);

    if (Schema::hasTable('resources')) {
        $urls = $urls->concat(
            Resource::query()
                ->where('is_published', true)
                ->orderBy('slug')
                ->get()
                ->map(fn (Resource $resource) => [
                    'url' => route('resources.show', $resource),
                    'updated' => $resource->updated_at,
                ])
        );
    }

    $xml = view('seo.sitemap', ['urls' => $urls])->render();

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/pages/{page:slug}', function (ContentPage $page) {
    abort_unless($page->is_published, 404);

    return view('pages.managed-content', [
        'title' => $page->title,
        'eyebrow' => $page->eyebrow,
        'summary' => $page->summary,
        'content' => $page->content,
        'imagePath' => $page->image_path,
        'imageIsUrl' => false,
        'attachmentPath' => null,
        'attachmentName' => null,
        'attachmentSize' => null,
    ]);
})->name('pages.show');

Route::view('/privacy-notice', 'pages.legal-document', [
    'title' => 'Privacy Notice',
    'intro' => 'This notice explains how Orina Law P.C. handles information submitted through this website.',
    'sections' => [
        ['Information we collect', 'We collect contact details, organization information, consultation preferences, and the general matter summary you choose to submit. Do not provide confidential, privileged, sensitive, or time-critical information.'],
        ['How information is used', 'Website intake information is used to review fit, conflicts, scope, and appropriate follow-up. Submission does not create an attorney-client relationship.'],
        ['Service providers and recipients', 'Information may be processed by approved hosting, email, security, and website service providers and delivered to the firm recipients configured for the relevant practice area.'],
        ['Retention and choices', 'Information is retained according to operational, legal, security, and professional-responsibility requirements. Contact the firm to ask a privacy question about website information.'],
    ],
])->name('privacy-notice');

Route::view('/website-disclaimer', 'pages.legal-document', [
    'title' => 'Website Disclaimer',
    'intro' => 'Important limitations governing information and communications through the Orina Law P.C. website.',
    'sections' => [
        ['General information only', 'Website content is general information and is not legal advice. Laws and circumstances change, and content may not apply to a specific matter.'],
        ['No attorney-client relationship', 'Viewing the website, submitting a form, or communicating with the firm does not create an attorney-client relationship. Representation begins only after conflict review, scope approval, and a signed engagement agreement.'],
        ['No guarantees', 'Prior results do not guarantee a similar outcome. The firm does not guarantee compliance, audit results, the prevention of incidents, or any legal, regulatory, financial, or business result.'],
        ['Licensing and scope', 'Legal services are subject to attorney licensing requirements, applicable professional-responsibility rules, governing law, and the agreed scope of engagement.'],
    ],
])->name('website-disclaimer');

Route::view('/accessibility', 'pages.legal-document', [
    'title' => 'Accessibility',
    'intro' => 'Orina Law P.C. is committed to making its website usable across devices and assistive technologies.',
    'sections' => [
        ['Our approach', 'The site uses semantic structure, keyboard-accessible controls, visible focus states, responsive layouts, reduced-motion support, and text alternatives for meaningful images.'],
        ['Need assistance?', 'If you experience an accessibility barrier or need website information in another format, contact the firm by telephone or email and describe the page and assistance needed.'],
    ],
])->name('accessibility');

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

require __DIR__.'/auth.php';
