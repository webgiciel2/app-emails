<?php

namespace Webgiciel2\AppEmailsBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\Config\FileLocator;

class EmailHelperExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('email_helper.from_default', $config['from_default']);
        $container->setParameter('email_helper.from_no_reply', $config['from_no_reply']);
        $container->setParameter('email_helper.pj_directory', $config['pj_directory']);

        // Déclare le service
        $container->register('webgiciel2.email_helper', \Webgiciel2\EmailHelperBundle\Service\EmailHelper::class)
            ->setArguments([
                '%kernel.project_dir%',
                $container->getParameter('email_helper.from_default'),
                $container->getParameter('email_helper.from_no_reply'),
                $container->getParameter('email_helper.pj_directory'),
            ])
            ->addArgument('@mailer')
            ->addArgument('@logger') // ou un logger spécifique si tu veux
            ->setPublic(true);
    }
}