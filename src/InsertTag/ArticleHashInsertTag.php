<?php

declare(strict_types=1);

namespace Terminal42\ArticleLinkBundle\InsertTag;

use Contao\ArticleModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsInsertTag;
use Contao\CoreBundle\InsertTag\InsertTagResult;
use Contao\CoreBundle\InsertTag\OutputType;
use Contao\CoreBundle\InsertTag\ResolvedInsertTag;
use Contao\CoreBundle\Routing\ContentUrlGenerator;
use Contao\PageModel;
use Contao\StringUtil;
use Symfony\Component\Routing\Exception\ExceptionInterface;

#[AsInsertTag('article_hash')]
class ArticleHashInsertTag
{
    public function __construct(private readonly ContentUrlGenerator $urlGenerator)
    {
    }

    public function __invoke(ResolvedInsertTag $insertTag): InsertTagResult
    {
        if (
            null === ($article = ArticleModel::findById($insertTag->getParameters()->get(0)))
            || null === ($page = PageModel::findById($article->pid))
        ) {
            return new InsertTagResult('#', OutputType::text);
        }

        $id = 'article-'.$article->id;
        $cssID = StringUtil::deserialize($article->cssID, true);

        if (!empty($cssID[0])) {
            $id = $cssID[0];
        }

        try {
            $url = $this->urlGenerator->generate($page).'#'.$id;
        } catch (ExceptionInterface) {
            $url = '#';
        }

        return new InsertTagResult($url, OutputType::text);
    }
}
