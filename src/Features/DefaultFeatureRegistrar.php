<?php

declare(strict_types=1);

namespace Eightynine\FilamentSubscription\Features;

final class DefaultFeatureRegistrar implements FeatureRegistrar
{
    /** @return array<int, FeatureDefinition> */
    public function definitions(): array
    {
        return [
            new FeatureDefinition(
                key: 'property_limit',
                name: 'Properties',
                description: 'How many properties a company can create.',
                type: FeatureType::Limit,
                groupName: 'Core limits',
                unit: 'properties',
                sortOrder: 10,
            ),
            new FeatureDefinition(
                key: 'unit_limit',
                name: 'Units',
                description: 'How many units a company can create.',
                type: FeatureType::Limit,
                groupName: 'Core limits',
                unit: 'units',
                sortOrder: 20,
            ),
            new FeatureDefinition(
                key: 'tenant_limit',
                name: 'Tenants',
                description: 'How many tenants a company can create.',
                type: FeatureType::Limit,
                groupName: 'Core limits',
                unit: 'tenants',
                sortOrder: 30,
            ),
            new FeatureDefinition(
                key: 'lease_limit',
                name: 'Leases',
                description: 'How many leases a company can create.',
                type: FeatureType::Limit,
                groupName: 'Core limits',
                unit: 'leases',
                sortOrder: 40,
            ),
            new FeatureDefinition(
                key: 'module_expense_tracking',
                name: 'Expense tracking',
                description: 'Track expenses and vendors.',
                type: FeatureType::Limit,
                groupName: 'Modules',
                sortOrder: 110,
            ),
            new FeatureDefinition(
                key: 'module_vendor_management',
                name: 'Vendor management',
                description: 'Manage vendors and bills.',
                type: FeatureType::Limit,
                groupName: 'Modules',
                sortOrder: 120,
            ),
            new FeatureDefinition(
                key: 'module_reports',
                name: 'Reports',
                description: 'Access reporting and analytics.',
                type: FeatureType::Limit,
                groupName: 'Modules',
                sortOrder: 130,
            ),
            new FeatureDefinition(
                key: 'module_sms_notifications',
                name: 'SMS notifications',
                description: 'Send SMS notifications to tenants.',
                type: FeatureType::Limit,
                groupName: 'Modules',
                sortOrder: 140,
            ),
        ];
    }
}
