<?php

use MediaWiki\RCFeed\UDPRCFeedEngine;
use MediaWiki\User\User;

/**
 * Performance etc.
 */
$wgMiserMode = true;

$wgMainCacheType = CACHE_MEMCACHED;
$wgMessageCacheType = CACHE_MEMCACHED;
$wgMemCachedServers = [ "127.0.0.1:11211" ];
$wgMemCachedPersistent = true;

$wgEnableSidebarCache = true;
$wgAdaptiveMessageCache = true;

$wgJobRunRate = 0;
$wgJobTypeConf['default'] = [ 'class' => 'JobQueueDB', 'order' => 'random', 'claimTTL' => 60 ];

$wgLocalisationCacheConf['store'] = 'files';
$wgLocalisationCacheConf['manualRecache'] = true;
$wgLocalisationCacheConf['storeDirectory'] = "$IP/cache";

$wgInvalidateCacheOnLocalSettingsChange = false;

$wgResourceLoaderValidateJS = false;

$wgHooks['SpecialPage_initList'][] = static function ( &$list ) {
	unset( $list['Allmessages'] );
};

/**
 * Experimentalism
 */
// Migrate off $wgExperimentalHtmlIds
$wgFragmentMode = [ 'html5' ];
$wgAllUnicodeFixes = true;
$wgDevelopmentWarnings = true;
$wgPageLanguageUseDB = true;
$wgLegacyJavaScriptGlobals = false;

/**
 * Unsorted
 */
$wgRightsPage = ""; # Set to the title of a wiki page that describes your license/copyright
$wgRightsUrl = "";
$wgRightsText = "";
$wgRightsIcon = "";

$wgMaxShellMemory = 1024 * 200;

$wgParserEnableUserLanguage = true;

$wgSVGNativeRendering = false;
/**
 * Names
 */
$wgSitename = 'translatewiki.net';
$wgEnableCanonicalServerLink = true;

$wgEmergencyContact = 'translatewiki@translatewiki.net';
$wgPasswordSender = 'noreply@translatewiki.net';

$wgLogos = [
	'1x' => 'https://translatewiki.net/static/logo-square.png',
	'svg' => 'https://translatewiki.net/static/logo-square.svg',
	'icon' => 'https://translatewiki.net/static/logo-square.svg',
];

$wgGrammarForms['et']['genitive']['translatewiki.net'] = 'translatewiki.net-i';
$wgGrammarForms['et']['inessive']['translatewiki.net'] = 'translatewiki.net-is';
$wgGrammarForms['et']['elative']['translatewiki.net'] = 'translatewiki.net-ist';

$wgGrammarForms['fi']['genitive']['translatewiki.net'] = 'translatewiki.netin';
$wgGrammarForms['fi']['inessive']['translatewiki.net'] = 'translatewiki.netissä';
$wgGrammarForms['fi']['illative']['translatewiki.net'] = 'translatewiki.netiin';
$wgGrammarForms['fi']['elative']['translatewiki.net'] = 'translatewiki.netistä';
$wgGrammarForms['fi']['partitive']['translatewiki.net'] = 'translatewiki.netiä';

array_unshift(
	$wgFooterIcons,
	[
		'netcup' => [
			'src' => 'https://translatewiki.net/static/netcup.png',
			'alt' => 'netcup.com – Web hosting, servers, domains, e-mails, security, management services',
			'url' => 'https://www.netcup.com',
			'height' => '31',
			'width' => false,
		]
	],
	[
		'spi' => [
			'src' => 'https://translatewiki.net/static/spi.svg',
			'alt' => 'Software in the Public Interest associated project',
			'url' => 'https://www.spi-inc.org/projects/translatewiki.net/',
			'height' => '31',
			'width' => false,
		]
	]
);

/**
 * Changes list
 */
$wgRCMaxAge = 5 * 365 * 24 * 3600; // 5 years
$wgUseRCPatrol = false;
$wgUseNPPatrol = false;
$wgRCLinkLimits = [ 100, 500 ];
$wgRCLinkDays = [ 1, 7, 30 ];

$wgRCFeeds['irc'] = [
	'class' => UDPRCFeedEngine::class,
	'formatter' => 'IRCColourfulRCFeedFormatter',
	'uri' => $privIRCService,
	'add_interwiki_prefix' => false,
];

$wgCategoryPagingLimit = 500;
$wgMaximumMovedPages = 300;
$wgCategoryCollation = 'uca-default';

/**
 * Ajax spicy etc
 */
$wgUseAutomaticEditSummaries = false;

/**
 * User (account) settings
 */
$wgAllowUserJs = true;
$wgAllowUserCss = true;
$wgPasswordPolicy['policies']['default']['MinimalPasswordLength'] = [
	'value' => 6,
	'suggestChangeOnLogin' => false
];
$wgAutoConfirmAge = 3600 * 24 * 4;
$wgAutoblockExpiry = 3600 * 24 * 14; // 2 weeks of rest from vandals reusing IPs

