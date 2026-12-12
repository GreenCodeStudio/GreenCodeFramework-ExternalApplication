<?php

namespace ExternalApplication\Controllers;

use Authorization\Permissions;
use Core\Exceptions\NotFoundException;

class ExternalApplication extends \Common\PageStandardController
{

    function index()
    {
        $this->will('ExternalApplication', 'show');
        $this->addView('ExternalApplication', 'ExternalApplicationList',[
            'apiLink' => (($_SERVER['HTTPS'] ?? false) ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].'/api/',
            'mcpLink' => (($_SERVER['HTTPS'] ?? false) ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].'/mcp/',
            'appName' => $this->getPageTitle()
        ]);
        $this->pushBreadcrumb(['title' => t('ExternalApplication.menu'), 'url' => '/ExternalApplication']);
    }

    /**
     * @param int $id
     * @OfflineDataOnly
     */
    function edit(int $id)
    {
        $this->will('ExternalApplication', 'edit');
        $permissionsStructure = Permissions::readStructure();
        $this->addView('ExternalApplication', 'ExternalApplicationEdit', ['type' => 'edit', 'permissionsStructure' => $permissionsStructure]);
        $this->pushBreadcrumb(['title' => t('CommonBase.breadcrumb.edit'), 'url' => '/ExternalApplication/edit/'.$id]);
    }

    function edit_data(int $id)
    {
        $this->will('ExternalApplication', 'edit');
        $ExternalApplication = new \ExternalApplication\ExternalApplication();
        $data = $ExternalApplication->getById($id);
        if ($data == null)
            throw new NotFoundException();
        return ['ExternalApplication' => $data];
    }

    /**
     * @OfflineConstant
     */
    function add()
    {
        $this->will('ExternalApplication', 'add');
        $permissionsStructure = Permissions::readStructure();
        $this->addView('ExternalApplication', 'ExternalApplicationEdit', ['type' => 'add', 'permissionsStructure' => $permissionsStructure]);
        $this->pushBreadcrumb(['title' => t('ExternalApplication.menu'), 'url' => '/ExternalApplication']);
        $this->pushBreadcrumb(['title' => t('CommonBase.breadcrumb.add'), 'url' => '/ExternalApplication/add']);
    }

    function show(int $id)
    {
        $this->will('ExternalApplication', 'show');
        $ExternalApplication = new \ExternalApplication\ExternalApplication();
        $item = $ExternalApplication->getById($id);
        if ($item == null)
            throw new NotFoundException();
        $this->addView('ExternalApplication', 'ExternalApplicationShow', [
            'item' => $item,
            'rootLink' => (($_SERVER['HTTPS'] ?? false) ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST']
        ]);
        $this->pushBreadcrumb(['title' => t('ExternalApplication.menu'), 'url' => '/ExternalApplication']);
        $this->pushBreadcrumb(['title' => t('CommonBase.breadcrumb.show'), 'url' => '/ExternalApplication/show/'.$id]);
    }

}
