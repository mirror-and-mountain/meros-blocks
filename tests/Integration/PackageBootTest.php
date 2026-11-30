<?php

namespace MM\Meros\Blocks\Tests\Integration;

use MM\Meros\Blocks\MerosBlocks;
use MM\Meros\Facades\Components\DynamicBlocks;
use MM\Meros\Testing\PackageTestCase;
use MM\Meros\Testing\FeatureChecks;

/**
 * Verifies that the enabled Blocks package registers its blocks with WordPress.
 */
final class PackageBootTest extends PackageTestCase
{
    protected function packageClass(): string { return MerosBlocks::class; }
    protected function packageHandle(): string { return 'meros_blocks'; }

    public function test_enabled_package_registers_blocks_in_wordpress(): void
    {
        $package = $this->package();
        do_action('init');
        $blocks = DynamicBlocks::checkout($package)->all();
        $this->assertNotEmpty($blocks);
        foreach ($blocks as $block) {
            $this->assertBlockRegistered($block->getName());
        }
    }

    /**
     * Verify the shipped block templates resolve and compile without rendering queries.
     *
     * @return void
     */
    public function test_package_views_register_and_compile(): void
    {
        $features = FeatureChecks::select(FeatureChecks::discover('views', $this->packageHandle()));
        foreach ($features as $feature) {
            FeatureChecks::assertFeature('views', $feature);
        }
    }
}
