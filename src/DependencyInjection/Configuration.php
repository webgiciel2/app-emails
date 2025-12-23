<?php

namespace Webgiciel2\AppEmailsBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('email_helper');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('from_default')->defaultValue('no-reply@exemple.com')->end()
                ->scalarNode('from_no_reply')->defaultValue('no-reply@exemple.com')->end()
                ->scalarNode('pj_directory')->defaultNull()->end()
            ->end();

        return $treeBuilder;
    }
}