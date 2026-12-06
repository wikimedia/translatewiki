# = Class: base
#
# Provides base configuration for servers.
#
class base (
  String $maintenance_user,
  String $bin_dir,
  String $domain,
) {
  $packages = [
    # Basic packages
    'ack',
    'acl',
    'apticron', # Daily message about available updates to root
    'bash-completion',
    'colorized-logs', # For execute-and-notify script
    'curl',
    'git',
    'git-review',
    'htop',
    'iftop',
    'iotop', # IO view
    'iperf', # Network performance
    'jnettop', # Network view
    'make',
    'nano',
    'netcat-openbsd',
    'parallel', # Used for e.g. forceSearchIndex.php
    'screen',
    'unattended-upgrades',
    'unzip',
    'wget',
  ]
  stdlib::ensure_packages($packages, {
    ensure => 'present',
  })

  file { '/etc/apt/apt.conf.d/52translatewiki-unattended-upgrades':
    ensure  => file,
    owner   => 'root',
    group   => 'root',
    mode    => '0644',
    source  => 'puppet:///modules/base/52translatewiki-unattended-upgrades',
    require => Package['unattended-upgrades'],
  }

  # Refresh the package lists before each scheduled upgrade run.
  $apt_timer_schedules = {
    'apt-daily.timer'         => '*-*-* 00,06,12,18:00:00',
    'apt-daily-upgrade.timer' => '*-*-* 00,06,12,18:15:00',
  }
  $apt_timer_schedules.each |$timer, $schedule| {
    systemd::dropin_file { "translatewiki-${timer}.conf":
      unit    => $timer,
      content => "# managed by puppet\n[Timer]\nOnCalendar=\nOnCalendar=${schedule}\nRandomizedDelaySec=5m\n",
      require => File['/etc/apt/apt.conf.d/52translatewiki-unattended-upgrades'],
    }

    service { $timer:
      ensure   => running,
      enable   => true,
      provider => systemd,
    }
  }

  host { $domain:
    ip => [
      '127.0.0.1',
      '::1',
    ],
  }

  file { '/etc/profile.d/translatewiki.sh':
    content => template('base/translatewiki.sh.erb'),
  }

  file { '/etc/motd':
    ensure  => file,
    owner   => 'root',
    group   => 'root',
    mode    => '0644',
    content => template('base/motd.erb'),
  }

  file { '/scratch':
    ensure => directory,
  }

  file { '/etc/locale.conf':
    content => "LANG=en_US.UTF-8\n",
  }

  file { '/etc/systemd/journald.conf.d/':
    ensure => 'directory',
  }

  file { '/etc/systemd/journald.conf.d/50-override.conf':
    content => "[Journal]\nStorage=persistent\n",
  }
}
