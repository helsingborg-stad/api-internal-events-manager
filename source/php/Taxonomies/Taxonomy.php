<?php

namespace InternalEventsManager\Taxonomies;

use InternalEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\RegisterTaxonomy;

abstract class Taxonomy implements Hookable
{
    abstract public function getName(): string;
    abstract public function getObjectType(): string;
    abstract public function getArgs(): array;
    abstract public function getLabelSingular(): string;
    abstract public function getLabelPlural(): string;

    public function __construct(protected AddAction&RegisterTaxonomy&__ $wpService)
    {
    }

    public function addHooks(): void
    {
        $this->wpService->addAction('init', [$this, 'register']);
        $this->wpService->addAction('init', [$this, 'seed']);
    }

    public function register(): void
    {
        $args = array_merge($this->getArgs(), [
            'labels' => $this->getLabels(),
        ]);

        $this->wpService->registerTaxonomy($this->getName(), $this->getObjectType(), $args);
    }

    private function getLabels()
    {
        $labelSingular = $this->getLabelSingular();
        $labelPlural   = $this->getLabelPlural();

        return[
            'name'                       => $labelPlural,
            'singular_name'              => $labelSingular,
            'search_items'               => sprintf($this->wpService->__('Search %s', 'api-internal-events-manager'), $labelPlural),
            'popular_items'              => sprintf($this->wpService->__('Popular %s', 'api-internal-events-manager'), $labelPlural),
            'all_items'                  => sprintf($this->wpService->__('All %s', 'api-internal-events-manager'), $labelPlural),
            'parent_item'                => sprintf($this->wpService->__('Parent %s', 'api-internal-events-manager'), $labelSingular),
            'parent_item_colon'          => sprintf($this->wpService->__('Parent %s:', 'api-internal-events-manager'), $labelSingular),
            'edit_item'                  => sprintf($this->wpService->__('Edit %s', 'api-internal-events-manager'), $labelSingular),
            'update_item'                => sprintf($this->wpService->__('Update %s', 'api-internal-events-manager'), $labelSingular),
            'add_new_item'               => sprintf($this->wpService->__('Add new %s', 'api-internal-events-manager'), $labelSingular),
            'new_item_name'              => sprintf($this->wpService->__('New %s name', 'api-internal-events-manager'), $labelSingular),
            'separate_items_with_commas' => sprintf($this->wpService->__('Separate %s with commas', 'api-internal-events-manager'), $labelPlural),
            'add_or_remove_items'        => sprintf($this->wpService->__('Add or remove %s', 'api-internal-events-manager'), $labelPlural),
            'choose_from_most_used'      => sprintf($this->wpService->__('Choose from most used %s', 'api-internal-events-manager'), $labelPlural),
            'not_found'                  => sprintf($this->wpService->__('No %s found', 'api-internal-events-manager'), $labelPlural),
            'menu_name'                  => $labelPlural,
        ];
    }

    public function seed(): void
    {
        foreach ($this->getSeed() as $slug => $name) {
            if (!term_exists($slug, $this->getName())) {
                wp_insert_term($name, $this->getName(), ['slug' => $slug]);
            }
        }
    }

    /**
     * Seed data for the taxonomy, as slug => name.
     *
     * @return array<string, string>
     */
    public function getSeed(): array
    {
        return [];
    }
}
