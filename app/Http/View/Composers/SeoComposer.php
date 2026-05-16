<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class SeoComposer
{
    public function compose(View $view): void
    {
        $view->with([
            'seoTitle' => $view->getData('seoTitle') ?? 'SneakerID - Premium Sneakers',
            'seoDescription' => $view->getData('seoDescription') ?? 'Shop premium sneakers from Nike, Adidas, Jordan, and more.',
            'ogImage' => $view->getData('ogImage') ?? null,
        ]);
    }
}
