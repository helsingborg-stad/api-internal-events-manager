<?php

namespace InternalEventsManager\Taxonomies;

use PHPUnit\Framework\TestCase;
use WP_Error;
use WP_Taxonomy;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\RegisterTaxonomy;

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

    private static function createWpService(): AddAction|RegisterTaxonomy|__
    {
        return new class implements AddAction, RegisterTaxonomy, __ {
            public array $addedActions         = [];
            public array $registeredTaxonomies = [];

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
        };
    }
}
