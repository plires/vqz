<!-- Mensaje Exito -->
<?php if (isset($msg_contacto)): ?>
  <div id="msg_contacto" class="alert alert-success alert-dismissible fade show" role="alert">
    <strong><?= formEscape(FORM_SUCCESS_TITLE) ?></strong><br>
    <?= formEscape(FORM_SUCCESS_DETAIL) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif ?>
<!-- Mensaje Exito end -->
