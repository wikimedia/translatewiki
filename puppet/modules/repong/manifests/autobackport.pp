# = Class: repong::autobackport
#
# Sets up automated backports using systemd timers
#
class repong::autobackport (
  String $l10nbot_user = lookup('repong::l10nbot_user'),
  String $bin_dir      = lookup('repong::bin_dir'),
) {
  systemd::unit_file { 'autobackport-mediawiki@.service':
    content => template('repong/autobackport-mediawiki@.service.erb'),
  }

  Repong::Autobackport_mediawiki_timer {
    require => User[ $l10nbot_user ],
  }

  # Using early European mornings when CI has low use
  # Also avoid using Mondays, because things seem to be busy

  # LTS; supported till December 2027
  repong::autobackport_mediawiki_timer { 'REL1_43':
    branch => 'REL1_43',
    when   => 'Tue 04:30:00 UTC',
  }

  # supported till December 2026
  repong::autobackport_mediawiki_timer { 'REL1_45':
    active => false,
    branch => 'REL1_45',
    when   => 'Thu 04:30:00 UTC',
  }

  # supported till June 2027
  repong::autobackport_mediawiki_timer { 'REL1_46':
    branch => 'REL1_46',
    when   => 'Fri 04:30:00 UTC',
  }

  # LTS; supported till November 2029
  repong::autobackport_mediawiki_timer { 'REL1_47':
    branch => 'REL1_47',
    when   => 'Wed 04:30:00 UTC',
  }
}
