{extends file="layout.tpl"}

{block name="content"}
    {assign var=category value=$response->getCategory()}
    {assign var=sort value=$response->getSort()->value}
    <h1>{$category->getName()}</h1>
    <p>{$category->getDescription()}</p>
    <p>Статей: {$response->getTotal()}</p>

    <form action="/category/{$category->getId()}" method="get">
        <label for="sort">Сортировать</label>
        <select id="sort" name="sort">
            <option value="date" {if $sort === "date"}selected{/if}>По дате публикации</option>
            <option value="views" {if $sort === "views"}selected{/if}>По просмотрам</option>
        </select>
        <button type="submit">Применить</button>
    </form>

    {foreach $response->getArticles() as $article}
        {include file="partials/card.tpl" article=$article}
    {foreachelse}
        <p>В этой категории пока нет статей.</p>
    {/foreach}

    {include file="partials/pagination.tpl" page=$response->getPage() pageCount=$response->getPageCount()
        firstPage=$response->getFirstPage() lastPage=$response->getLastPage() sort=$sort}
{/block}
