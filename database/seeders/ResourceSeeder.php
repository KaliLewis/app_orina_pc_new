<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        Resource::query()
            ->where('slug', 'how-to-evaluate-a-legal-or-regulatory-update')
            ->where('category', 'Legal Updates')
            ->delete();

        foreach ($this->resources() as $resource) {
            Resource::query()->updateOrCreate(
                ['slug' => $resource['slug']],
                $resource + ['is_published' => true]
            );
        }
    }

    private function resources(): array
    {
        return [
            // Immigration
            $this->resource('Preparing for an Immigration Consultation', 'preparing-for-an-immigration-consultation', 'Immigration', 'Organize your timeline, records, questions, and deadlines before meeting immigration counsel.', 'images/illustrations/immigration-documents.svg', ['Create a chronology of entries, departures, filings, notices, and important family or employment events.', 'Gather passports, identity documents, prior applications, petitions, and agency notices.', 'List known deadlines, urgent concerns, and the questions you want addressed.'], 'Do not postpone urgent legal help while trying to locate every possible document.'),
            $this->resource('Family Immigration Document Planning Guide', 'family-immigration-document-planning-guide', 'Immigration', 'A practical framework for organizing civil, relationship, financial, and immigration-history records.', 'images/illustrations/immigration-documents.svg', ['Collect legible identity, birth, marriage, divorce, and adoption records that may apply.', 'Organize evidence of the qualifying relationship by date and source.', 'Keep financial sponsorship materials and agency correspondence in separate sections.'], 'Document needs vary by case, and inconsistencies should be discussed with counsel before filing.'),
            $this->resource('Adjustment of Status Readiness Checklist', 'adjustment-of-status-readiness-checklist', 'Immigration', 'Questions and records to review when preparing to discuss permanent residence from inside the United States.', 'images/illustrations/immigration-documents.svg', ['Prepare a complete entry, status, travel, address, and filing history.', 'Identify arrests, citations, prior removals, immigration violations, or other issues for legal review.', 'Organize civil documents, medical-exam information, financial records, and agency notices.'], 'Eligibility and filing strategy depend on individual facts; this checklist is not an eligibility determination.'),
            $this->resource('Naturalization Preparation Guide', 'naturalization-preparation-guide', 'Immigration', 'Prepare for a citizenship consultation by reviewing residence, travel, records, and interview readiness.', 'images/illustrations/immigration-documents.svg', ['Calculate travel outside the United States using reliable dates and supporting records.', 'Review tax, family-support, selective-service, criminal, and prior immigration history honestly.', 'Gather permanent resident cards, passports, prior filings, and relevant court or agency records.'], 'Potential issues should be reviewed before submitting an application, not omitted or minimized.'),
            $this->resource('Responding to an Immigration Agency Notice', 'responding-to-an-immigration-agency-notice', 'Immigration', 'A calm first-response guide for requests for evidence, interview notices, decisions, and other agency correspondence.', 'images/illustrations/immigration-documents.svg', ['Record the date received and preserve the complete notice and envelope.', 'Identify the response deadline, delivery instructions, receipt numbers, and requested evidence.', 'Avoid sending a partial or rushed response before understanding the legal and factual issues.'], 'Some notices carry short or consequential deadlines. Seek case-specific advice promptly.'),

            // Data Privacy
            $this->resource('Privacy Program Readiness Checklist', 'privacy-program-readiness-checklist', 'Data Privacy', 'Assess notices, inventories, retention, individual requests, vendor oversight, and accountability.', 'images/illustrations/privacy-compliance.svg', ['Inventory personal information, purposes, systems, recipients, and responsible owners.', 'Compare published notices and consent language with actual business practices.', 'Test request, retention, deletion, incident-escalation, and vendor-review procedures.'], 'Use the findings to prioritize a realistic privacy roadmap with assigned owners and target dates.'),
            $this->resource('Building a Useful Data Inventory', 'building-a-useful-data-inventory', 'Data Privacy', 'Turn interviews and system information into a data inventory that supports legal decisions and operations.', 'images/illustrations/privacy-compliance.svg', ['Document data categories, sources, purposes, systems, locations, recipients, and retention periods.', 'Include websites, workforce tools, customer systems, vendors, and less-visible manual processes.', 'Assign owners and establish a practical review cycle so the inventory remains current.'], 'A useful inventory reflects how the organization actually operates rather than an idealized process.'),
            $this->resource('Privacy Notice Review Guide', 'privacy-notice-review-guide', 'Data Privacy', 'Evaluate whether external and workforce privacy notices accurately describe current information practices.', 'images/illustrations/privacy-compliance.svg', ['Confirm categories collected, purposes, disclosures, retention, choices, and contact methods.', 'Review tracking technologies, forms, analytics, marketing tools, and service-provider practices.', 'Check that operational teams can honor the commitments made in the notice.'], 'Privacy notices should be reviewed when products, vendors, jurisdictions, or data uses materially change.'),
            $this->resource('Consumer Privacy Request Workflow', 'consumer-privacy-request-workflow', 'Data Privacy', 'Design a reliable process for receiving, verifying, completing, and documenting privacy requests.', 'images/illustrations/privacy-compliance.svg', ['Define intake channels, identity-verification steps, deadlines, exceptions, and escalation paths.', 'Identify systems and vendors that must search, correct, export, or delete information.', 'Keep decision records and quality checks without collecting unnecessary verification data.'], 'The workflow should reflect the laws, people, and information actually within scope.'),
            $this->resource('Vendor Privacy Review Questions', 'vendor-privacy-review-questions', 'Data Privacy', 'Questions to ask before a service provider receives or accesses personal or regulated information.', 'images/illustrations/privacy-compliance.svg', ['Clarify data, purposes, locations, access, subcontractors, retention, and deletion.', 'Review incident notification, cooperation, audit, security, and change-control obligations.', 'Confirm the contract reflects the parties’ roles and operational expectations.'], 'Risk-based review helps focus time on vendors and services with the greatest potential impact.'),

            // Regulatory Compliance
            $this->resource('Building an Effective Compliance Program', 'building-an-effective-compliance-program', 'Regulatory Compliance', 'A practical framework for responsibility, risk assessment, policies, training, monitoring, and corrective action.', 'images/illustrations/regulatory-governance.svg', ['Assign accountable leadership and identify the laws, contracts, and risks within scope.', 'Create policies and training that reflect real roles and operational workflows.', 'Monitor controls, investigate concerns consistently, and track corrective actions to completion.'], 'Leadership reporting should explain material risks, trends, open actions, and decisions required.'),
            $this->resource('Compliance Risk Assessment Planning', 'compliance-risk-assessment-planning', 'Regulatory Compliance', 'Plan a focused assessment that connects legal requirements to actual business activities and controls.', 'images/illustrations/regulatory-governance.svg', ['Define scope, stakeholders, evidence sources, scoring criteria, and decision owners.', 'Evaluate likelihood, impact, existing controls, and credible changes in the business.', 'Translate results into prioritized, funded, and time-bound remediation actions.'], 'A risk register creates value only when it drives decisions and is reviewed as circumstances change.'),
            $this->resource('Policy Management Lifecycle Guide', 'policy-management-lifecycle-guide', 'Regulatory Compliance', 'Organize policy drafting, approval, communication, implementation, review, and retirement.', 'images/illustrations/regulatory-governance.svg', ['Maintain ownership, version history, approval evidence, effective dates, and review dates.', 'Connect each policy to procedures, training, forms, systems, and responsible teams.', 'Retire outdated versions and confirm employees can find the current approved document.'], 'Policies should describe achievable requirements and should not promise controls the organization does not maintain.'),
            $this->resource('Preparing for a Compliance Review', 'preparing-for-a-compliance-review', 'Regulatory Compliance', 'Improve audit and review readiness without creating rushed, unsupported, or inconsistent records.', 'images/illustrations/regulatory-governance.svg', ['Confirm scope, contacts, document controls, response procedures, and privilege considerations.', 'Organize existing policies, training records, assessments, monitoring, and corrective actions.', 'Reconcile inconsistent records and explain genuine gaps with an accountable remediation plan.'], 'Do not backdate, manufacture, or mischaracterize records in an effort to appear ready.'),
            $this->resource('Executive Compliance Reporting Guide', 'executive-compliance-reporting-guide', 'Regulatory Compliance', 'Create concise reporting that helps executives and boards understand risk, ownership, and progress.', 'images/illustrations/regulatory-governance.svg', ['Report material risks, trends, incidents, decisions, overdue actions, and resource constraints.', 'Use consistent definitions and distinguish verified facts from estimates or developing issues.', 'Connect each significant item to an owner, response, timeframe, and requested decision.'], 'Effective reporting supports oversight without overwhelming leaders with unprioritized detail.'),

            // Healthcare Compliance
            $this->resource('HIPAA Vendor Review Essentials', 'hipaa-vendor-review-essentials', 'Healthcare Compliance', 'Questions to consider before a vendor creates, receives, maintains, or transmits protected health information.', 'images/illustrations/healthcare-compliance.svg', ['Determine the parties’ roles, permitted uses, information involved, locations, and subcontractors.', 'Review the appropriate agreement, safeguards, incident duties, access, return, and deletion.', 'Document approval, responsible owners, ongoing oversight, and reassessment triggers.'], 'Contracting and oversight should reflect the vendor’s actual services and access.'),
            $this->resource('Healthcare Privacy Policy Review', 'healthcare-privacy-policy-review', 'Healthcare Compliance', 'A structured review of privacy policies, procedures, forms, notices, and operational practices.', 'images/illustrations/healthcare-compliance.svg', ['Map policies to workforce roles, systems, patient interactions, vendors, and reporting lines.', 'Compare written requirements with current workflows and available training.', 'Prioritize gaps involving access, disclosure, individual rights, incidents, and documentation.'], 'Coordinate legal review with appropriate security, operational, and clinical stakeholders.'),
            $this->resource('Workforce HIPAA Training Plan', 'workforce-hipaa-training-plan', 'Healthcare Compliance', 'Design role-aware privacy training supported by records, reinforcement, and escalation pathways.', 'images/illustrations/healthcare-compliance.svg', ['Identify audiences and tailor examples to the information and systems each role uses.', 'Cover reporting, minimum necessary practices, access, disclosures, devices, and common mistakes.', 'Track completion, questions, remediation, and changes requiring refresher training.'], 'Training should be understandable, relevant to daily work, and supported by leadership behavior.'),
            $this->resource('Healthcare Incident Intake Checklist', 'healthcare-incident-intake-checklist', 'Healthcare Compliance', 'Capture the facts needed for a prompt legal and operational assessment of a potential privacy incident.', 'images/illustrations/healthcare-compliance.svg', ['Record what happened, when it occurred, when it was discovered, and who may be affected.', 'Preserve relevant communications, logs, devices, records, and vendor information.', 'Limit unnecessary disclosure while coordinating legal, privacy, security, insurance, and operations.'], 'Notification conclusions depend on the facts and applicable requirements; avoid premature assurances.'),
            $this->resource('Business Associate Agreement Review Guide', 'business-associate-agreement-review-guide', 'Healthcare Compliance', 'Review business associate terms for permitted use, safeguards, incidents, subcontractors, and termination.', 'images/illustrations/healthcare-compliance.svg', ['Confirm the agreement matches the services, data flows, roles, and underlying commercial contract.', 'Review reporting timing, mitigation, cooperation, access, amendment, accounting, and records duties.', 'Address return, destruction, survival, subcontractors, and conflicts between documents.'], 'A standard form may require adjustment when the relationship or risk allocation is unusual.'),

            // AI Governance
            $this->resource('Responsible AI Governance: A Business Guide', 'responsible-ai-governance-business-guide', 'AI Governance', 'Core governance steps for AI use, including acceptable use, risk classification, oversight, vendors, and records.', 'images/illustrations/ai-governance.svg', ['Inventory approved and unapproved use cases, users, data, vendors, and affected decisions.', 'Classify risk and require proportionate review, testing, human oversight, and approval.', 'Train personnel and preserve meaningful decisions, limitations, incidents, and changes.'], 'Governance should evolve as uses, capabilities, laws, and organizational risks change.'),
            $this->resource('AI Acceptable Use Policy Checklist', 'ai-acceptable-use-policy-checklist', 'AI Governance', 'Topics to address when setting practical boundaries for employee and contractor use of AI tools.', 'images/illustrations/ai-governance.svg', ['Define approved tools, prohibited data, restricted uses, review duties, and escalation channels.', 'Address accuracy, bias, intellectual property, confidentiality, privacy, and recordkeeping.', 'Explain consequences, exceptions, ownership, monitoring, and policy-update procedures.'], 'A policy should be supported by usable approved alternatives and role-specific training.'),
            $this->resource('AI Vendor Due Diligence Questions', 'ai-vendor-due-diligence-questions', 'AI Governance', 'Assess an AI provider’s data practices, limitations, controls, contract terms, and accountability.', 'images/illustrations/ai-governance.svg', ['Understand training and input data use, retention, locations, subprocessors, and security practices.', 'Review performance claims, known limitations, testing, explainability, changes, and human controls.', 'Allocate incident, infringement, compliance, audit, suspension, deletion, and termination duties.'], 'The depth of review should reflect the use case and potential impact on people and the business.'),
            $this->resource('AI Risk Assessment Framework', 'ai-risk-assessment-framework', 'AI Governance', 'A practical structure for evaluating an AI use case before deployment and during operation.', 'images/illustrations/ai-governance.svg', ['Describe the purpose, users, data, decisions, affected people, alternatives, and expected benefit.', 'Assess legal, privacy, security, accuracy, bias, safety, reputational, and operational risks.', 'Document controls, testing, approval, monitoring, incident response, and retirement criteria.'], 'Higher-impact uses require stronger evidence, accountability, oversight, and periodic reassessment.'),
            $this->resource('Human Oversight for AI Systems', 'human-oversight-for-ai-systems', 'AI Governance', 'Design meaningful human review rather than relying on a nominal approval step.', 'images/illustrations/ai-governance.svg', ['Give reviewers sufficient information, authority, time, training, and alternative options.', 'Identify when review is mandatory and when the system must pause or escalate.', 'Monitor overrides, errors, complaints, drift, and patterns showing that oversight is ineffective.'], 'Human involvement is useful only when it can genuinely detect, question, and change outcomes.'),

            // Cybersecurity Legal Preparedness
            $this->resource('Cyber Incident Legal Readiness Checklist', 'cyber-incident-legal-readiness-checklist', 'Cybersecurity Legal Preparedness', 'Coordinate legal, technical, operational, insurance, communication, and notification decisions before an incident.', 'images/illustrations/cybersecurity-readiness.svg', ['Maintain current decision authority, contact lists, escalation criteria, and external relationships.', 'Map important systems, information types, contracts, jurisdictions, and reporting obligations.', 'Run tabletop exercises and track identified legal and operational improvements.'], 'The firm provides legal preparedness and coordination, not engineering, penetration testing, or digital forensics.'),
            $this->resource('First 24 Hours of a Data Incident', 'first-24-hours-data-incident', 'Cybersecurity Legal Preparedness', 'A legal-preparedness guide for disciplined early decisions when facts remain incomplete.', 'images/illustrations/cybersecurity-readiness.svg', ['Activate the appropriate response team and establish controlled communication channels.', 'Preserve evidence and engage qualified technical, legal, insurance, and other resources as appropriate.', 'Track known facts, open questions, decisions, contracts, and potential reporting deadlines.'], 'Avoid premature public conclusions or promises while investigation and legal analysis are developing.'),
            $this->resource('Data Breach Notification Decision Guide', 'data-breach-notification-decision-guide', 'Cybersecurity Legal Preparedness', 'Organize the facts and legal questions relevant to notification and regulatory reporting analysis.', 'images/illustrations/cybersecurity-readiness.svg', ['Identify affected information, people, jurisdictions, acquisition or access, safeguards, and timing.', 'Review applicable statutes, sector rules, contracts, insurance, and law-enforcement considerations.', 'Document factual sources, legal conclusions, approvals, content, recipients, and delivery evidence.'], 'Notification duties are fact-specific and should not be determined from a generic checklist alone.'),
            $this->resource('Incident Response Tabletop Planning', 'incident-response-tabletop-planning', 'Cybersecurity Legal Preparedness', 'Plan an exercise that tests decisions, communications, contracts, and escalation, not just technical response.', 'images/illustrations/cybersecurity-readiness.svg', ['Choose credible scenarios tied to real systems, vendors, information, and business dependencies.', 'Include leadership, legal, privacy, security, operations, communications, insurance, and relevant vendors.', 'Record decisions, uncertainties, plan gaps, owners, deadlines, and retesting commitments.'], 'A tabletop creates value when lessons become funded and verified improvements.'),
            $this->resource('Third-Party Incident Coordination Guide', 'third-party-incident-coordination-guide', 'Cybersecurity Legal Preparedness', 'Prepare for security incidents originating with vendors, platforms, and other service providers.', 'images/illustrations/cybersecurity-readiness.svg', ['Maintain contracts, contacts, data-flow information, and escalation paths for important providers.', 'Clarify notice, investigation, evidence, cooperation, remediation, communication, and cost obligations.', 'Coordinate facts and messages while independently assessing your organization’s duties.'], 'A vendor’s response does not eliminate the need for your own legal and operational analysis.'),

            // Technology Contracts
            $this->resource('SaaS Agreement Review Checklist', 'saas-agreement-review-checklist', 'Technology Contracts', 'Review scope, service levels, data, risk allocation, change rights, and exit obligations in SaaS contracts.', 'images/illustrations/technology-contracts.svg', ['Confirm services, implementation, dependencies, support, fees, renewal, and change-control terms.', 'Review privacy, security, data use, incidents, subcontractors, availability, and business continuity.', 'Address warranties, indemnities, liability, suspension, termination, assistance, return, and deletion.'], 'Contract priorities should reflect the service’s business importance and the information involved.'),
            $this->resource('Data Processing Agreement Essentials', 'data-processing-agreement-essentials', 'Technology Contracts', 'Key operational and legal questions for data processing terms between customers and service providers.', 'images/illustrations/technology-contracts.svg', ['Define roles, instructions, information, purposes, duration, locations, and subprocessors.', 'Address safeguards, requests, incidents, assessments, transfers, cooperation, and legal changes.', 'Align return, deletion, audit, liability, and termination terms with the main agreement.'], 'A data processing agreement should match actual services and should not conflict with commercial terms.'),
            $this->resource('Technology Vendor Contract Planning', 'technology-vendor-contract-planning', 'Technology Contracts', 'Prepare business, legal, privacy, security, and operational requirements before negotiations begin.', 'images/illustrations/technology-contracts.svg', ['Identify business owners, required outcomes, data flows, integrations, dependencies, and exit needs.', 'Prioritize non-negotiable risks and distinguish them from preferences or low-impact terms.', 'Gather proposals, policies, security materials, data terms, and related documents in one review set.'], 'Early alignment reduces late-stage surprises and supports efficient, risk-based negotiation.'),
            $this->resource('Cross-Border Data Contract Questions', 'cross-border-data-contract-questions', 'Technology Contracts', 'Questions to assess when technology services involve data access, hosting, support, or transfers across borders.', 'images/illustrations/technology-contracts.svg', ['Map relevant entities, people, information, purposes, locations, vendors, and onward transfers.', 'Identify applicable transfer mechanisms, supplemental terms, notices, and cooperation needs.', 'Address legal-change procedures, government requests, audits, localization, return, and deletion.'], 'Cross-border requirements depend on the jurisdictions, roles, data, and services involved.'),
            $this->resource('Contract Exit and Data Return Checklist', 'contract-exit-data-return-checklist', 'Technology Contracts', 'Plan for transition, access, export, deletion, continuity, and verification before a technology relationship ends.', 'images/illustrations/technology-contracts.svg', ['Confirm notice dates, renewal mechanics, transition duties, formats, fees, and responsible contacts.', 'Inventory customer data, configurations, records, credentials, integrations, and dependent services.', 'Require appropriate return, migration, deletion, certification, access removal, and surviving protections.'], 'Exit planning is most effective when negotiated before implementation rather than after a dispute.'),
        ];
    }

    private function resource(
        string $title,
        string $slug,
        string $category,
        string $summary,
        string $imagePath,
        array $steps,
        string $closing
    ): array {
        $imagePath = config('resource-images.' . $slug, $imagePath);
        $guidance = $this->categoryGuidance($category);
        $inlineImage = $this->inlineImage($slug);
        $inlineImageMarkup = $inlineImage
            ? '<img src="'.e($inlineImage['src']).'" alt="'.e($inlineImage['alt']).'">'
            : '';
        $items = collect($steps)
            ->map(fn (string $step) => '<li>'.e($step).'</li>')
            ->implode('');
        $questions = collect($guidance['questions'])
            ->map(fn (string $question) => '<li>'.e($question).'</li>')
            ->implode('');
        $pitfalls = collect($guidance['pitfalls'])
            ->map(fn (string $pitfall) => '<li>'.e($pitfall).'</li>')
            ->implode('');

        return [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'summary' => $summary,
            'image_path' => $imagePath,
            'content' => '<h2>Why this matters</h2>'
                .'<p>'.e($summary).' A useful review goes beyond collecting documents: it connects the relevant facts to the decisions, responsibilities, and deadlines that shape the matter.</p>'
                .'<p>'.e($guidance['context']).'</p>'
                .$inlineImageMarkup
                .'<h2>What to examine</h2><p>Start with the current situation rather than an idealized process. Record what is known, identify what still needs verification, and preserve the source of important facts.</p>'
                .'<ul>'.$items.'</ul>'
                .'<h2>Questions that improve the review</h2><p>Clear questions help distinguish routine administrative work from issues that may require legal judgment, escalation, or coordination with another qualified professional.</p>'
                .'<ul>'.$questions.'</ul>'
                .'<h2>A practical way to proceed</h2><p>'.e($guidance['approach']).'</p>'
                .'<ol><li>Define the scope and the decision that must be made.</li><li>Gather reliable records and identify the people who understand the underlying facts.</li><li>Separate confirmed facts from assumptions, estimates, and unresolved questions.</li><li>Prioritize time-sensitive and higher-impact issues before lower-risk improvements.</li><li>Assign ownership, document decisions, and set a realistic review date.</li></ol>'
                .'<h2>Common pitfalls</h2><ul>'.$pitfalls.'</ul>'
                .'<h2>When legal guidance may add value</h2><p>'.e($closing).' Counsel can also help when the facts are disputed, a deadline is approaching, several jurisdictions or contracts may apply, or a decision could materially affect rights, obligations, or risk allocation.</p>'
                .'<blockquote>This resource provides general information and does not constitute legal advice. Viewing it does not create an attorney-client relationship. Legal services are subject to conflict review, attorney licensing requirements, applicable professional-responsibility rules, governing law, and a signed engagement agreement.</blockquote>',
        ];
    }

    private function categoryGuidance(string $category): array
    {
        return match ($category) {
            'Immigration' => [
                'context' => 'Immigration matters are fact-specific. Dates, prior filings, travel, family relationships, agency correspondence, and procedural posture can change the available options and the consequences of a filing.',
                'questions' => [
                    'What result is being sought, and is there a known deadline or upcoming agency event?',
                    'Which dates, entries, departures, filings, notices, or personal events could affect the analysis?',
                    'Are names, dates, addresses, or prior answers inconsistent across records?',
                    'Is any important document missing, untranslated, expired, or difficult to verify?',
                ],
                'approach' => 'Build one reliable chronology and one organized record set. Keep originals safe, label copies clearly, and make a written note of uncertainties instead of guessing. A careful record helps counsel identify eligibility questions, evidence gaps, and procedural risks efficiently.',
                'pitfalls' => [
                    'Filing quickly without reviewing prior applications, notices, travel, or immigration history.',
                    'Omitting an uncomfortable fact rather than raising it for confidential legal analysis.',
                    'Relying on another person’s case outcome when the facts or legal posture may differ.',
                ],
            ],
            'Data Privacy' => [
                'context' => 'Privacy obligations should be evaluated against actual information practices. Notices, contracts, request procedures, retention schedules, and technical settings can create risk when they do not match how teams and vendors use data.',
                'questions' => [
                    'What personal information is involved, whose information is it, and why is it needed?',
                    'Which systems, teams, service providers, locations, and disclosures are part of the process?',
                    'What notice, choice, retention, security, request, or contractual commitments apply?',
                    'Who owns the process and how is compliance demonstrated when a question or complaint arises?',
                ],
                'approach' => 'Follow information through its lifecycle, from collection to use, disclosure, retention, and deletion. Validate written descriptions with operational owners and sample evidence. Then prioritize gaps based on legal relevance, scale, sensitivity, affected people, and feasibility.',
                'pitfalls' => [
                    'Treating a privacy notice or template as a substitute for understanding real data flows.',
                    'Collecting more verification information than necessary when handling privacy requests.',
                    'Ignoring marketing tools, workforce systems, spreadsheets, or vendor access because they sit outside a core product.',
                ],
            ],
            'Regulatory Compliance' => [
                'context' => 'An effective compliance program links applicable requirements to accountable people, workable controls, evidence, monitoring, and corrective action. Documentation should reflect real implementation rather than aspirational statements.',
                'questions' => [
                    'Which legal, contractual, licensing, or policy requirements are within scope?',
                    'Who owns each control, and what evidence shows that the control operates as intended?',
                    'How are concerns reported, investigated, escalated, corrected, and communicated?',
                    'What changes in products, people, jurisdictions, vendors, or regulations require reassessment?',
                ],
                'approach' => 'Begin with the most material obligations and business activities. Map each requirement to a control, owner, evidence source, monitoring method, and escalation path. Use findings to create a prioritized remediation plan that leadership can understand and support.',
                'pitfalls' => [
                    'Adopting broad policies that the organization cannot consistently follow or evidence.',
                    'Treating training completion as proof that operational controls are effective.',
                    'Recording findings without assigning owners, resources, deadlines, and follow-up verification.',
                ],
            ],
            'Healthcare Compliance' => [
                'context' => 'Healthcare privacy and compliance decisions often require coordination among legal, privacy, security, clinical, operational, records, and vendor-management teams. The information involved may be sensitive, and fragmented workflows can obscure responsibility.',
                'questions' => [
                    'What health information is involved, who handles it, and for what permitted purpose?',
                    'Which entity roles, agreements, policies, safeguards, and individual-rights procedures apply?',
                    'Are vendors, subcontractors, remote access, devices, or manual disclosures part of the workflow?',
                    'How are incidents, complaints, access concerns, and corrective actions documented and escalated?',
                ],
                'approach' => 'Map the workflow from the perspective of the person whose information is involved and the workforce members performing the work. Confirm role definitions, permissions, agreements, training, safeguards, and evidence across the complete process.',
                'pitfalls' => [
                    'Assuming a signed agreement resolves operational privacy or security gaps.',
                    'Using generic training that does not address the systems and decisions employees encounter.',
                    'Reaching a notification conclusion before the investigation and legal assessment are sufficiently developed.',
                ],
            ],
            'AI Governance' => [
                'context' => 'AI governance should focus on real use cases, affected people, data, decisions, vendors, limitations, and accountability. A policy alone cannot replace use-case review, testing, oversight, monitoring, and a credible way to stop unsafe or noncompliant use.',
                'questions' => [
                    'What task or decision does the system support, and who may be affected by errors or bias?',
                    'What data enters or leaves the system, and how may the provider use or retain it?',
                    'What evidence supports performance claims and known limitations for this particular context?',
                    'Who can approve, challenge, override, pause, monitor, and retire the use case?',
                ],
                'approach' => 'Inventory use cases and apply proportionate review. Higher-impact uses need stronger documentation, testing, human authority, vendor terms, monitoring, and escalation. Reassess when models, data, features, laws, or business purposes change.',
                'pitfalls' => [
                    'Approving a vendor generally without evaluating each materially different use case.',
                    'Calling a review “human oversight” when the reviewer lacks time, information, authority, or alternatives.',
                    'Allowing confidential, personal, or regulated information into tools without understanding provider practices and contract terms.',
                ],
            ],
            'Cybersecurity Legal Preparedness' => [
                'context' => 'Legal preparedness helps an organization make disciplined decisions during a security incident while technical facts are still developing. It includes privilege considerations, contracts, insurance, notification analysis, evidence, communications, and regulatory coordination.',
                'questions' => [
                    'Who can activate the response process and make legal, operational, and communication decisions?',
                    'What systems, information, people, vendors, contracts, insurers, and jurisdictions may be involved?',
                    'Which facts are confirmed, which remain under investigation, and who owns each open question?',
                    'What notice, preservation, cooperation, consent, or reporting deadlines may apply?',
                ],
                'approach' => 'Prepare decision structures before an incident. During an event, maintain a controlled factual record, preserve evidence, coordinate qualified technical and legal resources, and revisit conclusions as the investigation changes. Afterward, track remediation and lessons to completion.',
                'pitfalls' => [
                    'Making definitive notification or public statements before reliable facts are available.',
                    'Failing to review insurance, vendor, customer, or other contractual notice requirements promptly.',
                    'Confusing legal preparedness with engineering, penetration testing, digital forensics, or managed security services.',
                ],
            ],
            'Technology Contracts' => [
                'context' => 'Technology agreements translate a business relationship into enforceable responsibilities. Service descriptions, data terms, security commitments, change rights, risk allocation, and exit provisions should work together and reflect operational reality.',
                'questions' => [
                    'What outcome is being purchased, what dependencies exist, and how will performance be measured?',
                    'What data, systems, integrations, intellectual property, subprocessors, and jurisdictions are involved?',
                    'How are changes, incidents, disputes, service failures, legal requests, and regulatory cooperation handled?',
                    'What must happen to maintain continuity and recover data when the relationship ends?',
                ],
                'approach' => 'Start with business and operational requirements before negotiating legal language. Rank issues by impact and likelihood, reconcile all incorporated documents, and confirm that owners can perform the obligations being accepted. Plan implementation and exit at the same time.',
                'pitfalls' => [
                    'Reviewing the main agreement without incorporated policies, order forms, data terms, or service levels.',
                    'Accepting security or compliance promises that operational teams cannot verify or maintain.',
                    'Leaving data export, transition support, deletion, renewal, and termination planning until the relationship deteriorates.',
                ],
            ],
            default => [
                'context' => 'A structured review helps turn general information into clear questions, reliable records, and accountable next steps.',
                'questions' => ['What decision must be made?', 'Which facts and records support that decision?', 'Who owns the next step?', 'What deadline or change should trigger reassessment?'],
                'approach' => 'Define scope, verify facts, prioritize material issues, document decisions, and review progress.',
                'pitfalls' => ['Relying on assumptions.', 'Ignoring deadlines.', 'Failing to assign ownership.'],
            ],
        };
    }

    private function inlineImage(string $slug): ?array
    {
        return [
            'preparing-for-an-immigration-consultation' => [
                'src' => '/images/illustrations/immigration-family.svg',
                'alt' => 'Family reviewing immigration planning documents together',
            ],
            'privacy-program-readiness-checklist' => [
                'src' => '/images/illustrations/privacy-compliance.svg',
                'alt' => 'Executive privacy counsel reviewing a governance program',
            ],
            'building-an-effective-compliance-program' => [
                'src' => '/images/illustrations/regulatory-governance.svg',
                'alt' => 'Compliance professionals reviewing governance priorities',
            ],
            'hipaa-vendor-review-essentials' => [
                'src' => '/images/illustrations/healthcare-compliance.svg',
                'alt' => 'Healthcare compliance review in a professional setting',
            ],
            'responsible-ai-governance-business-guide' => [
                'src' => '/images/illustrations/ai-governance.svg',
                'alt' => 'Responsible AI governance planning session',
            ],
            'cyber-incident-legal-readiness-checklist' => [
                'src' => '/images/illustrations/cybersecurity-readiness.svg',
                'alt' => 'Legal and operational incident readiness planning',
            ],
            'saas-agreement-review-checklist' => [
                'src' => '/images/illustrations/technology-contracts.svg',
                'alt' => 'Attorney reviewing technology contract terms',
            ],
        ][$slug] ?? null;
    }
}
