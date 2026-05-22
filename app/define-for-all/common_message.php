<?php

// Generic CRUD
define('RECORD_SAVE',           'The record has been saved successfully.');
define('RECORD_SAVE_ERR',       'An error occurred while saving. Please try again.');
define('RECORD_UPDATE',         'The record has been updated successfully.');
define('RECORD_UPDATE_ERR',     'An error occurred while updating. Please try again.');
define('RECORD_DELETED',        'The record has been deleted successfully.');
define('RECORD_DELETE_ERR',     'An error occurred while deleting. Please try again.');
define('RECORD_NOT_FOUND_ERR',  'No matching record was found.');
define('RECORD_EXIST_ERR',      'This record already exists.');

// Auth
define('LOGIN_SUCCESS',         'Login successful.');
define('LOGIN_FAILED',          'Invalid credentials. Please check your email and password.');
define('REGISTER_SUCCESS',      'Registered successfully.');
define('LOGOUT_SUCCESS',        'You have been logged out.');
define('SESSION_EXPIRED',       'Your session has expired. Please log in again.');

// Access control
define('NO_PERMISSION',         'You do not have permission to perform this action.');
define('ACCESS_DENIED',         'Access denied.');

// Visitor pass specific
define('PASS_CREATED',          'Pass request sent to admin for approval.');
define('PASS_APPROVED',         'Pass approved. QR code is now available to the resident.');
define('PASS_REJECTED',         'Pass rejected.');
define('PASS_NOT_FOUND',        'Visitor pass not found.');
define('PASS_NOT_APPROVED',     'This pass has not been approved yet.');
define('PASS_EXPIRED',          'This pass has expired.');

// Role specific
define('ROLE_CREATED',          'Role created successfully.');
define('ROLE_UPDATED',          'Role updated successfully.');
define('ROLE_DELETED',          'Role deleted. Affected users have been moved to Resident.');
define('ROLE_DELETE_DEFAULT',   'Cannot delete the default Admin or Resident roles.');
define('ROLE_SELF_CHANGE',      'You cannot change your own role.');

// User management
define('USER_CREATED',          'User created successfully.');
define('USER_ROLE_UPDATED',     "'s role updated successfully.");
define('USER_DELETED',          'User deleted successfully.');
define('USER_SELF_DELETE',      'You cannot delete yourself.');
define('USER_SELF_ROLE',        'You cannot change your own role.');

// Scan results
define('SCAN_INVALID',          'QR Code not found.');
define('SCAN_NOT_APPROVED',     'This pass has not been approved yet.');
define('SCAN_EXPIRED',          'Pass expired.');
define('SCAN_NOT_YET',          'Pass not valid yet.');
define('SCAN_ALLOWED',          'Access Granted!');