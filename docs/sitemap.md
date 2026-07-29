# Orina Law P.C. Revised Sitemap

This sitemap reflects the implemented public routes and the required project deliverables documented in `report.md`. It preserves two distinct audience journeys while keeping firm-wide utility and legal pages accessible from both experiences.

```mermaid
flowchart TD
    siteAccess(["Restricted staging access"])
    gateway{"Choose service path"}

    siteAccess --> gateway

    subgraph individualJourney ["Individuals and families"]
        direction TB
        immigrationHome["Immigration Law landing"]
        family["Family Immigration"]
        adjustment["Adjustment of Status"]
        naturalization["Naturalization"]
        humanitarian["Humanitarian Immigration"]
        immigrationConsult[/"Immigration consultation"/]

        immigrationHome --> family
        immigrationHome --> adjustment
        immigrationHome --> naturalization
        immigrationHome --> humanitarian
        immigrationHome --> immigrationConsult
    end

    subgraph businessJourney ["Businesses and organizations"]
        direction TB
        privacyHome["Privacy and Compliance landing"]
        dataPrivacy["Data Privacy"]
        regulatory["Regulatory Compliance"]
        healthcare["Healthcare Privacy and Compliance"]
        aiGovernance["Artificial Intelligence Governance"]
        cybersecurity["Cybersecurity Legal Preparedness"]
        contracts["Technology and Data Contracts"]
        plans["Subscription Plans"]
        businessConsult[/"Privacy and Compliance consultation"/]

        privacyHome --> dataPrivacy
        privacyHome --> regulatory
        privacyHome --> healthcare
        privacyHome --> aiGovernance
        privacyHome --> cybersecurity
        privacyHome --> contracts
        privacyHome --> plans
        privacyHome --> businessConsult
        plans --> businessConsult
    end

    subgraph sharedPages ["Firm-wide pages"]
        direction LR
        about["About and leadership"]
        resources["Audience-aware Resources"]
        privacyNotice["Privacy Notice"]
        disclaimer["Website Disclaimer"]
        accessibility["Accessibility"]
    end

    subgraph futureDeliverable ["Outstanding before launch"]
        newsletter["Privacy and Compliance Legal Updates"]
    end

    gateway -->|"Individuals"| immigrationHome
    gateway -->|"Businesses"| privacyHome
    immigrationHome <-.->|"Confirmed switch"| privacyHome

    immigrationHome --> about
    immigrationHome --> resources
    privacyHome --> about
    privacyHome --> resources
    about --> privacyNotice
    resources --> disclaimer
    disclaimer --> accessibility
    privacyHome -.->|"Pending approval"| newsletter

    classDef implemented fill:#CDF4D3,stroke:#66D575
    classDef action fill:#C2E5FF,stroke:#3DADFF
    classDef pending fill:#FFECBD,stroke:#FFC943
    classDef gate fill:#DCCCFF,stroke:#874FFF

    class siteAccess gate
    class gateway,immigrationConsult,businessConsult action
    class immigrationHome,family,adjustment,naturalization,humanitarian,privacyHome,dataPrivacy,regulatory,healthcare,aiGovernance,cybersecurity,contracts,plans,about,resources,privacyNotice,disclaimer,accessibility implemented
    class newsletter pending

    style individualJourney fill:#F2F7FF,stroke:#3DADFF
    style businessJourney fill:#FFF9E8,stroke:#FFC943
    style sharedPages fill:#F5F5F5,stroke:#B3B3B3
    style futureDeliverable fill:#FFF4DD,stroke:#FF9E42
```

## Deliverable alignment

| Required deliverable | Sitemap representation | Status |
|---|---|---|
| Proposed revised sitemap | This document and the route hierarchy above | Implemented |
| Homepage showing both principal practices | Service-path gateway | Implemented |
| Privacy & Compliance landing page | Privacy and Compliance landing | Implemented |
| Subscription-plans page | Subscription Plans | Implemented |
| Updated About and Team content | About and leadership | Implemented |
| Separate consultation experiences | Two audience-specific consultation actions | Implemented |
| SEO titles, descriptions, headings, and URLs | Dedicated landing and service-page nodes | Implemented |
| Privacy notice and disclaimer placement | Firm-wide legal pages | Implemented |
| Desktop, tablet, and mobile presentation | One hierarchy delivered through responsive navigation | Final device QA pending |
| Restricted staging review | Restricted staging access | Implemented |
| Privacy & Compliance Legal Updates | Outstanding business resource | Pending workflow and approval |

## Route reference

- `/` — audience-selection gateway
- `/immigration` — Immigration Law landing and service routes
- `/privacy-compliance` — Privacy & Compliance landing and service routes
- `/subscription-plans` — business subscription plans
- `/about` and `/resources` — shared, audience-aware content
- `/privacy-notice`, `/website-disclaimer`, and `/accessibility` — footer-linked legal and accessibility pages

The consultation items in the diagram represent the practice-aware intake experience. The current `/immigration/consultation` and `/privacy-compliance/consultation` routes remain placeholder views while the functional consultation drawer submits through `/consultation-request`.
