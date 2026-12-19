<article>
    <h3><a href="/article/{$article->getId()}">{$article->getTitle()}</a></h3>
    <img src="{$article->getImage()}" alt="{$article->getTitle()}" width="240">
    <p>
        <time datetime="{$article->getPublishedAt()|date_format:"%Y-%m-%d"}">
            {$article->getPublishedAt()|date_format:"%d.%m.%Y"}
        </time>
        Просмотров: {$article->getViews()}
    </p>
    <p>{$article->getDescription()}</p>
    <a href="/article/{$article->getId()}">Читать далее</a>
</article>
