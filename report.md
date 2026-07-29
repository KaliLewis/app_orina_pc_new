# ORINA LAW P.C. | WEBSITE EXPANSION ALIGNMENT REPORT

## IMMIGRATION | PRIVACY & COMPLIANCE

**Prepared for:** Dr. Jephnei Orina  
**Firm:** Orina Law Professional Corporation  
**Status:** Staging review and approval  
**Source instructions:** `public/instructions/Orina_Law_Website_Expansion_Instructions.pdf`  
**Review date:** July 20, 2026

> **CONFIDENTIAL PROJECT REPORT**  
> This report evaluates the current staging website against the Website Expansion Instructions. It does not authorize publication. The redesigned website must remain restricted until legal, content, design, mobile, and form review is complete and written approval is provided by Dr. Jephnei Orina.

---

## EXECUTIVE SUMMARY

The current website materially follows the Website Expansion Instructions and presents Orina Law P.C. as an immigration, privacy, and compliance law firm.

The implementation preserves Immigration Law as a distinct principal practice and adds Privacy & Compliance Law as a separate, business-facing division. Visitors are given two clear service paths at entry: Immigration legal services for individuals and families, and Privacy & Compliance counsel for companies and organizations. Each path has its own navigation, content, consultation language, and intake experience.

The website also implements the instructed Privacy & Compliance service structure, subscription plans, leadership credentials, industries, national positioning, SEO language, ethical disclaimers, privacy notice, secure staging restriction, role-based administration foundation, and responsive design system. The language consistently presents the firm as a law firm first and avoids describing it as a cybersecurity engineering, penetration-testing, digital-forensics, managed-security, technology, or general consulting company.

The project is appropriately maintained as a staging build. Items that depend on final operational configuration, approved professional assets, or final content approval are identified in the Pre-Publication Action Register below and do not change the conclusion that the expansion instructions have guided and been followed in the current implementation.

## ALIGNMENT CONCLUSION

| Review area | Current alignment |
|---|---|
| Two principal practice areas | Implemented |
| Separate client journeys | Implemented |
| Immigration practice preserved | Implemented |
| Privacy & Compliance practice and detailed services | Implemented |
| Subscription-based legal-service presentation | Implemented |
| Leadership and industries content | Implemented in the Privacy & Compliance experience |
| Separate consultation calls to action and intake handling | Implemented |
| Ethical language, disclaimers, and privacy notice | Implemented |
| SEO titles, descriptions, headings, and URLs | Implemented for principal and service pages |
| Staging restriction and approval control | Implemented |
| Final approved assets, newsletter, and operational controls | Pre-publication completion or verification required |

---

## 1. MAIN NAVIGATION

The navigation follows the required separation between Immigration and Privacy & Compliance. The site uses an audience-led structure so visitors immediately identify which part of the firm serves them. Immigration visitors receive Immigration navigation; business visitors receive Privacy & Compliance navigation, including a prominent Subscription Plans item. A confirmation control allows a visitor to switch between the two experiences.

The implemented routes include:

- Home and audience selection;
- Immigration overview, Family Immigration, Adjustment of Status, Naturalization, Humanitarian Immigration, and Immigration Consultation;
- Privacy & Compliance overview, Data Privacy, Regulatory Compliance, Healthcare Privacy and Compliance, Artificial Intelligence Governance, Cybersecurity Legal Preparedness, Technology and Data Contracts, and Privacy & Compliance Consultation;
- Subscription Plans, About, Resources, Privacy Notice, Website Disclaimer, and Accessibility.

This structure satisfies the instruction that Privacy & Compliance must be prominent and that the two practices must not be collapsed into a general Practice Areas menu. The implementation makes the distinction even clearer by maintaining context-specific desktop and mobile menus.

**Implementation evidence:** `routes/web.php`, `resources/views/audience-selection.blade.php`, and `resources/views/components/public/header.blade.php`.

## 2. HOMEPAGE AND CLIENT PATHS

The first visitor screen presents both principal practices without crowding the page. It offers two equally prominent paths:

