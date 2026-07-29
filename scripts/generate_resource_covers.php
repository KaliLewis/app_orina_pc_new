<?php

declare(strict_types=1);

$root = dirname(__DIR__);

$covers = [
    'immigration/consultation-preparation.svg' => ['Preparing for an Immigration Consultation', 'calendar', 'folder', 'checklist'],
    'immigration/family-document-planning.svg' => ['Family Immigration Document Planning Guide', 'house', 'folder', 'heart'],
    'immigration/status-readiness.svg' => ['Adjustment of Status Readiness Checklist', 'passport', 'route', 'checklist'],
    'immigration/naturalization-preparation.svg' => ['Naturalization Preparation Guide', 'building', 'star', 'certificate'],
    'immigration/agency-notice.svg' => ['Responding to an Immigration Agency Notice', 'envelope', 'alert', 'document'],
    'data-privacy/program-readiness.svg' => ['Privacy Program Readiness Checklist', 'shield', 'checklist', 'lock'],
    'data-privacy/data-inventory.svg' => ['Building a Useful Data Inventory', 'database', 'grid', 'tag'],
    'data-privacy/notice-review.svg' => ['Privacy Notice Review Guide', 'browser', 'magnifier', 'document'],
    'data-privacy/request-workflow.svg' => ['Consumer Privacy Request Workflow', 'inbox', 'route', 'clock'],
    'data-privacy/vendor-review.svg' => ['Vendor Privacy Review Questions', 'network', 'shield', 'magnifier'],
    'regulatory-compliance/effective-program.svg' => ['Building an Effective Compliance Program', 'building', 'gear', 'checklist'],
    'regulatory-compliance/risk-assessment.svg' => ['Compliance Risk Assessment Planning', 'matrix', 'gauge', 'alert'],
    'regulatory-compliance/policy-lifecycle.svg' => ['Policy Management Lifecycle Guide', 'document', 'cycle', 'calendar'],
    'regulatory-compliance/review-preparation.svg' => ['Preparing for a Compliance Review', 'binder', 'magnifier', 'checklist'],
    'regulatory-compliance/executive-reporting.svg' => ['Executive Compliance Reporting Guide', 'chart', 'document', 'building'],
    'healthcare-compliance/vendor-review.svg' => ['HIPAA Vendor Review Essentials', 'medical', 'network', 'shield'],
    'healthcare-compliance/privacy-policy.svg' => ['Healthcare Privacy Policy Review', 'medical', 'document', 'lock'],
    'healthcare-compliance/workforce-training.svg' => ['Workforce HIPAA Training Plan', 'presentation', 'medical', 'checklist'],
    'healthcare-compliance/incident-intake.svg' => ['Healthcare Incident Intake Checklist', 'medical', 'alert', 'clock'],
    'healthcare-compliance/associate-agreement.svg' => ['Business Associate Agreement Review Guide', 'contract', 'link', 'medical'],
    'ai-governance/responsible-governance.svg' => ['Responsible AI Governance: A Business Guide', 'chip', 'orbit', 'shield'],
    'ai-governance/acceptable-use.svg' => ['AI Acceptable Use Policy Checklist', 'chip', 'document', 'guardrail'],
    'ai-governance/vendor-diligence.svg' => ['AI Vendor Due Diligence Questions', 'chip', 'server', 'magnifier'],
    'ai-governance/risk-assessment.svg' => ['AI Risk Assessment Framework', 'chip', 'matrix', 'gauge'],
    'ai-governance/human-oversight.svg' => ['Human Oversight for AI Systems', 'eye', 'chip', 'checklist'],
    'cybersecurity/readiness-checklist.svg' => ['Cyber Incident Legal Readiness Checklist', 'shield', 'server', 'checklist'],
    'cybersecurity/first-24-hours.svg' => ['First 24 Hours of a Data Incident', 'clock', 'breach', 'alert'],
    'cybersecurity/breach-notification.svg' => ['Data Breach Notification Decision Guide', 'envelope', 'alert', 'network'],
    'cybersecurity/tabletop-planning.svg' => ['Incident Response Tabletop Planning', 'tabletop', 'cards', 'clock'],
    'cybersecurity/third-party-coordination.svg' => ['Third-Party Incident Coordination Guide', 'network', 'broken-link', 'shield'],
    'technology-contracts/saas-review.svg' => ['SaaS Agreement Review Checklist', 'cloud', 'browser', 'magnifier'],
    'technology-contracts/data-processing.svg' => ['Data Processing Agreement Essentials', 'database', 'contract', 'route'],
    'technology-contracts/vendor-planning.svg' => ['Technology Vendor Contract Planning', 'server', 'calendar', 'contract'],
    'technology-contracts/cross-border.svg' => ['Cross-Border Data Contract Questions', 'globe', 'route', 'contract'],
    'technology-contracts/contract-exit.svg' => ['Contract Exit and Data Return Checklist', 'database', 'exit', 'return'],
];

