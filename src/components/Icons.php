<?php foreach (['show', 'hide', 'capslock', 'disabledcapslock'] as $icon): ?>
    <template data-icon="<?= $icon ?>">
        <?php include sprintf('%s/svg/%s.php', $root, $icon); ?>
    </template>
<?php endforeach;
