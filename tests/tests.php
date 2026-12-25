<?php

declare(strict_types=1);

require_once __DIR__ . '/testframework.php';
require_once __DIR__ . '/../html/config.php';
require_once __DIR__ . '/../html/modules/database.php';
require_once __DIR__ . '/../html/modules/page.php';

$testFramework = new TestFramework();

function createDatabase(): Database
{
    global $config;

    return new Database(
        $config['db']['dsn'],
        $config['db']['username'],
        $config['db']['password']
    );
}

function testDbConnection(): bool
{
    try {
        createDatabase();
        return assertExpression(true, 'Database connection established', 'Database connection failed');
    } catch (Throwable $exception) {
        error($exception->getMessage());
        return false;
    }
}

function testDbCount(): bool
{
    $db = createDatabase();
    $count = $db->Count('pages');

    return assertExpression($count >= 3, 'Count is at least 3', "Count is {$count}, expected at least 3");
}

function testDatabaseCrud(): bool
{
    $db = createDatabase();
    $slug = 'test-page-' . bin2hex(random_bytes(4));
    $passed = true;
    $id = 0;

    try {
        $id = $db->Create('pages', [
            'slug' => $slug,
            'title' => 'Test page',
            'content' => 'Test content',
        ]);
        $passed = assertExpression($id > 0, 'Record created', 'Record was not created') && $passed;
        if ($id <= 0) {
            return false;
        }

        $rows = $db->Read('pages', $id);
        $passed = assertExpression(
            isset($rows[0]['slug']) && $rows[0]['slug'] === $slug,
            'Record read',
            'Record was not read'
        ) && $passed;

        $db->Update('pages', $id, ['title' => 'Updated page', 'content' => 'Updated content']);
        $rows = $db->Read('pages', $id);
        $passed = assertExpression(
            isset($rows[0]['title']) && $rows[0]['title'] === 'Updated page',
            'Record updated',
            'Record was not updated'
        ) && $passed;

        $deletedId = $id;
        $db->Delete('pages', $deletedId);
        $id = 0;
        $rows = $db->Read('pages', $deletedId);
        $passed = assertExpression($rows === [], 'Record deleted', 'Record was not deleted') && $passed;
    } finally {
        if ($id > 0) {
            try {
                $db->Delete('pages', $id);
            } catch (Throwable $exception) {
                error('Cleanup failed: ' . $exception->getMessage());
            }
        }
    }

    return $passed;
}

function testPageRender(): bool
{
    $page = new Page(__DIR__ . '/../html/templates/index.tpl');
    $html = $page->Render([
        'site-name' => 'Test site',
        'title' => 'Test title',
        'content' => 'Test content',
    ]);

    return assertExpression(
        str_contains($html, 'Test site')
        && str_contains($html, 'Test title')
        && str_contains($html, 'Test content'),
        'Page rendered with all variables',
        'Page was not rendered correctly'
    );
}

$testFramework->add('Database connection', 'testDbConnection');
$testFramework->add('Database count', 'testDbCount');
$testFramework->add('Database CRUD', 'testDatabaseCrud');
$testFramework->add('Page render', 'testPageRender');

$testFramework->run();

echo $testFramework->getResult() . PHP_EOL;

if ($testFramework->getFailed() > 0) {
    exit(1);
}
