<?php

namespace Wexample\SymfonyRemoteDefillama\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Wexample\SymfonyRemote\Helper\ClientOptionsConfigHelper;
use Wexample\SymfonyRemoteDefillama\Service\DefillamaClient;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('wexample_symfony_remote_defillama');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('url')->defaultValue(DefillamaClient::DEFAULT_URL)->info('Where its stablecoins are counted.')->end()
                ->scalarNode('user_agent')->defaultValue('generic-research-client')->info('Who asks, as the source reads it.')->end()
            ->end()
            ->append(ClientOptionsConfigHelper::createNode(timeout: 30, retries: 3, retryDelay: 5));

        return $treeBuilder;
    }
}
