<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CompanyUser;

use Spryker\Zed\CompanyUser\Dependency\Facade\CompanyUserToCustomerFacadeBridge;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\CompanyUser\CompanyUserConfig getConfig()
 */
class CompanyUserDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_CUSTOMER = 'FACADE_CUSTOMER';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_PRE_SAVE = 'PLUGINS_COMPANY_USER_PRE_SAVE';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_POST_SAVE = 'PLUGINS_COMPANY_USER_POST_SAVE';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_POST_CREATE = 'PLUGINS_COMPANY_USER_POST_CREATE';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_HYDRATE = 'PLUGINS_COMPANY_USER_HYDRATE';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_PRE_DELETE = 'PLUGINS_COMPANY_USER_PRE_DELETE';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_SAVE_PRE_CHECK = 'PLUGINS_COMPANY_USER_SAVE_PRE_CHECK';

    /**
     * @var string
     */
    public const PLUGINS_COMPANY_USER_POST_UPDATE = 'PLUGINS_COMPANY_USER_POST_UPDATE';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);
        $container = $this->addCompanyUserPreSavePlugins($container);
        $container = $this->addCompanyUserPostSavePlugins($container);
        $container = $this->addCompanyUserPostCreatePlugins($container);
        $container = $this->addCompanyUserHydrationPlugins($container);
        $container = $this->addCompanyUserPreDeletePlugins($container);
        $container = $this->addCompanyUserSavePreCheckPlugins($container);
        $container = $this->addCustomerFacade($container);
        $container = $this->addCompanyUserPostUpdatePlugins($container);

        return $container;
    }

    protected function addCustomerFacade(Container $container): Container
    {
        $container->set(static::FACADE_CUSTOMER, function (Container $container) {
            return new CompanyUserToCustomerFacadeBridge($container->getLocator()->customer()->facade());
        });

        return $container;
    }

    protected function addCompanyUserPreSavePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_PRE_SAVE, function () {
            return $this->getCompanyUserPreSavePlugins();
        });

        return $container;
    }

    protected function addCompanyUserPostSavePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_POST_SAVE, function () {
            return $this->getCompanyUserPostSavePlugins();
        });

        return $container;
    }

    protected function addCompanyUserPostCreatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_POST_CREATE, function () {
            return $this->getCompanyUserPostCreatePlugins();
        });

        return $container;
    }

    protected function addCompanyUserHydrationPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_HYDRATE, function () {
            return $this->getCompanyUserHydrationPlugins();
        });

        return $container;
    }

    protected function addCompanyUserPreDeletePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_PRE_DELETE, function () {
            return $this->getCompanyUserPreDeletePlugins();
        });

        return $container;
    }

    protected function addCompanyUserSavePreCheckPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_SAVE_PRE_CHECK, function () {
            return $this->getCompanyUserSavePreCheckPlugins();
        });

        return $container;
    }

    protected function addCompanyUserPostUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_COMPANY_USER_POST_UPDATE, function () {
            return $this->getCompanyUserPostUpdatePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserPreSavePluginInterface>
     */
    protected function getCompanyUserPreSavePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserPostSavePluginInterface>
     */
    protected function getCompanyUserPostSavePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserHydrationPluginInterface>
     */
    protected function getCompanyUserHydrationPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserPostCreatePluginInterface>
     */
    protected function getCompanyUserPostCreatePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserPreDeletePluginInterface>
     */
    protected function getCompanyUserPreDeletePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserSavePreCheckPluginInterface>
     */
    protected function getCompanyUserSavePreCheckPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\CompanyUserExtension\Dependency\Plugin\CompanyUserPostUpdatePluginInterface>
     */
    protected function getCompanyUserPostUpdatePlugins(): array
    {
        return [];
    }
}
