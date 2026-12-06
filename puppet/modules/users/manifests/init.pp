# = Class: users
#
# Provides user configuration for servers.
#
class users (
  String $bin_dir,
  String $maintenance_user,
  String $repo_user,
  String $l10nbot_user,
  String $l10nbot_group,
  Hash[String, Data] $users = {},
  Hash[Pattern[/\A[^\r\n]+\z/], Struct[{
    user                => Pattern[/\A[a-zA-Z0-9_][a-zA-Z0-9_.-]*[$]?\z/],
    type                => Pattern[/\A[a-zA-Z0-9][a-zA-Z0-9_.@+-]*\z/],
    key                 => Pattern[/\A[A-Za-z0-9+\/]+=*\z/],
    Optional['ensure']  => Enum['present', 'absent'],
    Optional['options'] => Array[Pattern[/\A[^\r\n]+\z/]],
  }]] $ssh_keys = {},
) {
  package { 'sudo':
    ensure => present,
  }

  file { '/etc/sudoers.d/local':
    content => template('users/sudo.erb'),
    mode    => '0440',
  }

  group {
    # Ability to sudo
    'sysadmin':
      ensure => present,
      gid    => 1001;

    # Ability to update and deploy MediaWiki
    'betawiki':
      ensure => present,
      gid    => 1002;

    # Ability to run maintenance scripts and autoimport*
    'www-shared':
      ensure => present,
      gid    => 1020;

    # Ability to commit translation updates
    $l10nbot_group:
      ensure => present,
      gid    => 1021;

    # Debian/nginx
    'www-data':
      ensure => present,
      gid    => 33;
  }

  # www-data:x:33:33:www-data:/var/www:/usr/sbin/nologin
  user {
    # nginx
    'www-data':
      ensure     => present,
      uid        => 33,
      gid        => 'www-data',
      groups     => ['www-shared'],
      shell      => '/usr/sbin/nologin',
      managehome => false,
  }

  $users.each |$name, $cfg| {
    user {
      default:
        ensure     => present,
        gid        => 'users',
        groups     => [],
        shell      => '/bin/bash',
        password   => '!',
        managehome => true;
      $name:
        *    => $cfg,
        home => "/home/${name}",
    }
  }

  $authorized_keys_dir = '/etc/ssh/authorized_keys'
  file { $authorized_keys_dir:
    ensure  => directory,
    owner   => 'root',
    group   => 'root',
    mode    => '0755',
    recurse => true,
    purge   => true,
  }

  $present_keys = $ssh_keys.filter |$name, $cfg| { $cfg['ensure'] != 'absent' }
  $keys_by_user = $present_keys.group_by |$name, $cfg| { $cfg['user'] }
  $keys_by_user.each |$user, $user_keys| {
    $lines = $user_keys.map |$entry| {
      [$name, $cfg] = $entry
      $key_type = $cfg['type']
      $key = $cfg['key']
      $options = $cfg['options'] ? {
        undef   => [],
        default => $cfg['options'],
      }
      $line = "${key_type} ${key} ${name}"
      $options.empty ? {
        true    => $line,
        default => "${options.join(',')} ${line}",
      }
    }

    file { "${authorized_keys_dir}/${user}":
      ensure  => file,
      owner   => 'root',
      group   => 'root',
      mode    => '0644',
      content => "# This file is managed by puppet\n${lines.join("\n")}\n",
    }
  }
}
