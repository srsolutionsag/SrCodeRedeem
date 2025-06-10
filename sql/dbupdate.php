<#1>
<?php
/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Batch\BatchRepository::TABLE_NAME, [
    'id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'title' => [
        'type' => 'text',
        'length' => 1024,
        'notnull' => true
    ],
    'context' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],

]);

$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\Batch\BatchRepository::TABLE_NAME, ['id']);
$ilDB->createSequence(srag\Plugins\SrCodeRedeem\Batch\BatchRepository::TABLE_NAME);
?>
<#2>
<?php
/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Batch\BatchRepository::TABLE_NAME_ASSIGNMENT, [
    'batch_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'token_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
]);

$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\Batch\BatchRepository::TABLE_NAME_ASSIGNMENT, ['batch_id', 'token_id']);
?>
<#3>
<?php
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Token\TokenRepository::TABLE_NAME, [
    'id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'token' => [
        'type' => 'text',
        'length' => 64,
        'notnull' => true
    ],
    'created' => [
        'type' => 'timestamp',
        'notnull' => true
    ],
    'created_by' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],
    'modified' => [
        'type' => 'timestamp',
        'notnull' => true
    ],
    'modified_by' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ]
]);
$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\Token\TokenRepository::TABLE_NAME, ['id']);
$ilDB->createSequence(srag\Plugins\SrCodeRedeem\Token\TokenRepository::TABLE_NAME);
?>
<#4>
<?php
// Token assignment

/** @var ilDBInterface $ilDB */

$ilDB->createTable(srag\Plugins\SrCodeRedeem\Token\TokenRepository::TABLE_NAME_ASSIGNMENT, [
    'token_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'user_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'redeemed' => [
        'type' => 'timestamp',
        'notnull' => false
    ]
]);
$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\Token\TokenRepository::TABLE_NAME_ASSIGNMENT, ['token_id', 'user_id']);
?>
<#5>
<?php
/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME, [
    'id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],
    'action_type' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],
    'data' => [
        'type' => 'clob',
        'notnull' => true
    ]
]);
$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME, ['id']);
$ilDB->createSequence(srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME);
?>
<#6>
<?php
// action assignment

/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME_ASSIGNMENT, [
    'token_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'action_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
]);
$ilDB->addPrimaryKey(
    srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME_ASSIGNMENT,
    ['token_id', 'action_id']
);
?>
<#7>
<?php
// action performed

/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME_LOG, [
    'type' => [
        'type' => 'integer',
        'length' => 1,
        'notnull' => true
    ],
    'action_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'user_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'performed' => [
        'type' => 'timestamp',
        'notnull' => true
    ],
    'status' => [
        'type' => 'integer',
        'length' => 1,
        'notnull' => true
    ],
    'message' => [
        'type' => 'text',
        'length' => 1024,
        'notnull' => false
    ]
]);
$ilDB->addPrimaryKey(
    srag\Plugins\SrCodeRedeem\Action\ActionRepository::TABLE_NAME_LOG,
    ['type', 'action_id', 'user_id']
);
?>
<#8>
<?php
/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository::TABLE_NAME, [
    'id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],
    'scheme_type' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true
    ],
    'data' => [
        'type' => 'clob',
        'notnull' => true
    ]
]);
$ilDB->addPrimaryKey(srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository::TABLE_NAME, ['id']);
$ilDB->createSequence(srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository::TABLE_NAME);
?>
<#9>
<?php
// revoke_scheme assignment

/** @var ilDBInterface $ilDB */
$ilDB->createTable(srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository::TABLE_NAME_ASSIGNMENT, [
    'revoke_scheme_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
    'action_id' => [
        'type' => 'integer',
        'length' => 4,
        'notnull' => true,
    ],
]);
$ilDB->addPrimaryKey(
    srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository::TABLE_NAME_ASSIGNMENT,
    ['revoke_scheme_id', 'action_id']
);
?>
<#10>
<?php
// Add Several Indices

/** @var ilDBInterface $ilDB */
$ilDB->addIndex('srcr_token_assignment', ['token_id'], 'i1');
$ilDB->addIndex('srcr_token_assignment', ['user_id'], 'i2');
$ilDB->addIndex('srcr_batch_assignment', ['token_id'], 'i1');
$ilDB->addIndex('srcr_batch_assignment', ['batch_id'], 'i2');
$ilDB->addIndex('srcr_token', ['token'], 'i1');

?>
