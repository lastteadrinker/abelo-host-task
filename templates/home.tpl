{extends file="layout.tpl"}

{block name="content"}
    <h1>Последние статьи</h1>
    {foreach $response->getSections() as $section}
        {assign var=category value=$section->getCategory()}
        <section>
            <h2>{$category->getName()}</h2>
            <a href="/category/{$category->getId()}">Все статьи</a>
            {foreach $section->getArticles() as $article}
                {include file="partials/card.tpl" article=$article}
            {/foreach}
        </section>
    {foreachelse}
        <p>Статьи пока не опубликованы.</p>
    {/foreach}
{/block}
