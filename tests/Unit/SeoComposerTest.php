<?php

namespace Tests\Unit;

use App\Http\View\Composers\SeoComposer;
use Illuminate\View\View;
use PHPUnit\Framework\TestCase;
use Mockery;

class SeoComposerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_composer_sets_default_seo_values(): void
    {
        $view = Mockery::mock(View::class);
        $view->shouldReceive('get')->with('seoTitle')->andReturn(null);
        $view->shouldReceive('get')->with('seoDescription')->andReturn(null);
        $view->shouldReceive('get')->with('ogImage')->andReturn(null);
        $view->shouldReceive('with')->once()->with([
            'seoTitle' => 'SneakerID - Premium Sneakers',
            'seoDescription' => 'Shop premium sneakers from Nike, Adidas, Jordan, and more.',
            'ogImage' => null,
        ]);

        $composer = new SeoComposer();
        $composer->compose($view);
    }

    public function test_composer_uses_custom_seo_values(): void
    {
        $view = Mockery::mock(View::class);
        $view->shouldReceive('get')->with('seoTitle')->andReturn('Custom Title');
        $view->shouldReceive('get')->with('seoDescription')->andReturn('Custom Description');
        $view->shouldReceive('get')->with('ogImage')->andReturn('https://example.com/image.jpg');
        $view->shouldReceive('with')->once()->with([
            'seoTitle' => 'Custom Title',
            'seoDescription' => 'Custom Description',
            'ogImage' => 'https://example.com/image.jpg',
        ]);

        $composer = new SeoComposer();
        $composer->compose($view);
    }
}
