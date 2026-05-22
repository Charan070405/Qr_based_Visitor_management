<?php

// Application identity
define('APP_NAME_CONST',     'QR Gate Pass');
define('APP_FULL_NAME',      'QR Gate Pass Management System');
define('APP_VERSION',        '1.0.0');
define('APP_ENV_CONST',      env('APP_ENV', 'local'));
define('TAG_LINE',           'Secure. Simple. Smart.');

// Timezone used across the application
define('APP_TIMEZONE',       'Asia/Kolkata');

// Base URL
define('ROOT_URL',           env('APP_URL', 'http://127.0.0.1:8000'));

// Upload directory names (relative to storage/app/public/)
define('VISITOR_QR_DIR',     'visitor-qr');
define('PROFILE_PHOTO_DIR',  'profile-photos');

// Default placeholder image
define('DEFAULT_USER_IMG',   ROOT_URL . '/storage/default/user.png');

// Visitor pass status values
define('PASS_STATUS_PENDING',   'pending');
define('PASS_STATUS_APPROVED',  'approved');
define('PASS_STATUS_REJECTED',  'rejected');

// Role slug constants
define('ROLE_ADMIN',     'admin');
define('ROLE_SECURITY',  'security');
define('ROLE_RESIDENT',  'resident');

// Permission key constants
define('PERM_VISITOR_PASS',     'visitor_pass');
define('PERM_APPROVE_PASSES',   'approve_passes');
define('PERM_USER_MANAGEMENT',  'user_management');
define('PERM_ROLES_MANAGEMENT', 'roles_management');