<?php

declare(strict_types=1);

namespace Terminal42\ArticleLinkBundle\Picker;

use Contao\CoreBundle\DependencyInjection\Attribute\AsPickerProvider;
use Contao\CoreBundle\Picker\ArticlePickerProvider as ContaoArticlePickerProvider;

#[AsPickerProvider(priority: -10)]
class ArticlePickerProvider extends ContaoArticlePickerProvider
{
    #[\Override]
    protected function getDefaultInsertTag(): string
    {
        return '{{article_hash::%s}}';
    }
}
