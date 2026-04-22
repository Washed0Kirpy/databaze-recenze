<div class="recenze-item">
    <div class="recenze-header">
        <div>
            <strong><?= htmlspecialchars($r['jmeno']) ?></strong>
            – <?= htmlspecialchars($r['nazev_hry']) ?>
        </div>
        <div class="recenze-hodnoceni">
            <?= (int)$r['hodnoceni'] ?>/5
        </div>
    </div>
    <div class="recenze-text">
        <?= nl2br(htmlspecialchars($r['text_recenze'])) ?>
    </div>
    <div class="recenze-time">
        <?= htmlspecialchars($r['vytvoreno']) ?>
    </div>
</div>
