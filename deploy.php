<?php
namespace Deployer;

require 'recipe/laravel.php';

// Project name
set('application', 'hitch_log');

// Project repository
set('repository', 'git@github.com:AydinAcme/hitchlog.git');

set('git_tty', false);

// Shared files/dirs between deploys 
add('shared_files', ['.env']);
add('shared_dirs', []);

// Shared storage is already writable by www-data, and deploy cannot change ACLs on its files
set('writable_mode', 'skip');
set('allow_anonymous_stats', false);

// Hosts

host('imp')
    ->set('hostname', '100.70.13.88')
    ->set('remote_user', 'deploy')
    ->set('bin/php', '/usr/bin/php8.6')
    ->set('deploy_path', '/var/www/hitch.wildandwithout.com');
    
// Tasks

task('upload:assets', function () {
    upload(__DIR__.'/public/build/', '{{release_path}}/public/build');
});

after('deploy:shared', 'upload:assets');

// [Optional] if deploy fails automatically unlock.
after('deploy:failed', 'deploy:unlock');

