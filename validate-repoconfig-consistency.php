<?php
declare( strict_types = 1 );

/**
 * Checks that repoconfig.yaml agrees with the message group definitions and
 * with the rules of repong.
 *
 * validate-repoconfig.php checks the structure of repoconfig.yaml against the
 * schema. This script checks the relations that the schema cannot express.
 *
 * This script reads the message group IDs only from the YAML files in groups/.
 * It does not see the groups that PHP code defines, for example the groups of
 * MediaWiki extensions in mw-config/TranslateSettings.php.
 */

const REPOCONFIG_FILE = 'repoconfig.yaml';
const GROUP_DEFINITION_DIRECTORY = 'groups';
const FORGE_HOSTS = [
	'github' => [ 'github.com' ],
	'gitlab' => [ 'gitlab.com', 'gitlab.wikimedia.org', 'gitlab-ssh.wikimedia.org' ],
	'wmgerrit' => [ 'gerrit.wikimedia.org' ],
];

$repoConfig = yaml_parse_file( REPOCONFIG_FILE );
$projects = $repoConfig;
unset( $projects['@meta'] );
$groupClasses = loadGroupClasses( GROUP_DEFINITION_DIRECTORY );

$problems = array_merge(
	checkGroupPatterns( $projects, $groupClasses ),
	checkGroupsInSeveralProjects( $projects, $groupClasses ),
	checkRepositoryTypes( $projects ),
	checkGroupsWithoutProject( $projects, $groupClasses ),
);

if ( $problems === [] ) {
	echo "repoconfig.yaml is consistent with the message groups and repong.\n";
	exit( 0 );
}

echo "repoconfig.yaml is not consistent. Problems:\n";
foreach ( $problems as $problem ) {
	echo "* $problem\n";
}
exit( 1 );

/**
 * Reads the message group definitions.
 *
 * @return array<string,string> The class of each message group, by group ID
 */
function loadGroupClasses( string $directory ): array {
	$groupClasses = [];
	$files = new RegexIterator(
		new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $directory ) ),
		'/\.yaml$/'
	);
	foreach ( $files as $file ) {
		$documents = yaml_parse_file( (string)$file, -1 );
		$templateClass = '';
		foreach ( $documents ?: [] as $document ) {
			if ( isset( $document['TEMPLATE'] ) ) {
				$templateClass = $document['TEMPLATE']['BASIC']['class'] ?? '';
				continue;
			}
			$groupId = $document['BASIC']['id'] ?? null;
			if ( $groupId !== null ) {
				$groupClasses[(string)$groupId] = $document['BASIC']['class'] ?? $templateClass;
			}
		}
	}
	return $groupClasses;
}

/**
 * repong gives the group patterns of a project to Translate as one
 * comma-separated list.
 *
 * @return string[]
 */
function getGroupPatterns( array $project ): array {
	return explode( ',', implode( ',', (array)$project['group'] ) );
}

/**
 * Matches a message group ID in the same way as StringMatcher of Translate.
 * A "*" at the end of the pattern matches any text. A "*" at a different
 * position matches one or more characters.
 */
function matchesGroupPattern( string $pattern, string $groupId ): bool {
	$wildcardPosition = strpos( $pattern, '*' );
	if ( $wildcardPosition === false ) {
		return $pattern === $groupId;
	}
	if ( $wildcardPosition === strlen( $pattern ) - 1 ) {
		return str_starts_with( $groupId, substr( $pattern, 0, -1 ) );
	}
	$regex = str_replace( '\\*', '.+', preg_quote( $pattern, '/' ) );
	return preg_match( "/^$regex$/", $groupId ) === 1;
}

/** @return string[] The names of the projects that export the message group */
function getProjectsOfGroup( array $projects, string $groupId ): array {
	$projectNames = [];
	foreach ( $projects as $projectName => $project ) {
		foreach ( getGroupPatterns( $project ) as $pattern ) {
			if ( matchesGroupPattern( $pattern, $groupId ) ) {
				$projectNames[] = $projectName;
				break;
			}
		}
	}
	return $projectNames;
}

