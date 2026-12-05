<?php $e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<section class="page-heading"><div><h1>Verejné profily</h1><p>Letové denníky používateľov, ktorí ich sprístupnili.</p></div></section>
<section class="section panel"><div class="profile-list">
<?php if (!$profiles): ?><p>Zatiaľ nie sú dostupné žiadne verejné profily.</p><?php endif; ?>
<?php foreach ($profiles as $profile): ?><article class="profile-card"><div class="user-area profile-card-user"><span class="avatar" aria-hidden="true"><?= $e(mb_strtoupper(mb_substr($profile->nickname, 0, 1, 'UTF-8'), 'UTF-8')) ?></span><span><?= $e($profile->nickname) ?></span></div><a class="button button-secondary" href="<?= $link->url('profiles.view', ['nickname' => $profile->nickname]) ?>">Pozrieť denník</a></article><?php endforeach; ?>
</div></section>
