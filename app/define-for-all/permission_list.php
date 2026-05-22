<?php

function permissionList(): array
{
    return [
        [
            'key'         => PERM_VISITOR_PASS,
            'label'       => 'Create Visitor Pass',
            'description' => 'Allows the user to create and manage their own visitor pass requests.',
        ],
        [
            'key'         => PERM_APPROVE_PASSES,
            'label'       => 'Approve / Reject Passes',
            'description' => 'Allows the user to approve or reject visitor pass requests submitted by residents.',
        ],
        [
            'key'         => PERM_USER_MANAGEMENT,
            'label'       => 'User Management',
            'description' => 'Allows the user to create, edit, and delete system users.',
        ],
        [
            'key'         => PERM_ROLES_MANAGEMENT,
            'label'       => 'Roles and Permissions',
            'description' => 'Allows the user to create, edit, and assign roles and their permissions.',
        ],
    ];
}