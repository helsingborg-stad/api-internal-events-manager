<?php

namespace InternalEventsManager\Taxonomies;

class StaffRole extends Taxonomy
{
    public function getName(): string
    {
        return 'staff-role';
    }

    public function getObjectType(): string
    {
        return 'offering';
    }

    public function getArgs(): array
    {
        return array(
            'show_in_rest'      => true,
            'public'            => true,
            'hierarchical'      => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'meta_box_cb'       => false,
        );
    }

    public function getLabelSingular(): string
    {
        return $this->wpService->__('Staff role', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Staff roles', 'api-internal-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'teachers'        => $this->wpService->__('Teachers', 'api-internal-events-manager'),
            'preschool-staff' => $this->wpService->__('Preschool staff', 'api-internal-events-manager'),
            'school-leaders'  => $this->wpService->__('School leaders', 'api-internal-events-manager'),
            'student-health'  => $this->wpService->__('Student health', 'api-internal-events-manager'),
            'administration'  => $this->wpService->__('Administration', 'api-internal-events-manager'),
            'all-staff'       => $this->wpService->__('All staff', 'api-internal-events-manager'),
        ];
    }
}
