{extends file="layout.tpl"}

{block name="content"}
    {assign var=article value=$response->getArticle()}
    <article>
        <h1>{$article->getTitle()}</h1>
        <p>
            Опубликовано: {$article->getPublishedAt()|date_format:"%d.%m.%Y"}.
            Просмотров: {$article->getViews()}
        </p>
        <p>
            Категории:
            {foreach $response->getCategories() as $category}
                <a href="/category/{$category->getId()}">{$category->getName()}</a>
            {/foreach}
        </p>
        <img src="{$article->getImage()}" alt="{$article->getTitle()}" width="360">
        <p>{$article->getDescription()}</p>
        {foreach $response->getParagraphs() as $paragraph}
            <p>{$paragraph}</p>
        {/foreach}
    </article>

    <section>
        <h2>Похожие статьи</h2>
        {foreach $response->getRelated() as $relatedArticle}
            {include file="partials/card.tpl" article=$relatedArticle}
        {foreachelse}
            <p>Пока нет похожих статей.</p>
        {/foreach}
    </section>
{/block}
