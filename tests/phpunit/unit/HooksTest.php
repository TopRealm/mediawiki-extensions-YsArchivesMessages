<?php

namespace MediaWiki\Extension\YsArchivesMessages\Tests\Unit;

use MediaWiki\Extension\YsArchivesMessages\Hooks;
use MediaWiki\Output\OutputPage;
use MediaWiki\Skin\Skin;
use MediaWikiUnitTestCase;

/**
 * @covers \MediaWiki\Extension\YsArchivesMessages\Hooks
 */
class HooksTest extends MediaWikiUnitTestCase {

	public function testOnBeforePageDisplay() {
		$hooks = new Hooks();
		$out = $this->createMock( OutputPage::class );
		$out->expects( $this->once() )
			->method( 'addModules' )
			->with( [ 'ext.ysarchivesmessages' ] );
		$hooks->onBeforePageDisplay( $out, $this->createMock( Skin::class ) );
	}
}