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

    protected function prepareTheme(): void
    {
        parent::prepareTheme();
        $this->files->link(dirname(__DIR__, 2), $this->directory . '/vendor/mirror-and-mountain/meros-blocks');
    }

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

    public function test_symlinked_package_and_swiper_assets_use_public_vendor_urls(): void
    {
        $package = $this->package();
        do_action('init');
        $baseUrl = get_stylesheet_directory_uri() . '/vendor/mirror-and-mountain/meros-blocks/src/';
        $this->assertSame($baseUrl, $package->getUri());

        $swiper = $this->assertBlockRegistered('meros/swiper');
        $slide = $this->assertBlockRegistered('meros/swiper-slide');
        $this->assertSame(['meros/swiper'], $slide->parent);
        $this->assertSame([], $slide->style_handles);

        $buildUrl = $baseUrl . 'resources/blocks/build/';
        $scripts = wp_scripts()->registered;
        $styles = wp_styles()->registered;
        $this->assertSame($buildUrl . 'swiper/index.js', $scripts[$swiper->editor_script_handles[0]]->src ?? null);
        $this->assertSame($buildUrl . 'swiper/view.js', $scripts[$swiper->view_script_handles[0]]->src ?? null);
        $this->assertSame($buildUrl . 'swiper/index.css', $styles[$swiper->editor_style_handles[0]]->src ?? null);
        $this->assertSame($buildUrl . 'swiper/view.css', $styles[$swiper->view_style_handles[0]]->src ?? null);
        $this->assertSame($buildUrl . 'swiper-slide/index.js', $scripts[$slide->editor_script_handles[0]]->src ?? null);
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