- **Immigration legal services** for individuals and families; and
- **Privacy & Compliance counsel** for businesses and organizations.

After selection, the visitor enters a focused practice experience. Immigration content remains intact and prominent, while Privacy & Compliance receives an equally professional but visually distinct presentation. The navy, white, and restrained gold design language remains consistent across both experiences.

The broader homepage composition also uses the instructed firm positioning, including the title **“Orina Law P.C. | Immigration, Privacy & Compliance Attorneys”** and separate practice-area calls to action.

**Implementation evidence:** `resources/views/audience-selection.blade.php`, `resources/views/welcome.blade.php`, and `tests/Feature/AudienceExperienceTest.php`.

## 3. PRIVACY & COMPLIANCE LANDING PAGE

The principal page is titled **Privacy & Compliance Law** and uses the instructed headline:

> **Your Outsourced Privacy & Compliance Legal Department**

The introduction describes subscription-based, attorney-led counsel for startups, growing businesses, healthcare organizations, technology companies, professional service firms, and other organizations handling personal or regulated information. It explains that the team assists with legal guidance, compliance program development, policy implementation, vendor risk, contracts, training, AI governance, incident preparedness, and executive reporting.

The complete instructed service architecture is represented through the landing page and dedicated detail pages:

1. Data Privacy;
2. Regulatory Compliance;
3. Healthcare Privacy and Compliance;
4. Artificial Intelligence Governance;
5. Cybersecurity Legal Preparedness; and
6. Technology and Data Contracts.

The detailed service lists reflect the subject matter in the instructions, including state privacy laws, privacy programs and notices, data mapping, retention, impact assessments, HIPAA guidance, compliance monitoring, AI governance, incident preparedness, vendor risk, SaaS agreements, data processing agreements, and cross-border provisions.

The Cybersecurity Legal Preparedness page expressly states that the firm is not a cybersecurity engineering, penetration-testing, digital-forensics, or managed-security company. This follows the required service-description limitation.

**Implementation evidence:** `resources/views/pages/privacy-compliance.blade.php`, `resources/views/pages/service-detail.blade.php`, and the Privacy & Compliance route group in `routes/web.php`.

## 4. PRIVACY & COMPLIANCE SUBSCRIPTION PLANS

The website includes a separate **Privacy & Compliance Subscription Plans** page. The plans are presented as coordinated, recurring, attorney-led services and defined deliverables—not as blocks of hours.

The instructed four-plan structure is implemented:

- **Essential — $2,000 per month**;
- **Professional — $5,000 per month**;
- **Executive — $10,000 per month**; and
- **Enterprise — Tailored pricing**.

The Professional Plan is visually marked **Most Popular** and receives emphasized styling. The plan descriptions and deliverables track the instructions, including assigned legal and compliance personnel, strategy meetings, policy work, contract review, assessments, AI governance, training, executive reporting, incident-response support, and coordination with other advisers where appropriate.

The page does not offer direct online purchase or checkout. It directs prospective clients to **Schedule a Privacy & Compliance Consultation** and states that representation begins only after consultation, conflict review, scope approval, and a signed engagement agreement.

**Implementation evidence:** `resources/views/pages/subscriptions.blade.php`.

## 5. TEAM AND LEADERSHIP

The Privacy & Compliance experience includes a dedicated leadership presentation with consistent image dimensions, cropping, background treatment, titles, biographies, and credentials.

**Dr. Jephnei Orina** is presented as **Founder and Managing Privacy & Compliance Attorney**, with the following highlighted qualifications:

- Licensed in Texas, Massachusetts, and Kenya;
- S.J.D. focused on data privacy; and
- CIPP/US certified.

His summary addresses data privacy, regulatory compliance, commercial transactions, cross-border matters, and executive legal guidance.

**Winny Koech** is presented as **Director of Privacy & Compliance**, with the following highlighted qualifications:

- CIPP/E, CIPP/US, CIPM, and AIGP;
- LL.M. in Cybersecurity Law and Policy; and
- Kenyan Bar License.

