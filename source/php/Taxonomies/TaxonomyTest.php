<?php

namespace InternalEventsManager\Taxonomies;

use PHPUnit\Framework\TestCase;
use WP_Error;
use WP_Taxonomy;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\GetOption;
use WpService\Contracts\RegisterTaxonomy;
use WpService\Contracts\TermExists;
use WpService\Contracts\UpdateOption;
use WpService\Contracts\WpInsertTerm;

class TaxonomyTest extends TestCase
{
    /**
     * @testdox registers taxonomy on init hook
     */
    public function testRegistersTaxonomyOnInitHook(): void
    {
        $wpService = static::createWpService();
        $taxonomy  = new Subject($wpService);

        $taxonomy->addHooks();
        $wpService->addedActions['init'][0]();

        static::assertArrayHasKey('subject', $wpService->registeredTaxonomies);
        static::assertSame('offering', $wpService->registeredTaxonomies['subject']['objectType']);
        static::assertSame('Subjects', $wpService->registeredTaxonomies['subject']['args']['labels']['name']);
    }

    /**
     * @testdox $class is a REST filter named $name on offerings
     * @dataProvider taxonomyProvider
     */
    public function testTaxonomyIsFilterableInRest(string $class, string $name): void
    {
        $taxonomy = new $class(static::createWpService());
        $args     = $taxonomy->getArgs();

        static::assertSame($name, $taxonomy->getName());
        static::assertSame('offering', $taxonomy->getObjectType());
        static::assertTrue($args['show_in_rest']);
        static::assertTrue($args['public']);
        static::assertFalse($args['meta_box_cb'], 'Terms are assigned through ACF taxonomy fields');
    }

    /**
     * @testdox $class seeds terms keyed by slug
     * @dataProvider taxonomyProvider
     */
    public function testSeedIsKeyedBySlug(string $class, string $name, array $expectedSlugs): void
    {
        $taxonomy = new $class(static::createWpService());

        static::assertSame($expectedSlugs, array_keys($taxonomy->getSeed()));
    }

    /**
     * @testdox seed() creates missing terms and remembers that the seed is done
     */
    public function testSeedCreatesMissingTermsAndStoresHash(): void
    {
        $wpService                = static::createWpService();
        $wpService->existingTerms = ['scheduled'];

        (new OfferingType($wpService))->seed();

        static::assertSame([['On demand', 'offering-type', ['slug' => 'on-demand']]], $wpService->insertedTerms);
        static::assertArrayHasKey('internal_events_manager_seeded_offering-type', $wpService->options);
    }

    /**
     * @testdox seed() does not query terms again once the seed is stored
     */
    public function testSeedSkipsWhenAlreadySeeded(): void
    {
        $wpService = static::createWpService();
        (new OfferingType($wpService))->seed();
        $wpService->termExistsCalls = 0;
        $wpService->insertedTerms   = [];

        (new OfferingType($wpService))->seed();

        static::assertSame(0, $wpService->termExistsCalls);
        static::assertSame([], $wpService->insertedTerms);
    }

    /**
     * @testdox seed() runs again when a term is added to the seed
     */
    public function testSeedRunsAgainWhenSeedChanges(): void
    {
        $wpService                                                          = static::createWpService();
        $wpService->options['internal_events_manager_seeded_offering-type'] = md5('scheduled');

        (new OfferingType($wpService))->seed();

        static::assertSame(2, $wpService->termExistsCalls);
    }

    /**
     * @testdox seed() tries again on the next request if a term could not be created
     */
    public function testSeedIsNotStoredWhenInsertFails(): void
    {
        $wpService              = static::createWpService();
        $wpService->insertFails = true;

        (new OfferingType($wpService))->seed();

        static::assertArrayNotHasKey('internal_events_manager_seeded_offering-type', $wpService->options);
    }

    public static function taxonomyProvider(): array
    {
        return [
            [OfferingType::class, 'offering-type', ['scheduled', 'on-demand']],
            [SchoolForm::class, 'school-form', ['preschool', 'f-3', '4-6', '7-9', 'upper-secondary', 'adapted-school', 'after-school-centre']],
            [Participants::class, 'participants', ['with-students', 'without-students']],
            [StaffRole::class, 'staff-role', ['teachers', 'preschool-staff', 'school-leaders', 'student-health', 'administration', 'all-staff']],
            [Subject::class, 'subject', ['mathematics', 'swedish', 'english', 'science', 'social-studies', 'technology', 'core-values', 'safety-health-study-environment']],
            [Label::class, 'label', ['digital', 'limited-seats']],
            [Organization::class, 'organization', []],
        ];
    }

    private static function createWpService(): AddAction|RegisterTaxonomy|__|GetOption|UpdateOption|TermExists|WpInsertTerm
    {
        return new class implements AddAction, RegisterTaxonomy, __, GetOption, UpdateOption, TermExists, WpInsertTerm {
            public array $addedActions         = [];
            public array $registeredTaxonomies = [];
            public array $options              = [];
            public array $existingTerms        = [];
            public array $insertedTerms        = [];
            public int $termExistsCalls        = 0;
            public bool $insertFails           = false;

            public function addAction(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedActions[$hookName][] = $callback;
                return true;
            }

            public function registerTaxonomy(string $taxonomy, array|string $objectType, array|string $args = []): WP_Taxonomy|WP_Error
            {
                $this->registeredTaxonomies[$taxonomy] = ['objectType' => $objectType, 'args' => $args];
                return new WP_Taxonomy($taxonomy, $objectType);
            }

            public function __(string $text, string $domain = 'default'): string
            {
                return $text;
            }

            public function getOption(string $option, mixed $defaultValue = false): mixed
            {
                return $this->options[$option] ?? $defaultValue;
            }

            public function updateOption(string $option, mixed $value, bool|null $autoload = null): bool
            {
                $this->options[$option] = $value;
                return true;
            }

            public function termExists(int|string $term, string $taxonomy = '', int $parentTerm = null): mixed
            {
                $this->termExistsCalls++;
                return in_array($term, $this->existingTerms, true) ? ['term_id' => 1] : null;
            }

            public function wpInsertTerm(string $term, string $taxonomy, array|string $args = []): array|WP_Error
            {
                if ($this->insertFails) {
                    return new WP_Error('term_exists', 'Failed');
                }

                $this->insertedTerms[] = [$term, $taxonomy, $args];
                return ['term_id' => 2, 'term_taxonomy_id' => 2];
            }
        };
    }
}
