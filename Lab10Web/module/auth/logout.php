<?php
Auth::logout();
header('Location: ' . BASE_URL . '/auth/login');
exit;