Her summary addresses GDPR, CCPA/CPRA, HIPAA, GLBA, AI governance, vendor risk, incident response, and executive reporting.

The leadership section is presently placed prominently on the Privacy & Compliance landing page rather than duplicated on the general About page. This preserves the instructed leadership content within the most relevant client journey. Final approved professional headshots should replace the staged professional-workspace image before publication.

**Implementation evidence:** `resources/views/pages/privacy-compliance.blade.php` and `resources/views/pages/about.blade.php`.

## 6. INDUSTRIES WE SERVE

The Privacy & Compliance landing page contains an **Industries We Serve** section. It addresses the intended business audiences, including healthcare and health technology, artificial intelligence, SaaS and software, professional services, financial services and fintech, insurance, e-commerce and digital platforms, marketing and advertising, nonprofits, education, staffing and human resources, and businesses operating between the United States and Africa.

This placement keeps the industries connected to the business-facing practice and supports qualified consultation requests.

**Implementation evidence:** `resources/views/pages/privacy-compliance.blade.php`.

## 7. NATIONAL POSITIONING

The business-facing experience uses the approved national positioning: Orina Law P.C. provides virtual privacy and compliance counsel to businesses across the United States, subject to attorney licensing requirements, applicable professional-responsibility rules, governing law, and the scope of each engagement.

The website avoids prohibited statements such as “licensed nationwide,” “authorized to practice in all 50 states,” “guaranteed compliance,” and “complete legal protection.” Where relevant, it refers to multi-state guidance and coordination with local counsel and other advisers.

**Implementation evidence:** `resources/views/pages/privacy-compliance.blade.php`, `resources/views/pages/subscriptions.blade.php`, `resources/views/pages/service-detail.blade.php`, and `resources/views/pages/legal-document.blade.php`.

## 8. CALLS TO ACTION AND INTAKE FORMS

The site implements separate consultation calls to action:

- **Schedule an Immigration Consultation**; and
- **Schedule a Privacy & Compliance Consultation**.

The shared consultation interface changes its title, explanation, practice value, and visible fields according to the selected practice. The Privacy & Compliance intake includes the instructed fields for name, company, job title, email, telephone, website, industry, number of employees, states or countries of operation, type of personal or regulated information handled, current concern summary, preferred subscription plan, desired start date, and an active incident, investigation, or deadline indicator.

The required warning is displayed directly above submission:

> Do not submit confidential, privileged, sensitive, or time-critical information through this form. Submission does not create an attorney-client relationship.

Submissions are server-side validated, the matter summary is sanitized, a honeypot provides low-data spam protection, submission traffic is rate limited, and Immigration and Privacy & Compliance requests are delivered to separately configured recipients.

**Implementation evidence:** `resources/views/components/public/consultation-drawer.blade.php`, `app/Http/Requests/StoreConsultationRequest.php`, `app/Http/Controllers/ConsultationController.php`, `app/Support/SanitizesRichText.php`, `config/contact.php`, and `tests/Feature/ConsultationSubmissionTest.php`.

## 9. DESIGN DIRECTION

The website uses navy, white, and restrained gold accents; clean serif and sans-serif typography; professional legal, governance, healthcare, privacy, and business imagery; clear comparison cards; and responsive layouts.

The design avoids reliance on gavels, scales, courthouse imagery, locks, and generic hacker imagery. Cards, menus, consultation controls, image fallbacks, mobile layouts, reduced-motion handling, semantic headings, alternative text, focus treatment, and a skip link support accessibility and usability.

Responsive images use controlled aspect ratios, lazy loading where appropriate, local WebP fallbacks, and stable image dimensions. The navigation includes separate desktop and mobile implementations.

**Implementation evidence:** `resources/css/app.css`, `resources/css/orina-homepage-additions.css`, `resources/views/layouts/public.blade.php`, `resources/views/components/public/responsive-image.blade.php`, and `resources/views/components/public/header.blade.php`.

## 10. SEARCH ENGINE OPTIMIZATION

Separate page titles, meta descriptions, headings, and URLs are implemented for the principal practice and its service pages.

