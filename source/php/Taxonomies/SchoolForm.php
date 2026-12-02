<?php

namespace InternalEventsManager\Taxonomies;

class SchoolForm extends Taxonomy
{
    public function getName(): string
    {
        return 'school-form';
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
        return $this->wpService->__('School form', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('School forms', 'api-internal-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'preschool'           => $this->wpService->__('Preschool', 'api-internal-events-manager'),
            'f-3'                 => 'F-3',
            '4-6'                 => '4-6',
            '7-9'                 => '7-9',
            'upper-secondary'     => $this->wpService->__('Upper secondary school', 'api-internal-events-manager'),
            'adapted-school'      => $this->wpService->__('Adapted school', 'api-internal-events-manager'),
            'after-school-centre' => $this->wpService->__('After-school centre', 'api-internal-events-manager'),
        ];
    }
}
