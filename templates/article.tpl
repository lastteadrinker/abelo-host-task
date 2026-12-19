{extends file="layout.tpl"}

{block name="content"}
    {assign var=article value=$response->getArticle()}
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <a href="/">Главная</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Статья</span>
    </nav>
    <article class="article-detail">
        <header class="article-heading">
            <div class="tags">
                {foreach $response->getCategories() as $category}
                    <a href="/category/{$category->getId()}">{$category->getName()}</a>
                {/foreach}
            </div>
            <h1>{$article->getTitle()}</h1>
            <p class="article-lead">{$article->getDescription()}</p>
            <div class="meta">
                <time datetime="{$article->getPublishedAt()|date_format:"%Y-%m-%d"}">
                    {$article->getPublishedAt()|date_format:"%d.%m.%Y"}
                </time>
                <span>Просмотров: {$article->getViews()}</span>
            </div>
        </header>
        <img class="article-cover" src="{$article->getImage()}" alt="{$article->getTitle()}" width="1000" height="650">
        <div class="article-body">
            {foreach $response->getParagraphs() as $paragraph}
                <p>{$paragraph}</p>
            {/foreach}
        </div>
    </article>
    <section class="related-section" aria-labelledby="related-heading">
        <div class="section-heading"><h2 id="related-heading">Похожие статьи</h2></div>
        <div class="article-grid">
            {foreach $response->getRelated() as $relatedArticle}
                {include file="partials/card.tpl" article=$relatedArticle}
            {foreachelse}
                <p class="empty">Пока нет похожих статей.</p>
            {/foreach}
        </div>
    </section>
{/block}
