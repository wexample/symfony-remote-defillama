<?php

namespace Wexample\SymfonyRemoteDefillama\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;
use Wexample\SymfonyRemote\Helper\ClientOptionsConfigHelper;
use Wexample\SymfonyRemoteDefillama\Service\DefillamaClient;

class WexampleSymfonyRemoteDefillamaExtension extends AbstractWexampleSymfonyExtension
{
    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        $config = $this->processConfiguration(new Configuration(), $configs);

        $this->loadConfig(
            __DIR__,
            $container
        );

        $container->getDefinition(DefillamaClient::class)
            ->setArgument('$userAgent', $config['user_agent'])
            ->setArgument('$url', $config['url'])
            ->setArgument('$options', ClientOptionsConfigHelper::createDefinition($config['options']));
    }
}
