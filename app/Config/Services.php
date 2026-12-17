<?php

namespace Config;

use App\Libraries\Auth;
use App\Libraries\HtmlCleaner;
use App\Libraries\ImageStorage;
use App\Libraries\SiteSettings;
use App\Models\AccountModel;
use App\Models\SettingModel;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function auth(bool $getShared = true): Auth
    {
        return $getShared ? static::getSharedInstance('auth') : new Auth(new AccountModel(), service('session'));
    }

    public static function siteSettings(bool $getShared = true): SiteSettings
    {
        return $getShared ? static::getSharedInstance('siteSettings') : new SiteSettings(new SettingModel(), service('cache'));
    }

    public static function imageStorage(bool $getShared = true): ImageStorage
    {
        return $getShared ? static::getSharedInstance('imageStorage') : new ImageStorage(FCPATH);
    }

    public static function htmlCleaner(bool $getShared = true): HtmlCleaner
    {
        return $getShared ? static::getSharedInstance('htmlCleaner') : new HtmlCleaner();
    }
}
