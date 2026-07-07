<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();

$autoload['libraries'] = array('database', 'session', 'form_validation');

$autoload['drivers'] = array();

$autoload['helper'] = array('url', 'form', 'file', 'api_helper');

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array(
    'User_model',
    'Report_model',
    'Category_model',
    'Media_model',
    'Comment_model',
    'History_model',
    'Duplication_model',
    'Embedding_model',
    'Notification_model',
    'Session_model',
    'Activity_model',
    'Setting_model'
);
