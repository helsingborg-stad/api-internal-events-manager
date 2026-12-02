<?php

namespace InternalEventsManager\Taxonomies;

use InternalEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\GetOption;
use WpService\Contracts\RegisterTaxonomy;
use WpService\Contracts\TermExists;
use WpService\Contracts\UpdateOption;
use WpService\Contracts\WpInsertTerm;

abstract class Taxonomy implements Hookable
{
    abstract public function getName(): string;
    abstract public function getObjectType(): string;
    abstract public function getArgs(): array;
    abstract public function getLabelSingular(): string;
    abstract public function getLabelPlural(): string;

    public function __construct(
        protected AddAction&RegisterTaxonomy&__&GetOption&UpdateOption&TermExists&WpInsertTerm $wpService
    ) {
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

    /**
     * Creates the seed terms once per site. A hash of the seed slugs is stored
     * in an option, so the terms are only checked again when the seed changes.
     */
    public function seed(): void
    {
        $seed = $this->getSeed();

        if (empty($seed)) {
            return;
        }

        $optionName = 'internal_events_manager_seeded_' . $this->getName();
        $seedHash   = md5(implode(',', array_keys($seed)));

        if ($this->wpService->getOption($optionName) === $seedHash) {
            return;
        }

        $allTermsExist = true;

        foreach ($seed as $slug => $name) {
            if ($this->wpService->termExists($slug, $this->getName())) {
                continue;
            }

            $result = $this->wpService->wpInsertTerm($name, $this->getName(), ['slug' => $slug]);

            if ($result instanceof \WP_Error) {
                $allTermsExist = false;
            }
        }

        if ($allTermsExist) {
            $this->wpService->updateOption($optionName, $seedHash, false);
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
