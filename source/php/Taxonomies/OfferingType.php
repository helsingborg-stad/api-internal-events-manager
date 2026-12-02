<?php

namespace InternalEventsManager\Taxonomies;

class OfferingType extends Taxonomy
{
    public function getName(): string
    {
        return 'offering-type';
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
        return $this->wpService->__('Offering type', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Offering types', 'api-internal-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'scheduled' => $this->wpService->__('Upcoming dates', 'api-internal-events-manager'),
            'on-demand' => $this->wpService->__('On demand', 'api-internal-events-manager'),
        ];
    }
}
