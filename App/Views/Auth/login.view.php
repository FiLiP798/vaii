<?php $view->setLayout('auth'); ?>
<div class="container"><div class="row"><div class="col-sm-9 col-md-7 col-lg-5 mx-auto"><div class="card card-signin my-5"><div class="card-body">
<h1 class="card-title text-center">Prihlásenie do mySkyLog</h1><p class="text-center text-danger"><?= e($message ?? '') ?></p>
<form method="post" action="<?= $link->url('auth.login') ?>"><div class="mb-3"><label for="username">Nickname</label><input class="form-control" id="username" name="username" autocomplete="username" required autofocus></div><div class="mb-3"><label for="password">Heslo</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div><button class="btn btn-lg btn-primary btn-block" name="submit" value="1" type="submit">Prihlásiť sa</button></form>
<p class="text-center mt-3">Nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a></p><p class="text-center"><a href="<?= $link->url('profiles.index') ?>">Verejné profily</a></p>
</div></div></div></div></div>
