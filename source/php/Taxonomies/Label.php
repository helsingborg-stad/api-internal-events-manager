<?php

namespace InternalEventsManager\Taxonomies;

class Label extends Taxonomy
{
    public function getName(): string
    {
        return 'label';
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
        return $this->wpService->__('Label', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Labels', 'api-internal-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'digital'       => $this->wpService->__('Digital', 'api-internal-events-manager'),
            'limited-seats' => $this->wpService->__('Limited number of seats', 'api-internal-events-manager'),
        ];
    }
}