$wgEnotifUserTalk = true;
$wgEnotifWatchlist = true;
$wgEnotifMinorEdits = false;

$wgHiddenPrefs[] = 'stubthreshold';
$wgHiddenPrefs[] = 'userid';
$wgHiddenPrefs[] = 'math';
$wgHiddenPrefs[] = 'imagesize';
$wgHiddenPrefs[] = 'thumbsize';
$wgHiddenPrefs[] = 'nocache';
$wgHiddenPrefs[] = 'showtoc';
$wgHiddenPrefs[] = 'showjumplinks';
$wgHiddenPrefs[] = 'justify';
$wgHiddenPrefs[] = 'numberheadings';
$wgHiddenPrefs[] = 'livepreview';
$wgHiddenPrefs[] = 'watchmoves';
$wgHiddenPrefs[] = 'watchdeletion';
$wgHiddenPrefs[] = 'disablesuggest';
$wgHiddenPrefs[] = 'searchlimit';
$wgHiddenPrefs[] = 'contextlines';
$wgHiddenPrefs[] = 'contextchars';
$wgHiddenPrefs[] = 'diffonly';
$wgHiddenPrefs[] = 'norollbackdiff';

$wgDefaultUserOptions['usenewrc'] = 1;
# Disabled 2012-08-20 / Nike / Too spammy/buggy.
# $wgDefaultUserOptions['lqtnotifytalk'] = true;
$wgDefaultUserOptions['watchcreations'] = true;

/**
 * Upload
 */
$wgEnableUploads = true;
$wgAllowCopyUploads = true;
$wgUseImageMagick = false;
$wgFileExtensions = [ 'png', 'gif', 'jpg', 'jpeg', 'ogg', 'pdf', 'svg' ];

$wgSVGConverter = 'rsvg';
$wgSVGConverters['rsvg'] = '$path/rsvg-convert -w $width -h $height $input -o $output';

/**
 * Namespaces
 */
$wgNamespaceAliases['Betawiki'] = NS_PROJECT;
$wgNamespaceAliases['Betawiki_talk'] = NS_PROJECT_TALK;
$wgMetaNamespace = 'Project';

define( "NS_PORTAL", 100 );
define( "NS_PORTAL_TALK", 101 );
define( "NS_TRANSLATING", 1102 );
define( "NS_TRANSLATING_TALK", 1103 );

$wgNamespacesWithSubpages = [
	NS_MAIN => true,
	NS_TALK => true,
	NS_USER => true,
	NS_USER_TALK => true,
	NS_PROJECT => true,
	NS_PROJECT_TALK => true,
	NS_FILE_TALK => true,
	NS_MEDIAWIKI => true,
	NS_MEDIAWIKI_TALK => true,
	NS_TEMPLATE => true,
	NS_TEMPLATE_TALK => true,
	NS_HELP_TALK => true,
	NS_CATEGORY => true,
	NS_CATEGORY_TALK => true,
	NS_TRANSLATING => true,
	NS_TRANSLATING_TALK => true,
	NS_PORTAL => true,
];

$wgExtraNamespaces[NS_PORTAL] = 'Portal';
$wgExtraNamespaces[NS_PORTAL_TALK] = 'Portal_talk';
$wgExtraNamespaces[NS_TRANSLATING] = 'Translating';
$wgExtraNamespaces[NS_TRANSLATING_TALK] = 'Translating_talk';

$wgContentNamespaces[] = NS_MEDIAWIKI;
$wgContentNamespaces[] = NS_TRANSLATING;

$wgNamespacesToBeSearchedDefault[NS_MAIN] = true;
$wgNamespacesToBeSearchedDefault[NS_MEDIAWIKI] = true;

$wgVisualEditorAvailableNamespaces[NS_MEDIAWIKI] = false;

$wgNoFollowDomainExceptions = [
	'laxstrom.name',
	'ultimategerardm.blogspot.com',
];

// Enable edit recovery. Can be removed when it is made a default MW feature (T342726)
$wgEnableEditRecovery = true;

/**
 * Helper function for adding namespace for message groups.
 *
 * It defines constants for the namespace (and talk namespace) and sets up
 * restrictions and some other configuration.
 * @param int $id Namespace number
 * @param string $name Name of the namespace
 * @param string|null $constant (optional) name of namespace constant, defaults to
 *   NS_ followed by upper case version of $name, e.g., NS_MEDIAWIKI
 */
function wfAddNamespace( int $id, string $name, ?string $constant = null ): void {
	global $wgExtraNamespaces, $wgContentNamespaces, $wgTranslateMessageNamespaces,
		$wgNamespaceProtection, $wgNamespacesWithSubpages, $wgNamespacesToBeSearchedDefault,
		$wgVisualEditorAvailableNamespaces;

	if ( $constant === null ) {
		$constant = strtoupper( "NS_$name" );
	}

	define( $constant, $id );
	define( $constant . '_TALK', $id + 1 );

	$wgExtraNamespaces[$id] = $name;
	$wgExtraNamespaces[$id + 1] = $name . '_talk';

	$wgContentNamespaces[] = $id;
	$wgTranslateMessageNamespaces[] = $id;

	$wgNamespacesWithSubpages[$id] = true;
	$wgNamespacesWithSubpages[$id + 1] = true;

	$wgNamespaceProtection[$id] = [ 'translate' ];

	$wgNamespacesToBeSearchedDefault[$id] = true;

	$wgVisualEditorAvailableNamespaces[$id] = false;
}

