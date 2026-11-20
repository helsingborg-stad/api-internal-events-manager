<?php

namespace InternalEventsManager\Taxonomies;

class Subject extends Taxonomy
{
    public function getName(): string
    {
        return 'subject';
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
        return $this->wpService->__('Subject', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Subjects', 'api-internal-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'mathematics'                     => $this->wpService->__('Mathematics', 'api-internal-events-manager'),
            'swedish'                         => $this->wpService->__('Swedish', 'api-internal-events-manager'),
            'english'                         => $this->wpService->__('English', 'api-internal-events-manager'),
            'science'                         => $this->wpService->__('Science', 'api-internal-events-manager'),
            'social-studies'                  => $this->wpService->__('Social studies', 'api-internal-events-manager'),
            'technology'                      => $this->wpService->__('Technology', 'api-internal-events-manager'),
            'core-values'                     => $this->wpService->__('Core values', 'api-internal-events-manager'),
            'safety-health-study-environment' => $this->wpService->__('Safety, health and study environment', 'api-internal-events-manager'),
        ];
    }
}
