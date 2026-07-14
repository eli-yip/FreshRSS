<?php
declare(strict_types=1);

final class TagDAOTest extends \PHPUnit\Framework\TestCase {

	public function test_tagCountsExcludeCategories(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->setPrefix('');
		$pdo->exec('CREATE TABLE `feed` (id INTEGER PRIMARY KEY, category INTEGER NOT NULL)');
		$pdo->exec('CREATE TABLE `entry` (id INTEGER PRIMARY KEY, id_feed INTEGER NOT NULL, is_read INTEGER NOT NULL)');
		$pdo->exec('CREATE TABLE `tag` (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
		$pdo->exec('CREATE TABLE `entrytag` (id_tag INTEGER NOT NULL, id_entry INTEGER NOT NULL)');
		$pdo->exec('INSERT INTO `feed` (id, category) VALUES (1, 1), (2, 2)');
		$pdo->exec('INSERT INTO `entry` (id, id_feed, is_read) VALUES (101, 1, 0), (202, 2, 0)');
		$pdo->exec("INSERT INTO `tag` (id, name) VALUES (1, 'Tag')");
		$pdo->exec('INSERT INTO `entrytag` (id_tag, id_entry) VALUES (1, 101), (1, 202)');

		$tagDAO = new FreshRSS_TagDAO('', $pdo);
		$tags = $tagDAO->listTags(precounts: true, excludedCategoryIds: [2]);

		self::assertSame(1, $tags[1]->nbUnread());
		self::assertSame(1, $tagDAO->countNotRead(1, excludedCategoryIds: [2]));
		self::assertSame(['t_1' => '101'], $tagDAO->listTagsNewestItemUsec(excludedCategoryIds: [2]));
	}
}
