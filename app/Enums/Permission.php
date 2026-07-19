<?php

namespace App\Enums;

enum Permission: string
{
    case ViewDashboard = 'dashboard.view';

    case ViewUsers = 'users.view';
    case CreateUsers = 'users.create';
    case UpdateUsers = 'users.update';
    case DeleteUsers = 'users.delete';

    case ManageRoles = 'roles.manage';

    case ViewPages = 'pages.view';
    case CreatePages = 'pages.create';
    case UpdatePages = 'pages.update';
    case PublishPages = 'pages.publish';
    case DeletePages = 'pages.delete';

    case ViewResources = 'resources.view';
    case CreateResources = 'resources.create';
    case UpdateResources = 'resources.update';
    case PublishResources = 'resources.publish';
    case DeleteResources = 'resources.delete';

    case ManageTeam = 'team.manage';

    case ViewImmigrationIntakes = 'immigration-intakes.view';
    case UpdateImmigrationIntakes = 'immigration-intakes.update';
    case ExportImmigrationIntakes = 'immigration-intakes.export';

    case ViewComplianceIntakes = 'compliance-intakes.view';
    case UpdateComplianceIntakes = 'compliance-intakes.update';
    case ExportComplianceIntakes = 'compliance-intakes.export';

    case ViewNewsletterSubscribers = 'newsletter.view';
    case ExportNewsletterSubscribers = 'newsletter.export';

    case ViewAnalytics = 'analytics.view';
    case ViewAuditLogs = 'audit-logs.view';

    case ViewSettings = 'settings.view';
    case UpdateSettings = 'settings.update';

    case ApproveLegalContent = 'legal-content.approve';
    case ApproveDeployment = 'deployment.approve';
}
