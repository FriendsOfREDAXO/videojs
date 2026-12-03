<?php

$form = rex_config_form::factory('videojs');

$form->addFieldset(rex_i18n::msg('videojs_fieldset_editor'));
$field = $form->addCheckboxField('rewrite_video');
$field->setLabel(rex_i18n::msg('videojs_rewrite_video'));
$field->addOption(rex_i18n::msg('videojs_rewrite_video_option'), 1);
$field->setNotice(rex_i18n::msg('videojs_rewrite_video_notice'));
$field = $form->addCheckboxField('rewrite_iframes');
$field->setLabel(rex_i18n::msg('videojs_rewrite_iframes'));
$field->addOption(rex_i18n::msg('videojs_rewrite_iframes_option'), 1);
$field->setNotice(rex_i18n::msg('videojs_rewrite_iframes_notice'));

$form->addFieldset(rex_i18n::msg('videojs_fieldset_privacy'));
$field = $form->addCheckboxField('consent');
$field->setLabel(rex_i18n::msg('videojs_consent'));
$field->addOption(rex_i18n::msg('videojs_consent_option'), 1);
$field->setNotice(rex_addon::get('consent_kit')->isAvailable() ? rex_i18n::msg('videojs_consent_notice') : rex_i18n::msg('videojs_consent_missing'));

$form->addFieldset(rex_i18n::msg('videojs_fieldset_design'));
// Textfeld statt Farbwähler: ein Farbwähler kann nicht leer sein und würde Schwarz speichern
$field = $form->addInputField('text', 'accent', null, ['class' => 'form-control', 'placeholder' => '#0071a5', 'pattern' => '#[0-9a-fA-F]{6}', 'maxlength' => '7']);
$field->setLabel(rex_i18n::msg('videojs_accent'));
$field->setNotice(rex_i18n::rawMsg('videojs_accent_notice'));

$fragment = new rex_fragment();
$fragment->setVar('class', 'edit', false);
$fragment->setVar('title', rex_i18n::msg('videojs_settings'), false);
$fragment->setVar('body', $form->get(), false);
echo $fragment->parse('core/page/section.php');
