{extends file="layout.tpl"}

{block name="content"}
    <h1 class="visually-hidden">Последние статьи</h1>
    {foreach $response->getSections() as $section}
        {assign var=category value=$section->getCategory()}
        <section class="category-section" aria-labelledby="category-{$category->getId()}">
            <div class="section-heading">
                <h2 id="category-{$category->getId()}">{$category->getName()}</h2>
                <a class="text-link all-link" href="/category/{$category->getId()}">
                    Все статьи <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="article-grid">
                {foreach $section->getArticles() as $article}
                    {include file="partials/card.tpl" article=$article}
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p class="empty">Статьи пока не опубликованы.</p>
    {/foreach}
{/block}
