<?php
declare(strict_types=1);

final class CategoryDAOTest extends \PHPUnit\Framework\TestCase {

	public function test_listVisibleCategories_excludesHiddenCategories(): void {
		$visible = new FreshRSS_Category('Visible', 2);
		$hidden = new FreshRSS_Category('Hidden', 3);
		$hidden->_attribute('hidden', true);

		$categoryDAO = $this->getMockBuilder(FreshRSS_CategoryDAO::class)
			->disableOriginalConstructor()
			->onlyMethods(['listSortedCategories'])
			->getMock();
		$categoryDAO->expects(self::once())
			->method('listSortedCategories')
			->with(true, false)
			->willReturn([$visible->id() => $visible, $hidden->id() => $hidden]);

		self::assertSame([$visible->id() => $visible], $categoryDAO->listVisibleCategories());
	}
}
