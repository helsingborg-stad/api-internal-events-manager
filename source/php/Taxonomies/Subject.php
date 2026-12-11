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
        return $this->wpService->__('Subject or area', 'api-internal-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Subjects and areas', 'api-internal-events-manager');
    }

    /**
     * The compulsory school subjects according to Skolverket, the subject
     * groups NO and SO, and the cross-curricular areas.
     */
    public function getSeed(): array
    {
        return [
            'art'                             => $this->wpService->__('Art', 'api-internal-events-manager'),
            'biology'                         => $this->wpService->__('Biology', 'api-internal-events-manager'),
            'chemistry'                       => $this->wpService->__('Chemistry', 'api-internal-events-manager'),
            'civics'                          => $this->wpService->__('Civics', 'api-internal-events-manager'),
            'crafts'                          => $this->wpService->__('Crafts', 'api-internal-events-manager'),
            'english'                         => $this->wpService->__('English', 'api-internal-events-manager'),
            'geography'                       => $this->wpService->__('Geography', 'api-internal-events-manager'),
            'history'                         => $this->wpService->__('History', 'api-internal-events-manager'),
            'home-economics'                  => $this->wpService->__('Home and consumer studies', 'api-internal-events-manager'),
            'mathematics'                     => $this->wpService->__('Mathematics', 'api-internal-events-manager'),
            'modern-languages'                => $this->wpService->__('Modern languages', 'api-internal-events-manager'),
            'mother-tongue'                   => $this->wpService->__('Mother tongue', 'api-internal-events-manager'),
            'music'                           => $this->wpService->__('Music', 'api-internal-events-manager'),
            'physical-education'              => $this->wpService->__('Physical education and health', 'api-internal-events-manager'),
            'physics'                         => $this->wpService->__('Physics', 'api-internal-events-manager'),
            'religion'                        => $this->wpService->__('Religion', 'api-internal-events-manager'),
            'science'                         => $this->wpService->__('Science', 'api-internal-events-manager'),
            'sign-language'                   => $this->wpService->__('Sign language for the hearing', 'api-internal-events-manager'),
            'social-studies'                  => $this->wpService->__('Social studies', 'api-internal-events-manager'),
            'swedish'                         => $this->wpService->__('Swedish', 'api-internal-events-manager'),
            'swedish-second-language'         => $this->wpService->__('Swedish as a second language', 'api-internal-events-manager'),
            'technology'                      => $this->wpService->__('Technology', 'api-internal-events-manager'),
            'core-values'                     => $this->wpService->__('Core values', 'api-internal-events-manager'),
            'safety-health-study-environment' => $this->wpService->__('Safety, health and study environment', 'api-internal-events-manager'),
        ];
    }
}
