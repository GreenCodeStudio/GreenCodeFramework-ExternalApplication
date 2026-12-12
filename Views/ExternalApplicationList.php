<div class="topBarButtons">
    <a href="/ExternalApplication/add" class="button"><span class="icon-add"></span> <?= t("CommonBase.add") ?></a>
</div>
<div class="grid page-ExternalApplication  page-ExternalApplication-list">
    <section class="card" data-width="6">
        <header>
            <h1><?= t("ExternalApplication.ExternalApplicationList.header") ?></h1>
            <p><?= str_replace(["#0"], [$data['appName']], t("ExternalApplication.ExternalApplicationList.description.1")) ?></p>
            <p><?= str_replace(["#0"], [$data['appName']], t("ExternalApplication.ExternalApplicationList.description.2")) ?></p>
            <p><?= t("ExternalApplication.ExternalApplicationList.description.3") ?></p>
            <div class="pseudoLabel">
                <span><?= t("ExternalApplication.ExternalApplicationToken.api") ?>:</span>
                <strong><?=$data['apiLink']?></strong>
                <button class="copyBtn"><span class="icon-copy"></span></button>
            </div>
            <div class="pseudoLabel">
                <span><?=t("ExternalApplication.ExternalApplicationToken.mcp")?>:</span>
                <strong><?=$data['mcpLink']?></strong>
                <button class="copyBtn"><span class="icon-copy"></span></button>
            </div>
        </header>
        <div class="ExternalApplicationsList">
        </div>
    </section>
</div>
