<?php
declare(strict_types=1);

final class EntryDAOTest extends \PHPUnit\Framework\TestCase {

	public function test_listIdsWhere_excludesCategories(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->setPrefix('');
		$pdo->exec('CREATE TABLE `feed` (id INTEGER PRIMARY KEY, category INTEGER NOT NULL, priority INTEGER NOT NULL)');
		$pdo->exec('CREATE TABLE `entry` (id INTEGER PRIMARY KEY, id_feed INTEGER NOT NULL, is_read INTEGER NOT NULL, is_favorite INTEGER NOT NULL)');
		$pdo->exec('INSERT INTO `feed` (id, category, priority) VALUES (1, 1, 10), (2, 2, 10)');
		$pdo->exec('INSERT INTO `entry` (id, id_feed, is_read, is_favorite) VALUES (101, 1, 0, 0), (202, 2, 0, 0)');

		FreshRSS_Context::$search = new FreshRSS_BooleanSearch('');
		$entryDAO = new FreshRSS_EntryDAOSQLite('', $pdo);

		self::assertSame(['101'], $entryDAO->listIdsWhere('Z', limit: 0, excludedCategoryIds: [2]));
	}
}
