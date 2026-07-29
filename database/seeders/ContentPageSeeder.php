<?php

namespace Database\Seeders;

use App\Models\ContentPage;
use Illuminate\Database\Seeder;

class ContentPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['home', 'Privacy & Compliance Home', 'Core Pages', 'Privacy & Compliance', 'Your outsourced privacy and compliance legal department.'],
            ['privacy-compliance.index', 'Privacy & Compliance Overview', 'Privacy & Compliance', 'Business legal services', 'Ongoing legal leadership for privacy, compliance, technology, and regulated data.'],
            ['privacy-compliance.data-privacy', 'Data Privacy', 'Privacy & Compliance', 'Privacy & Compliance Law', 'Privacy programs, notices, data governance, retention, requests, and impact assessments.'],
            ['privacy-compliance.regulatory', 'Regulatory Compliance', 'Privacy & Compliance', 'Privacy & Compliance Law', 'Policies, risk assessments, monitoring, training, reporting, and audit readiness.'],
            ['privacy-compliance.healthcare', 'Healthcare Privacy and Compliance', 'Privacy & Compliance', 'Privacy & Compliance Law', 'HIPAA guidance, workforce training, vendor compliance, and breach preparedness.'],
            ['privacy-compliance.ai-governance', 'Artificial Intelligence Governance', 'Privacy & Compliance', 'Privacy & Compliance Law', 'AI policies, risk assessments, vendor review, training, and accountability.'],
            ['privacy-compliance.cybersecurity', 'Cybersecurity Legal Preparedness', 'Privacy & Compliance', 'Privacy & Compliance Law', 'Incident planning, breach analysis, notification guidance, and remediation.'],
            ['privacy-compliance.contracts', 'Technology and Data Contracts', 'Privacy & Compliance', 'Privacy & Compliance Law', 'Data, SaaS, vendor, licensing, privacy, security, and cross-border contract counsel.'],
            ['privacy-compliance.consultation', 'Privacy & Compliance Consultation', 'Consultations', 'Start a conversation', 'Request a consultation about privacy, compliance, healthcare, AI governance, cybersecurity preparedness, or technology contracts.'],
            ['subscriptions', 'Subscription Plans', 'Privacy & Compliance', 'Ongoing legal support', 'Recurring privacy and compliance counsel with defined deliverables and predictable access.'],
            ['immigration.index', 'Immigration Law', 'Immigration', 'Individuals and families', 'Clear representation through important United States immigration processes.'],
            ['immigration.family', 'Family Immigration', 'Immigration', 'Immigration Law', 'Family-based petitions, reunification strategy, evidence planning, and follow-up.'],
            ['immigration.adjustment', 'Adjustment of Status', 'Immigration', 'Immigration Law', 'Permanent residence eligibility, applications, documents, and interview preparation.'],
            ['immigration.naturalization', 'Naturalization', 'Immigration', 'Immigration Law', 'Citizenship eligibility, application preparation, interviews, and agency follow-up.'],
            ['immigration.humanitarian', 'Humanitarian Immigration', 'Immigration', 'Immigration Law', 'Careful assessment and evidence planning for humanitarian and protection matters.'],
            ['immigration.consultation', 'Immigration Consultation', 'Consultations', 'Start a conversation', 'Request a consultation about family immigration, adjustment of status, naturalization, or humanitarian matters.'],
            ['about', 'About Orina Law P.C.', 'Core Pages', 'About the firm', 'Focused legal counsel across privacy, compliance, and immigration law.'],
            ['resources', 'Legal Resources', 'Resources', 'Knowledge center', 'Practical legal information for businesses, individuals, and families.'],
            ['privacy-notice', 'Privacy Notice', 'Legal & Policies', 'Legal', 'How Orina Law P.C. handles information submitted through this website.'],
            ['website-disclaimer', 'Website Disclaimer', 'Legal & Policies', 'Legal', 'Important limitations governing information and communications through this website.'],
            ['accessibility', 'Accessibility', 'Legal & Policies', 'Legal', 'Our commitment to making this website usable across devices and assistive technologies.'],
        ];

        foreach ($pages as [$routeName, $title, $category, $eyebrow, $summary]) {
            $slug = str_replace('.', '-', $routeName);
            $page = ContentPage::query()->where('route_name', $routeName)->first()
                ?? ContentPage::query()->whereNull('route_name')->where('title', $title)->first()
                ?? new ContentPage();

            if (! $page->exists) {
                $page->fill([
                    'slug' => $slug,
                    'title' => $title,
                    'eyebrow' => $eyebrow,
                    'summary' => $summary,
                    'content' => '<p>Edit this page with the visual editor, add an approved image, then publish when it is ready to replace the current page content.</p>',
                    'is_published' => false,
                ]);
            }

            $page->route_name = $routeName;
            $page->category = $category;
            $page->save();
        }
    }
}