require_once __DIR__ . '/ExtensionSettings.php';
require_once __DIR__ . '/TranslateSettings.php';
require_once __DIR__ . '/NewUserMessageJob.php';

/**
 * Dynamic code starts here
 */
// Make it clear to see when canary is in use
$script = $_SERVER['SCRIPT_NAME'] ?? '';
if ( substr( $script, 0, 3 ) === '/x/' ) {
	$wgHooks['SiteNoticeAfter'][] = static function ( &$siteNotice ) {
		$siteNotice .= '<div dir="ltr">You are using canary!</div>';
	};

	$wgHooks['OutputPageBodyAttributes'][] = static function ( $out, $skin, &$attrs ) {
		$add = 'background: repeating-linear-gradient( -55deg, #f6ba52, #f6ba52 10px, #ffd180 10px, #ffd180 20px );' .
			'margin-inline: 20px;';
		$attrs['style'] = ( $attrs['style'] ?? '' ) . $add;
	};
}

// Same idea for a server that is not production yet. The marker file lives in
// /etc; deleting the file turns this off without a config change.
if ( file_exists( '/etc/twn-testing' ) ) {
	$twnTestingLabel = trim( (string)@file_get_contents( '/etc/twn-testing' ) );
	if ( $twnTestingLabel === '' ) {
		$twnTestingLabel = gethostname() ?: 'a test server';
	}

	// A test wiki runs on a copy of the real database, so notifications would
	// reach real addresses. System mail from the host is unaffected.
	$wgEnableEmail = false;
	$wgEnableUserEmail = false;

	$wgHooks['SiteNoticeAfter'][] = static function ( &$siteNotice ) use ( $twnTestingLabel ) {
		$siteNotice .= '<div dir="ltr">You are using ' .
			htmlspecialchars( $twnTestingLabel ) . '!</div>';
	};

	$wgHooks['OutputPageBodyAttributes'][] = static function ( $out, $skin, &$attrs ) {
		$add = 'background: repeating-linear-gradient( -55deg, #4fb3ad, #4fb3ad 10px, #9fdad6 10px, #9fdad6 20px );' .
			'margin-inline: 20px;';
		$attrs['style'] = ( $attrs['style'] ?? '' ) . $add;
	};
}

$wgMainPageIsDomainRoot = true;

$wgExtensionFunctions[] = static function () {
	global $wgRequest;
	try {
		$url = $wgRequest->getRequestURL();
		if ( strpos( $url, '&amp;' ) !== false ) {
			echo "&amp;amp; is disallowed in request urls";
			header( "HTTP/1.1 403 Forbidden" );
			exit();
		}
	} catch ( MWException $e ) {
	}
};

$wgHooks['LanguageGetNamespaces'][] = static function ( &$list ) {
	global $wgTranslateMessageNamespaces;

	$msgs = array_flip(
		array_diff( $wgTranslateMessageNamespaces, [ NS_MEDIAWIKI ] )
	);

	$extra = [];
	foreach ( $list as $key => $text ) {
		if ( $key >= 0 && isset( $msgs[$key - $key % 2] ) ) {
			$extra[$key] = $text;
			unset( $list[$key] );
		}
	}

	natcasesort( $extra );
	$list += $extra;
};

$wgHooks['GetPreferences'][] = static function ( User $user, array &$preferences ) {
	// 'translate-pref-nonewsletter' is used as opt-out for
	// users with a confirmed email address
	$preferences['translate-nonewsletter'] = [
		'type' => 'toggle',
		'section' => 'personal/email',
		'label-message' => 'translate-pref-nonewsletter',
	];
};

$wgResourceModules['twn.jserrorlog'] = [
	'localBasePath' => "$IP/webfiles",
	'remoteBasePath' => "$wgScriptPath/webfiles",
	'scripts' => 'twn.jserrorlog.js',
];

$wgHooks['BeforePageDisplay'][] = static function ( $out ) {
	$out->addModules( 'twn.jserrorlog' );
};

$wgJobClasses['NewUserMessageJob'] = NewUserMessageJob::class;
$wgHooks['Translate:TranslatorSandbox:UserPromoted'][] = static function ( User $user ) {
	\MediaWiki\MediaWikiServices::getInstance()
		->getJobQueueGroup()->push( new NewUserMessageJob( [ 'userId' => $user->getId() ] ) );
};

// To fix caching issues with SMW after it was removed
$wgCacheEpoch = '20231016122718';

// See: https://gerrit.wikimedia.org/r/c/mediawiki/extensions/OAuth/+/1198691
$wgMWOAuthSharedUserIDs = true;
$wgMWOAuthSharedUserSource = 'local';
