{extends file="layout.tpl"}

{block name="content"}
    {assign var=category value=$response->getCategory()}
    {assign var=sort value=$response->getSort()->value}
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <a href="/">Главная</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{$category->getName()}</span>
    </nav>
    <header class="page-heading">
        <h1>{$category->getName()}</h1>
        <p>{$category->getDescription()}</p>
    </header>
    <div class="list-toolbar">
        <span class="result-count">Статей: {$response->getTotal()}</span>
        <form action="/category/{$category->getId()}" method="get" class="sort-form">
            <label for="sort">Сортировать</label>
            <select id="sort" name="sort">
                <option value="date" {if $sort === "date"}selected{/if}>По дате публикации</option>
                <option value="views" {if $sort === "views"}selected{/if}>По просмотрам</option>
            </select>
            <button type="submit">Применить</button>
        </form>
    </div>
    <div class="article-grid">
        {foreach $response->getArticles() as $article}
            {include file="partials/card.tpl" article=$article}
        {foreachelse}
            <p class="empty">В этой категории пока нет статей.</p>
        {/foreach}
    </div>
    {include file="partials/pagination.tpl" page=$response->getPage() pageCount=$response->getPageCount()
        firstPage=$response->getFirstPage() lastPage=$response->getLastPage() sort=$sort}
{/block}