$symbols = [
    'document' => '<rect x="18" y="8" width="60" height="80" rx="8"/><path d="M32 30h32M32 45h32M32 60h24"/>',
    'checklist' => '<rect x="14" y="10" width="68" height="76" rx="8"/><path d="m25 32 6 6 11-13M49 32h21M25 55l6 6 11-13M49 55h21"/>',
    'shield' => '<path d="M48 8c14 10 27 12 39 14-2 29-14 47-39 59C23 69 11 51 9 22c12-2 25-4 39-14Z"/><path d="m31 44 11 11 23-25"/>',
    'lock' => '<rect x="18" y="39" width="60" height="43" rx="9"/><path d="M31 39V28a17 17 0 0 1 34 0v11M48 57v10"/>',
    'database' => '<ellipse cx="48" cy="20" rx="34" ry="12"/><path d="M14 20v22c0 7 15 12 34 12s34-5 34-12V20M14 42v22c0 7 15 12 34 12s34-5 34-12V42"/>',
    'grid' => '<rect x="10" y="10" width="76" height="76" rx="8"/><path d="M35 10v76M61 10v76M10 35h76M10 61h76"/>',
    'tag' => '<path d="M12 18v30l36 36 36-36-36-36H18a6 6 0 0 0-6 6Z"/><circle cx="34" cy="34" r="6"/>',
    'browser' => '<rect x="7" y="12" width="82" height="70" rx="8"/><path d="M7 32h82M18 22h1M30 22h1M42 22h1M23 49h50M23 63h34"/>',
    'magnifier' => '<circle cx="40" cy="40" r="27"/><path d="m60 60 25 25"/>',
    'inbox' => '<path d="M10 20h76v58H10zM10 57h22l8 10h16l8-10h22"/><path d="M48 8v36m0 0L34 30m14 14 14-14"/>',
    'clock' => '<circle cx="48" cy="48" r="38"/><path d="M48 25v25l18 10"/>',
    'network' => '<circle cx="48" cy="48" r="12"/><circle cx="18" cy="18" r="9"/><circle cx="78" cy="18" r="9"/><circle cx="18" cy="78" r="9"/><circle cx="78" cy="78" r="9"/><path d="m27 27 12 12m18 0 12-12M27 69l12-12m18 0 12 12"/>',
    'building' => '<path d="M10 82h76M18 74V35h60v39M10 35h76L48 10 10 35Z"/><path d="M31 45v20m17-20v20m17-20v20"/>',
    'gear' => '<circle cx="48" cy="48" r="17"/><path d="M48 8v14m0 52v14M8 48h14m52 0h14M20 20l10 10m36 36 10 10m0-56L66 30M30 66 20 76"/>',
    'matrix' => '<rect x="10" y="10" width="76" height="76" rx="8"/><path d="M48 10v76M10 48h76"/><path d="M20 73 73 20"/>',
    'gauge' => '<path d="M12 70a38 38 0 0 1 72 0"/><path d="m48 65 20-28"/><circle cx="48" cy="65" r="7"/>',
    'alert' => '<path d="M48 9 89 84H7L48 9Z"/><path d="M48 34v24m0 12h.1"/>',
    'cycle' => '<path d="M20 35a32 32 0 0 1 52-12l8 8M76 18l4 13-14 3M76 61a32 32 0 0 1-52 12l-8-8M20 78l-4-13 14-3"/>',
    'calendar' => '<rect x="10" y="18" width="76" height="68" rx="8"/><path d="M10 38h76M30 8v20M66 8v20M27 54h12m12 0h12M27 69h12m12 0h12"/>',
    'binder' => '<rect x="18" y="8" width="60" height="80" rx="7"/><path d="M32 8v80M48 28h20M48 43h20M48 58h15"/>',
    'chart' => '<path d="M10 84V12m0 72h78"/><rect x="23" y="55" width="12" height="20"/><rect x="45" y="39" width="12" height="36"/><rect x="67" y="21" width="12" height="54"/>',
    'medical' => '<rect x="13" y="13" width="70" height="70" rx="16"/><path d="M39 26h18v13h13v18H57v13H39V57H26V39h13V26Z"/>',
    'presentation' => '<rect x="8" y="12" width="80" height="58" rx="6"/><path d="M48 70v16M29 86h38M24 53l15-15 12 11 20-22"/>',
    'contract' => '<rect x="14" y="8" width="68" height="80" rx="7"/><path d="M28 29h40M28 44h40M28 59h22m6 14c9-10 15 7 25-4"/>',
    'link' => '<path d="M40 63 29 74a18 18 0 0 1-25-25l16-16a18 18 0 0 1 25 0M56 33l11-11a18 18 0 0 1 25 25L76 63a18 18 0 0 1-25 0M32 48h32"/>',
    'chip' => '<rect x="20" y="20" width="56" height="56" rx="12"/><path d="M35 8v12m26-12v12M35 76v12m26-12v12M8 35h12M8 61h12m56-26h12M76 61h12"/><circle cx="48" cy="48" r="13"/>',
    'orbit' => '<circle cx="48" cy="48" r="9"/><ellipse cx="48" cy="48" rx="40" ry="18"/><ellipse cx="48" cy="48" rx="18" ry="40"/><circle cx="82" cy="38" r="4"/><circle cx="38" cy="82" r="4"/>',
    'guardrail' => '<path d="M12 22h72M12 74h72M25 22v52m46-52v52M38 35h20v26H38z"/>',
    'server' => '<rect x="12" y="10" width="72" height="30" rx="7"/><rect x="12" y="56" width="72" height="30" rx="7"/><path d="M25 25h1m12 0h34M25 71h1m12 0h34"/>',
    'eye' => '<path d="M6 48s16-27 42-27 42 27 42 27-16 27-42 27S6 48 6 48Z"/><circle cx="48" cy="48" r="13"/>',
    'breach' => '<path d="M48 8c14 10 27 12 39 14-2 29-14 47-39 59C23 69 11 51 9 22c12-2 25-4 39-14Z"/><path d="m55 19-13 23 14 5-17 30"/>',
    'tabletop' => '<ellipse cx="48" cy="56" rx="40" ry="24"/><path d="M24 56h48M48 32v48"/><circle cx="29" cy="45" r="5"/><circle cx="67" cy="45" r="5"/><circle cx="29" cy="67" r="5"/><circle cx="67" cy="67" r="5"/>',
    'cards' => '<rect x="18" y="15" width="48" height="62" rx="6" transform="rotate(-8 42 46)"/><rect x="34" y="19" width="48" height="62" rx="6" transform="rotate(8 58 50)"/><path d="M47 40h22M47 52h18"/>',
    'broken-link' => '<path d="m40 62-11 12A18 18 0 0 1 4 49l15-16a18 18 0 0 1 22-3M56 34l11-12a18 18 0 0 1 25 25L77 63a18 18 0 0 1-22 3M39 48h18M48 20v-9m0 74v-9"/>',
    'cloud' => '<path d="M24 76h49a17 17 0 0 0 2-34 28 28 0 0 0-53-5A20 20 0 0 0 24 76Z"/>',
    'globe' => '<circle cx="48" cy="48" r="39"/><path d="M9 48h78M48 9c14 13 21 26 21 39S62 74 48 87C34 74 27 61 27 48S34 22 48 9Z"/>',
    'route' => '<circle cx="18" cy="72" r="8"/><circle cx="78" cy="22" r="8"/><path d="M26 72h18c13 0 13-24 26-24h8M65 34l13-12-13-12"/>',
    'exit' => '<path d="M18 86V12h48v74M42 48h48M76 34l14 14-14 14"/><circle cx="54" cy="52" r="3"/>',
    'return' => '<path d="M82 31H35a21 21 0 0 0 0 42h31M47 17 32 31l15 14"/>',
    'folder' => '<path d="M8 29h32l8 10h40v43H8V29Z"/><path d="M8 29V17h30l8 12"/>',
    'house' => '<path d="m8 45 40-34 40 34M18 40v45h60V40M39 85V57h18v28"/>',
    'heart' => '<path d="M48 82 15 51C-3 32 21 9 39 25l9 9 9-9c18-16 42 7 24 26L48 82Z"/>',
    'passport' => '<rect x="17" y="8" width="62" height="80" rx="8"/><circle cx="48" cy="45" r="19"/><path d="M29 45h38M48 26c7 7 10 13 10 19s-3 12-10 19c-7-7-10-13-10-19s3-12 10-19Z"/>',
    'star' => '<path d="m48 8 11 25 27 3-20 18 6 27-24-14-24 14 6-27-20-18 27-3L48 8Z"/>',
    'certificate' => '<rect x="10" y="10" width="76" height="57" rx="7"/><path d="M27 29h42M27 43h30M39 67l-8 21 17-8 17 8-8-21"/>',
    'envelope' => '<rect x="7" y="18" width="82" height="62" rx="8"/><path d="m9 25 39 31 39-31M9 74l28-27m50 27L59 47"/>',
];