/**
 * Gets the repositories of all projects. This skips the projects that make
 * their list of repositories with "@generator".
 *
 * @return array[] A list of [ project name, repository name, repository configuration ]
 */
function getRepositories( array $projects ): array {
	$repositories = [];
	foreach ( $projects as $projectName => $project ) {
		if ( isset( $project['repos']['@generator'] ) ) {
			continue;
		}
		foreach ( $project['repos'] as $repositoryName => $repository ) {
			$repositories[] = [ $projectName, $repositoryName, $repository ];
		}
	}
	return $repositories;
}

/** @return array<string,string> The URL of each URL key, for example "url|export" */
function getUrls( array $repository ): array {
	return array_filter(
		$repository,
		static fn ( $key ) => preg_match( '/^url(\|.+)?$/', (string)$key ) === 1,
		ARRAY_FILTER_USE_KEY
	);
}

function getUrlHost( string $url ): string {
	preg_match( '~^(?:[a-z+]+://)?(?:[^@/]+@)?([^:/]+)~', $url, $matches );
	return $matches[1] ?? '';
}

/**
 * Each group pattern of a project must match a message group. A pattern that
 * matches no group exports nothing.
 */
function checkGroupPatterns( array $projects, array $groupClasses ): array {
	$problems = [];
	foreach ( $projects as $projectName => $project ) {
		foreach ( getGroupPatterns( $project ) as $pattern ) {
			$matchingGroupIds = array_filter(
				array_keys( $groupClasses ),
				static fn ( $groupId ) => matchesGroupPattern( $pattern, (string)$groupId )
			);
			if ( $matchingGroupIds === [] ) {
				$problems[] = "$projectName: The group pattern \"$pattern\" matches no message group.";
			}
		}
	}
	return $problems;
}

/**
 * Each exportable message group must be in one project only. All projects use
 * the same directory for their checkouts. Thus, each project that contains a
 * group writes the files of the group into the same checkout. Only the project
 * of the checkout commits these files.
 */
function checkGroupsInSeveralProjects( array $projects, array $groupClasses ): array {
	$problems = [];
	foreach ( $groupClasses as $groupId => $groupClass ) {
		if ( $groupClass !== 'FileBasedMessageGroup' ) {
			continue;
		}
		$projectNames = getProjectsOfGroup( $projects, (string)$groupId );
		if ( count( $projectNames ) > 1 ) {
			$problems[] = "Message group \"$groupId\" is in more than one project: " .
				implode( ', ', $projectNames ) . '.';
		}
	}
	return $problems;
}

/**
 * The type of a repository must agree with the host of its URLs. repong uses
 * the type to select the API for pull requests and merge requests.
 */
function checkRepositoryTypes( array $projects ): array {
	$problems = [];
	foreach ( getRepositories( $projects ) as [ $projectName, $repositoryName, $repository ] ) {
		$expectedHosts = FORGE_HOSTS[$repository['type']] ?? null;
		if ( $expectedHosts === null ) {
			continue;
		}
		foreach ( getUrls( $repository ) as $urlKey => $url ) {
			$host = getUrlHost( $url );
			if ( !in_array( $host, $expectedHosts, true ) ) {
				$problems[] = "$projectName/$repositoryName: The type is \"{$repository['type']}\", " .
					"but \"$urlKey\" points to $host.";
			}
		}
	}
	return $problems;
}

/**
 * Each exportable message group must be in a project. If no project contains
 * the group, repong does not export its translations.
 */
function checkGroupsWithoutProject( array $projects, array $groupClasses ): array {
	$problems = [];
	foreach ( $groupClasses as $groupId => $groupClass ) {
		if ( $groupClass !== 'FileBasedMessageGroup' ) {
			continue;
		}
		if ( getProjectsOfGroup( $projects, (string)$groupId ) === [] ) {
			$problems[] = "Message group \"$groupId\" is in no project.";
		}
	}
	return $problems;
}
