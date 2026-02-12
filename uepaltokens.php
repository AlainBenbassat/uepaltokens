<?php

require_once 'uepaltokens.civix.php';

use CRM_Uepaltokens_ExtensionUtil as E;
use Symfony\Component\Config\Resource\FileResource;
use Symfony\Component\DependencyInjection\ContainerBuilder;

function uepaltokens_civicrm_container(ContainerBuilder $container) {
  $container->addResource(new FileResource(__FILE__));

  $container
    ->findDefinition('dispatcher')
    ->addMethodCall('addListener', ['civi.token.list', 'uepaltokens_register_tokens'])
    ->setPublic(TRUE);

  $container
    ->findDefinition('dispatcher')
    ->addMethodCall('addListener', ['civi.token.eval', 'uepaltokens_evaluate_tokens'])
    ->setPublic(TRUE);
}

function uepaltokens_register_tokens(\Civi\Token\Event\TokenRegisterEvent $e) {
  $e->entity('uepal')->register('paroisse_du_vip', 'Paroisse du VIP');
}

function uepaltokens_evaluate_tokens(\Civi\Token\Event\TokenValueEvent $e) {
  $pg = new CRM_Uepaltokens_BAO_Contact();

  foreach ($e->getRows() as $row) {
    if (!empty($row->context['contactId'])) {
      $row->format('text/html');
      $row->tokens('uepal', 'paroisse_du_vip', $pg->getParoisse($row->context['contactId']));
    }
  }
}

function uepaltokens_civicrm_config(&$config): void {
  _uepaltokens_civix_civicrm_config($config);
}

function uepaltokens_civicrm_install(): void {
  _uepaltokens_civix_civicrm_install();
}

function uepaltokens_civicrm_enable(): void {
  _uepaltokens_civix_civicrm_enable();
}
