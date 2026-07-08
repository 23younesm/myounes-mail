<?php

// Lab-only vulnerability seed for authorized RvB exercises.
// Enables the password plugin with the legacy DBMail driver path used by
// CVE-2015-2180. The vulnerable driver still needs to be placed into the
// Roundcube password plugin directory at runtime or baked into a custom image.

$config['plugins'] = array_values(array_unique(array_merge(
    (array) ($config['plugins'] ?? []),
    ['archive', 'zipdownload', 'password']
)));

$config['password_driver'] = 'dbmail';
$config['password_confirm_current'] = true;
$config['password_minimum_length'] = 1;
$config['password_minimum_score'] = 0;
$config['password_dbmail_args'] = '';
