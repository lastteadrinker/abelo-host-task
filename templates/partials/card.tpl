<article class="card">
    <a class="card-image-link" href="/article/{$article->getId()}" aria-label="{$article->getTitle()}">
        <img class="card-image" src="{$article->getImage()}" alt="{$article->getTitle()}"
             width="600" height="380" loading="lazy">
    </a>
    <div class="card-content">
        <h3 class="card-title">
            <a href="/article/{$article->getId()}">{$article->getTitle()}</a>
        </h3>
        <div class="meta">
            <time datetime="{$article->getPublishedAt()|date_format:"%Y-%m-%d"}">
                {$article->getPublishedAt()|date_format:"%d.%m.%Y"}
            </time>
            <span class="views" aria-label="Просмотров: {$article->getViews()}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.6" aria-hidden="true">
                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="2.5"/>
                </svg>
                {$article->getViews()}
            </span>
        </div>
        <p class="card-description">{$article->getDescription()}</p>
        <a class="text-link" href="/article/{$article->getId()}">Читать далее <span aria-hidden="true">↗</span></a>
    </div>
</article>
