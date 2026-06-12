<?php
/**
 * 404 — как и в React-версии (роут «*»), отправляем на главную.
 */
wp_safe_redirect( home_url( '/' ), 302 );
exit;
