<?php
// Copy to config/config.php and fill your own values. Never commit real passwords.
return [
  'db_host' => 'localhost',
  'db_name' => 'pokhara_cafe',
  'db_user' => 'root',
  'db_pass' => '',
  // Generate: php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
  'admin_password_hash' => '',
];