$accents = ['#25B5C4', '#7C6DE8', '#3AA76D', '#D76565', '#5B8DEF', '#B7791F', '#9B6BCB'];

foreach ($covers as $relative => [$title, $primary, $secondary, $tertiary]) {
    $accent = $accents[abs(crc32($relative)) % count($accents)];
    $primarySvg = $symbols[$primary];
    $secondarySvg = $symbols[$secondary];
    $tertiarySvg = $symbols[$tertiary];
    $safeTitle = htmlspecialchars($title, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $signature = substr(hash('sha256', $relative.'|'.$primary.'|'.$secondary.'|'.$tertiary), 0, 12);

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" role="img" aria-label="{$safeTitle} cover illustration" data-cover-signature="{$signature}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#07144F"/><stop offset=".62" stop-color="#0F2486"/><stop offset="1" stop-color="{$accent}"/></linearGradient>
    <linearGradient id="gold" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#F1C453"/><stop offset="1" stop-color="#B7791F"/></linearGradient>
    <pattern id="grid" width="44" height="44" patternUnits="userSpaceOnUse"><path d="M44 0H0V44" fill="none" stroke="#fff" stroke-opacity=".07"/></pattern>
  </defs>
  <rect width="1200" height="800" fill="url(#bg)"/><rect width="1200" height="800" fill="url(#grid)"/>
  <circle cx="160" cy="105" r="220" fill="#fff" opacity=".08"/><circle cx="1080" cy="720" r="285" fill="#D6A23A" opacity=".14"/>
  <path d="M0 690C230 590 390 760 620 650S970 530 1200 650V800H0Z" fill="#fff" opacity=".06"/>
  <g>
    <rect x="130" y="100" width="940" height="600" rx="48" fill="#F9FFFF" fill-opacity=".98"/>
    <rect x="170" y="140" width="860" height="520" rx="32" fill="#EEF3FF"/>
    <path d="M170 222H1030" stroke="#D5DFF5" stroke-width="2"/>
    <circle cx="212" cy="181" r="9" fill="#D6A23A"/><circle cx="244" cy="181" r="9" fill="#0F2486" opacity=".35"/><circle cx="276" cy="181" r="9" fill="#0F2486" opacity=".2"/>
    <g transform="translate(260 280) scale(2.55)" fill="none" stroke="#07144F" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">{$primarySvg}</g>
    <g transform="translate(620 274) scale(1.8)" fill="none" stroke="#0F2486" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">{$secondarySvg}</g>
    <g transform="translate(790 420) scale(1.35)" fill="none" stroke="#B7791F" stroke-width="7" stroke-linecap="round" stroke-linejoin="round">{$tertiarySvg}</g>
    <path d="M555 485c55-68 110-86 174-68" fill="none" stroke="url(#gold)" stroke-width="10" stroke-linecap="round" stroke-dasharray="15 18"/>
  </g>
  <path d="M994 78h92M1040 32v92" stroke="url(#gold)" stroke-width="10" stroke-linecap="round" opacity=".85"/>
</svg>
SVG;

    $path = $root.'/public/images/resource-covers/'.$relative;
    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0775, true);
    }
    file_put_contents($path, $svg);
}

fwrite(STDOUT, sprintf("Generated %d title-specific resource covers.\n", count($covers)));
