{if $pageCount > 1}
    <nav class="pagination" aria-label="Страницы">
        {if $page > 1}
            <a href="?sort={$sort}&amp;page={$page-1}" aria-label="Предыдущая страница">←</a>
        {/if}

        {if $firstPage > 1}
            <a href="?sort={$sort}&amp;page=1">1</a>
            {if $firstPage > 2}<span>…</span>{/if}
        {/if}

        {for $number = $firstPage to $lastPage}
            {if $number === $page}
                <span class="current" aria-current="page">{$number}</span>
            {else}
                <a href="?sort={$sort}&amp;page={$number}">{$number}</a>
            {/if}
        {/for}

        {if $lastPage < $pageCount}
            {if $lastPage < $pageCount-1}<span>…</span>{/if}
            <a href="?sort={$sort}&amp;page={$pageCount}">{$pageCount}</a>
        {/if}

        {if $page < $pageCount}
            <a href="?sort={$sort}&amp;page={$page+1}" aria-label="Следующая страница">→</a>
        {/if}
    </nav>
{/if}