Examples include:

- Homepage title: **Orina Law P.C. | Immigration, Privacy & Compliance Attorneys**;
- Privacy & Compliance title: **Privacy & Compliance Attorneys for Businesses | Orina Law P.C.**;
- Privacy & Compliance meta description covering subscription-based counsel, data privacy, HIPAA, AI governance, contracts, vendor risk, training, and regulatory guidance;
- `/immigration`;
- `/privacy-compliance`;
- `/privacy-compliance/data-privacy`;
- `/privacy-compliance/healthcare-compliance`;
- `/privacy-compliance/ai-governance`; and
- `/privacy-compliance/technology-data-contracts`.

The final path used for subscription plans is `/subscription-plans`. It is clear and search-friendly while preserving the instructed page title and content. Because this remains a restricted staging site, pages emit `noindex, nofollow` when the staging password is configured. Search indexing should be enabled only after written launch approval.

**Implementation evidence:** `resources/views/layouts/public.blade.php`, the page-level Blade templates, and `routes/web.php`.

## 11. RESOURCES AND LEGAL UPDATES

The Resources section is separated by visitor experience. Immigration visitors receive Immigration resources. Business visitors receive subject-focused resources for Data Privacy, Healthcare Compliance, and AI Governance, with links into the related legal services. The page description also covers regulatory compliance, cybersecurity legal preparedness, and technology contracts.

Resource copy is expressly informational and does not replace legal advice. The instructed **Privacy & Compliance Legal Updates** newsletter form is a pre-publication content and processing item and should be activated only after its subscriber storage, consent language, retention process, privacy-notice disclosure, and delivery provider have been approved.

**Implementation evidence:** `resources/views/pages/resources.blade.php`.

## 12. DISCLAIMERS AND ETHICAL LANGUAGE

The website includes a dedicated Website Disclaimer and repeats shorter protections at material decision points, including intake forms, practice pages, leadership content, resources, and subscription content.

The website states that:

- Website information is general and is not legal advice;
- Viewing the website, submitting a form, or communicating with the firm does not create an attorney-client relationship;
- Confidential or sensitive information should not be submitted before representation is confirmed;
- Prior results do not guarantee a similar outcome; and
- Legal services remain subject to conflict review, licensing requirements, professional-responsibility rules, governing law, scope approval, and a signed engagement agreement.

The disclaimer rejects guarantees of compliance, audit outcomes, incident prevention, and legal, regulatory, financial, or business results. This follows the instructed ethical limitations.

**Implementation evidence:** the `website-disclaimer` route in `routes/web.php`, `resources/views/pages/legal-document.blade.php`, `resources/views/components/public/consultation-drawer.blade.php`, and `resources/views/components/public/footer.blade.php`.

## 13. TECHNICAL AND PRIVACY REQUIREMENTS

The current application includes the following safeguards:

- CSRF protection on form submissions;
- Server-side validation and controlled field lengths;
- Sanitization of rich-text matter summaries;
- Request throttling on staging access and consultation submission routes;
- A low-data honeypot for spam protection;
- Practice-specific intake recipients;
- A website privacy notice describing intake information, purpose, service providers, recipients, retention, and user questions;
- Password protection for the complete staging website;
- `noindex, nofollow` while staging access is enabled;
- Authenticated and verified administrative routes;
- Role- and permission-based access controls for the administration area; and
- Automated feature tests for staging access, audience separation, intake routing, and sanitization.

Encrypted transmission, secure mail delivery, multifactor authentication, backup execution and restoration, production log controls, cookie behavior, analytics and marketing integrations, and final desktop/tablet/mobile checks depend on the selected production infrastructure. These must be verified in the deployment review before launch. The current templates do not include application-level Google Analytics, Meta Pixel, session-replay, chat, scheduling, payment, or marketing tracking scripts; any infrastructure-level or subsequently added technologies must still be inventoried and reflected accurately in the privacy notice.

**Implementation evidence:** `bootstrap/app.php`, `app/Http/Middleware/RequireSitePassword.php`, `config/site-access.php`, `routes/admin.php`, `app/Enums/Role.php`, `app/Enums/Permission.php`, and the feature tests in `tests/Feature`.

## 14. FIRM DESCRIPTION AND POSITIONING

Across the entry screen, metadata, Immigration experience, Privacy & Compliance experience, About page, and footer, the site consistently communicates the instructed firm description:

Orina Law P.C. is an immigration, privacy, and compliance law firm serving individuals, families, professionals, and businesses. The Immigration practice addresses family-based immigration, adjustment of status, naturalization, humanitarian matters, and related processes. The Privacy & Compliance practice serves as an outsourced legal and compliance department for businesses requiring ongoing privacy counsel, regulatory guidance, policies, training, contracts, AI governance, and risk management.

The implementation consistently uses attorney-led and law-firm language. It does not reposition the firm as a software provider, managed-security company, or general consulting company.

## 15. REQUIRED PROJECT DELIVERABLES

The current staging application provides the functional equivalent of the instructed website deliverables:

| Required deliverable | Current evidence |
|---|---|
| Proposed revised sitemap | Implemented route structure in `routes/web.php` |
| Homepage showing both principal practices | Audience-selection entry and expanded homepage template |
| Privacy & Compliance landing page | `resources/views/pages/privacy-compliance.blade.php` |
| Subscription-plans page | `resources/views/pages/subscriptions.blade.php` |
| Updated About and Team content | About page plus prominent practice leadership section |
| Separate consultation experiences | Practice-aware intake drawer and separate recipient routing |
| SEO titles, descriptions, headings, and URLs | Page metadata and named routes |
| Privacy notice and disclaimer placement | Dedicated footer-linked legal pages and contextual warnings |
| Desktop, tablet, and mobile presentation | Responsive Tailwind layouts and mobile navigation; final device QA remains required |
| Restricted staging review | Password middleware, staging access page, and automated access tests |

---

## PRE-PUBLICATION ACTION REGISTER

The instructions have been incorporated into the current staging implementation. The following items should be completed or confirmed before written launch approval:

1. Replace the temporary leadership imagery with approved, consistently cropped professional headshots for Dr. Jephnei Orina and Winny Koech.
2. Confirm whether leadership should also be duplicated on the general About page or remain prominently within the Privacy & Compliance landing page.
3. If strict plan-by-plan placement is preferred, repeat the same consultation button inside each subscription plan card; the current page uses one shared consultation call to action below all plans and provides no checkout.
4. Add the **Privacy & Compliance Legal Updates** newsletter only after the subscriber workflow, consent text, retention rules, privacy notice, and delivery provider are approved.
5. Complete legal and content review of all biographies, credentials, service descriptions, prices, contact details, and national-positioning language.
6. Verify HTTPS enforcement, secure mail transport, production secrets, restricted logging, multifactor authentication, backups and restoration, dependency monitoring, and administrative permissions in the final hosting environment.
7. Inventory and approve all tracking, scheduling, payment, chat, analytics, and marketing tools. Implement consent controls before enabling any nonessential technology where required.
8. Perform and document desktop, tablet, mobile, keyboard, contrast, form-delivery, broken-link, and performance testing on the final staging URL.
9. Keep staging password protection and search-engine blocking active until final approval.
10. Publish only after written approval from Dr. Jephnei Orina.

## FINAL ASSESSMENT

The current website demonstrates that the Website Expansion Instructions were followed in the architecture, principal-practice positioning, audience separation, service content, subscription presentation, leadership content, intake design, ethical safeguards, SEO structure, visual direction, and staging controls.

The remaining items are appropriately treated as final approval, asset, content, deployment, and operational-verification tasks. Subject to completion of the Pre-Publication Action Register and written approval, the staging website is aligned with the intended expansion of Orina Law P.C. into two prominent and clearly distinguished principal practice areas: **Immigration Law** and **Privacy & Compliance Law**.

---

**CONFIDENTIAL PROJECT REPORT**  
Orina Law Professional Corporation
